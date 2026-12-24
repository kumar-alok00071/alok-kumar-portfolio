<?php

namespace Tests\Feature;

use App\Mail\ContactEnquiryReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EnquiryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_enquiry_saves_emails_and_returns_whatsapp_url(): void
    {
        Mail::fake();
        config()->set('portfolio.contact_email', 'owner@example.com');
        config()->set('portfolio.whatsapp_number', '919315444804');

        $response = $this->postJson(route('api.enquiries.store'), [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'company' => 'Acme AU',
            'opportunity' => 'Senior Full Stack Developer',
            'message' => 'We would love to discuss a remote role.',
            'consent' => true,
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('email_sent', true)
            ->assertJsonPath('message', 'Thanks for reaching out. Your enquiry has been received.');

        $whatsappUrl = $response->json('whatsapp_url');
        $this->assertIsString($whatsappUrl);
        $this->assertStringStartsWith('https://wa.me/919315444804?text=', $whatsappUrl);

        $this->assertDatabaseHas('contact_enquiries', [
            'email' => 'jane@example.com',
            'company' => 'Acme AU',
        ]);

        Mail::assertSent(ContactEnquiryReceived::class, function (ContactEnquiryReceived $mail): bool {
            return $mail->hasTo('owner@example.com');
        });
    }

    public function test_api_enquiry_validates_required_fields_and_honeypot(): void
    {
        $response = $this->postJson(route('api.enquiries.store'), [
            'website' => 'https://spam.example.com',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'message', 'consent', 'website']);
    }

    public function test_whatsapp_route_redirects_using_backend_number(): void
    {
        config()->set('portfolio.whatsapp_number', '+91 93154 44804');

        $response = $this->get(route('whatsapp'));

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/919315444804?text=', $location);
    }
}
