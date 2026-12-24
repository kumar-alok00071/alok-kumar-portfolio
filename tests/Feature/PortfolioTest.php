<?php

namespace Tests\Feature;

use App\Mail\ContactEnquiryReceived;
use App\Models\ContactEnquiry;
use App\Models\Experience;
use App\Models\Project;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\PendingMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_seeded_portfolio_content_and_security_headers(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Alok Kumar')
            ->assertSee('Personal Portfolio Platform')
            ->assertSee(route('contact.store'))
            ->assertSee(route('resume'))
            ->assertSee('application/ld+json', false)
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_case_study_page_displays_published_project(): void
    {
        $this->seed(ProjectSeeder::class);
        $project = Project::query()->where('slug', 'personal-portfolio-platform')->firstOrFail();

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee($project->title)
            ->assertSee('Business problem')
            ->assertSee('Architecture &amp; system design', false)
            ->assertSee('Technical decisions &amp; trade-offs', false);
    }

    public function test_draft_project_case_study_returns_not_found(): void
    {
        $draft = Project::factory()->draft()->create();

        $this->get(route('projects.show', $draft))
            ->assertNotFound();
    }

    public function test_resume_and_privacy_pages_render(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('resume'))
            ->assertOk()
            ->assertSee('Alok Kumar')
            ->assertSee('Remote availability');

        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('Privacy Notice')
            ->assertSee('Contact enquiries');
    }

    public function test_cv_download_returns_not_found_when_missing_and_downloads_when_present(): void
    {
        Storage::fake('public');
        config()->set('portfolio.cv_path', 'cv/alok-kumar-cv.pdf');

        $this->get(route('cv.download'))->assertNotFound();

        Storage::disk('public')->put('cv/alok-kumar-cv.pdf', '%PDF-1.4 test');

        $this->get(route('cv.download'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload('alok-kumar-cv.pdf');
    }

    public function test_only_disclosure_approved_experiences_appear_on_resume_and_home(): void
    {
        $approved = Experience::factory()->create(['organization' => 'Approved Org']);
        $unapproved = Experience::factory()->unapproved()->create(['organization' => 'Secret Org']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($approved->organization)
            ->assertDontSee($unapproved->organization);

        $this->get(route('resume'))
            ->assertOk()
            ->assertSee($approved->organization)
            ->assertDontSee($unapproved->organization);
    }

    public function test_sitemap_lists_published_projects_and_excludes_drafts(): void
    {
        $published = Project::factory()->create(['slug' => 'published-case-study', 'published' => true]);
        $draft = Project::factory()->draft()->create(['slug' => 'draft-case-study']);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('home'), false)
            ->assertSee(route('resume'), false)
            ->assertSee(route('privacy'), false)
            ->assertSee(route('projects.show', $published), false)
            ->assertDontSee(route('projects.show', $draft), false);
    }

    public function test_contact_enquiry_is_validated_and_saved_with_consent(): void
    {
        Mail::fake();

        $this->postJson(route('contact.store'), [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'company' => 'Example Co',
            'opportunity' => 'Full Stack Developer',
            'message' => 'I would like to discuss a remote role.',
            'consent' => true,
            'website' => '',
        ])->assertCreated()
            ->assertJsonPath('message', 'Thanks for reaching out. Your enquiry has been received.');

        $this->assertDatabaseHas('contact_enquiries', [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'consent' => true,
        ]);

        Mail::assertSentCount(0);
    }

    public function test_contact_enquiry_sends_notification_to_configured_address(): void
    {
        Mail::fake();
        config()->set('portfolio.contact_email', 'owner@example.com');

        $this->postJson(route('contact.store'), [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'company' => 'Example Co',
            'opportunity' => 'Full Stack Developer',
            'message' => 'I would like to discuss a remote role.',
            'consent' => true,
            'website' => '',
        ])->assertCreated();

        Mail::assertSent(ContactEnquiryReceived::class, function (ContactEnquiryReceived $mail): bool {
            return $mail->hasTo('owner@example.com')
                && $mail->hasReplyTo('jane@example.com')
                && $mail->enquiry->name === 'Jane Smith';
        });
    }

    public function test_contact_enquiry_is_saved_when_email_notification_fails(): void
    {
        config()->set('portfolio.contact_email', 'owner@example.com');
        $pendingMail = \Mockery::mock(PendingMail::class);
        $pendingMail->shouldReceive('send')
            ->once()
            ->with(\Mockery::type(ContactEnquiryReceived::class))
            ->andThrow(new TransportException('SMTP unavailable'));

        Mail::shouldReceive('to')
            ->once()
            ->with('owner@example.com')
            ->andReturn($pendingMail);
        Log::shouldReceive('error')
            ->once()
            ->with('Portfolio contact notification could not be delivered.', \Mockery::on(
                fn (array $context): bool => $context['enquiry_id'] === 1
                    && $context['exception'] instanceof TransportException,
            ));

        $this->postJson(route('contact.store'), [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'message' => 'I would like to discuss a remote role.',
            'consent' => true,
            'website' => '',
        ])->assertCreated()
            ->assertJsonPath('message', 'Your enquiry was saved, but its email notification could not be sent. There is no need to submit it again.');

        $this->assertDatabaseHas('contact_enquiries', [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
        ]);
    }

    public function test_contact_enquiry_requires_valid_email_and_consent(): void
    {
        $this->postJson(route('contact.store'), [
            'name' => 'Jane Smith',
            'email' => 'not-an-email',
            'message' => 'A message without consent.',
            'consent' => false,
            'website' => '',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'consent']);

        $this->assertSame(0, ContactEnquiry::query()->count());
    }
}
