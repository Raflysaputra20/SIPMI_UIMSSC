<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KaleidoscopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_kaleidoscope_page_renders_successfully(): void
    {
        $response = $this->get(route('kaleidoscope.index'));

        $response->assertStatus(200);
        $response->assertSee('Kaleidoscope');
        $response->assertSee("A Visual Journey and Retrospective of UINSSC's International Milestones & Highlights", false);
        $response->assertSee('Welcoming Inbound Foreign Students Batch 2025');
        $response->assertSee('MoU Signing with Middle East Universities Consortium');
        $response->assertSee('Download Annual Kaleidoscope Report (PDF)');
    }

    public function test_kaleidoscope_can_include_published_db_posts(): void
    {
        Post::create([
            'title' => 'Global Ambassador Dinner 2025',
            'slug' => 'global-ambassador-dinner-2025',
            'category' => 'kaleidoscope',
            'author' => 'IOP UINSSC',
            'thumbnail' => 'https://example.com/ambassador.jpg',
            'content' => 'Full ambassador dinner proceedings.',
            'excerpt' => 'Diplomatic banquet with partner ambassadors.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get(route('kaleidoscope.index'));

        $response->assertStatus(200);
        $response->assertSee('Global Ambassador Dinner 2025');
    }

    public function test_annual_report_pdf_download_succeeds(): void
    {
        $response = $this->get(route('kaleidoscope.report.download', ['year' => '2025']));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('UINSSC_International_Kaleidoscope_Report_2025.pdf', $response->headers->get('Content-Disposition') ?? '');
    }
}
