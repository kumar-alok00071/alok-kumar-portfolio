<?php

namespace Tests\Feature;

use App\Models\BuildUpdate;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DigitalHqTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_lists_published_posts_and_filters_by_category(): void
    {
        $aiPost = Post::factory()->create(['title' => 'Building AI Agents', 'category' => 'AI']);
        $saasPost = Post::factory()->create(['title' => 'Multi-tenant SaaS', 'category' => 'SaaS']);
        $draft = Post::factory()->draft()->create(['title' => 'Secret Draft', 'category' => 'AI']);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee($aiPost->title)
            ->assertSee($saasPost->title)
            ->assertDontSee($draft->title);

        $this->get(route('blog.index', ['category' => 'AI']))
            ->assertOk()
            ->assertSee($aiPost->title)
            ->assertDontSee($saasPost->title);
    }

    public function test_blog_post_renders_sanitized_markdown_and_hides_drafts(): void
    {
        $post = Post::factory()->create([
            'body' => "## Heading\n\nSafe paragraph.\n\n<script>alert('xss')</script>",
        ]);
        $draft = Post::factory()->draft()->create();

        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee('<h2>Heading</h2>', false)
            ->assertSee('Safe paragraph.')
            ->assertDontSee("alert('xss')", false);

        $this->get(route('blog.show', $draft))
            ->assertNotFound();
    }

    public function test_blog_rss_feed_returns_xml_with_published_posts(): void
    {
        $post = Post::factory()->create(['title' => 'Feed Article']);
        $draft = Post::factory()->draft()->create(['title' => 'Hidden Draft']);

        $this->get(route('blog.feed'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
            ->assertSee($post->title)
            ->assertDontSee($draft->title);
    }

    public function test_products_page_lists_only_published_products(): void
    {
        $live = Product::factory()->create(['name' => 'Published Tool', 'published' => true]);
        $draft = Product::factory()->draft()->create(['name' => 'Private Tool']);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee($live->name)
            ->assertDontSee($draft->name);
    }

    public function test_building_page_lists_only_published_updates(): void
    {
        $update = BuildUpdate::factory()->create(['title' => 'Week 1 Architecture', 'stage' => 'Architecture']);
        $draft = BuildUpdate::factory()->draft()->create(['title' => 'Unpublished Note']);

        $this->get(route('building.index'))
            ->assertOk()
            ->assertSee($update->title)
            ->assertSee('Architecture')
            ->assertDontSee($draft->title);
    }

    public function test_sitemap_includes_digital_hq_routes_and_published_posts(): void
    {
        $post = Post::factory()->create(['slug' => 'published-article']);
        $draft = Post::factory()->draft()->create(['slug' => 'draft-article']);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('blog.index'), false)
            ->assertSee(route('products.index'), false)
            ->assertSee(route('building.index'), false)
            ->assertSee(route('blog.show', $post), false)
            ->assertDontSee(route('blog.show', $draft), false);
    }
}
