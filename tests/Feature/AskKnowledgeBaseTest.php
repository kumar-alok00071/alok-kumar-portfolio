<?php

namespace Tests\Feature;

use App\Models\Experience;
use App\Models\Post;
use App\Models\Project;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AskKnowledgeBaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_ask_page_renders(): void
    {
        $this->get(route('ask.index'))
            ->assertOk()
            ->assertSee('Ask the portfolio')
            ->assertSee(route('ask.query'));
    }

    public function test_ask_endpoint_validates_question(): void
    {
        $this->postJson(route('ask.query'), ['question' => 'a'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['question']);
    }

    public function test_ask_endpoint_answers_remote_availability_from_verified_config(): void
    {
        $this->postJson(route('ask.query'), [
            'question' => 'Is Alok open to remote work with Australian companies?',
        ])->assertOk()
            ->assertJsonFragment(['type' => 'Availability'])
            ->assertJsonPath('sources.0.url', route('home').'#about');
    }

    public function test_ask_endpoint_returns_published_content_and_excludes_private_or_draft_records(): void
    {
        $this->seed(DatabaseSeeder::class);
        $publishedProject = Project::factory()->create(['title' => 'Real Estate CRM', 'published' => true]);
        $draftProject = Project::factory()->draft()->create(['title' => 'Confidential Banking App']);
        $publishedPost = Post::factory()->create(['title' => 'RAG Architecture Guide', 'published' => true]);
        $draftPost = Post::factory()->draft()->create(['title' => 'Secret Draft Strategy']);
        $approvedExp = Experience::factory()->create(['organization' => 'Public Tech Corp']);
        $unapprovedExp = Experience::factory()->unapproved()->create(['organization' => 'Private Stealth Corp']);

        $this->postJson(route('ask.query'), ['question' => 'Real Estate CRM'])
            ->assertOk()
            ->assertJsonFragment(['title' => $publishedProject->title]);

        $this->postJson(route('ask.query'), ['question' => 'Confidential Banking'])
            ->assertOk()
            ->assertJsonMissing(['title' => $draftProject->title]);

        $this->postJson(route('ask.query'), ['question' => 'RAG Architecture'])
            ->assertOk()
            ->assertJsonFragment(['title' => $publishedPost->title]);

        $this->postJson(route('ask.query'), ['question' => 'Secret Draft Strategy'])
            ->assertOk()
            ->assertJsonMissing(['title' => $draftPost->title]);

        $this->postJson(route('ask.query'), ['question' => 'Public Tech Corp'])
            ->assertOk()
            ->assertJsonFragment(['title' => "{$approvedExp->role} at {$approvedExp->organization}"]);

        $this->postJson(route('ask.query'), ['question' => 'Private Stealth Corp'])
            ->assertOk()
            ->assertJsonMissing(['title' => "{$unapprovedExp->role} at {$unapprovedExp->organization}"]);
    }

    public function test_ask_endpoint_handles_unmatched_questions_honestly(): void
    {
        $this->postJson(route('ask.query'), [
            'question' => 'quantum teleportation bananas',
        ])->assertOk()
            ->assertJsonPath('sources', [])
            ->assertJsonPath('answer', 'No published, verified portfolio content matched that question. Try asking about Laravel, Vue, SQLite, remote availability, or published projects.');
    }
}
