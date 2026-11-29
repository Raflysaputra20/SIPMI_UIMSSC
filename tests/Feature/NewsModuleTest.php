<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_index_page_can_be_rendered(): void
    {
        Post::create([
            'title' => 'International Workshop 2026',
            'slug' => 'international-workshop-2026',
            'category' => 'Event',
            'author' => 'International Office',
            'thumbnail' => 'https://example.com/thumb.jpg',
            'content' => 'Full workshop content regarding cyber learning.',
            'excerpt' => 'Workshop preview excerpt.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get(route('news.index'));
        $response->assertStatus(200);
        $response->assertSee('News');
        $response->assertSee('The First Cyber Islamic University in Indonesia');
        $response->assertSee('International Workshop 2026');
        $response->assertSee('CATEGORY');
        $response->assertSee('RECENT POSTS');
        $response->assertSee('SELENGKAPNYA');
    }

    public function test_news_can_be_filtered_by_category(): void
    {
        Post::create([
            'title' => 'Cyber Era Conference',
            'slug' => 'cyber-era-conference',
            'category' => 'Event',
            'author' => 'Event Committee',
            'content' => 'Conference content',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Post::create([
            'title' => 'Important Visa Notice',
            'slug' => 'important-visa-notice',
            'category' => 'Announcement',
            'author' => 'Immigration Desk',
            'content' => 'Visa announcement content',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get(route('news.index', ['category' => 'Event']));
        $response->assertStatus(200);
        $response->assertSee('Cyber Era Conference');
    }

    public function test_news_detail_page_can_be_rendered(): void
    {
        $post = Post::create([
            'title' => 'Global Exchange Agreement Signed',
            'slug' => 'global-exchange-agreement',
            'category' => 'Announcement',
            'author' => 'International Office',
            'content' => 'Detailed information about academic exchange.',
            'excerpt' => 'Agreement summary.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get(route('news.show', $post->slug));
        $response->assertStatus(200);
        $response->assertSee('Global Exchange Agreement Signed');
        $response->assertSee('Detailed information about academic exchange.');
        $response->assertSee('International Office');
    }
}
