<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtherAndContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_living_in_cirebon_page_renders(): void
    {
        $response = $this->get(route('pages.living-in-cirebon'));

        $response->assertStatus(200);
        $response->assertSee('Living in Cirebon');
        $response->assertSee('Accommodation & Dormitory', false);
        $response->assertSee('Cost of Living');
        $response->assertSee('Culture & Halal Culinary', false);
        $response->assertSee('Climate & Healthcare', false);
    }

    public function test_downloads_page_renders_and_file_can_be_downloaded(): void
    {
        $response = $this->get(route('pages.downloads'));

        $response->assertStatus(200);
        $response->assertSee('Document Center & Downloads');
        $response->assertSee('Statement Letter of Not Getting Married Template');
        $response->assertSee('Statement Letter of Finishing Study on Time Template');
        $response->assertSee('International Admission Guidelines 2026/2027');
        $response->assertSee('Draft Memorandum of Understanding (MoU) for Universities');

        // Test download endpoint
        $downloadResponse = $this->get(route('pages.downloads.file', ['slug' => 'statement-letter-not-married']));
        $downloadResponse->assertStatus(200);
        $this->assertStringContainsString('UINSSC_statement-letter-not-married.docx', $downloadResponse->headers->get('Content-Disposition') ?? '');
    }

    public function test_faq_page_renders(): void
    {
        $response = $this->get(route('pages.faq'));

        $response->assertStatus(200);
        $response->assertSee('Frequently Asked Questions');
        $response->assertSee('Does the international scholarship cover living expenses and accommodation?');
        $response->assertSee('What is the procedure for obtaining an Indonesian student visa (Study Permit / VITAS)?');
        $response->assertSee('Can international students complete all lectures online (Borderlessly)?');
    }

    public function test_contact_page_renders(): void
    {
        $response = $this->get(route('contact.index'));

        $response->assertStatus(200);
        $response->assertSee('Contact Us');
        $response->assertSee('Jl. Perjuangan By Pass Sunyaragi');
        $response->assertSee('international@uinssc.ac.id');
        $response->assertSee('Monday - Friday, 08:00 - 16:00 WIB');
        $response->assertSee('Send Message');
    }

    public function test_contact_form_submission_stores_message_and_redirects(): void
    {
        $payload = [
            'name' => 'Prof. Tariq Mansoor',
            'country_institution' => 'Jordan / Yarmouk University',
            'email' => 'tariq.mansoor@yu.edu.jo',
            'subject' => 'Faculty Exchange and Cyber Curriculum Collaboration',
            'message' => 'We are interested in establishing a bilateral student and faculty exchange program in Islamic studies.',
        ];

        $response = $this->post(route('contact.send'), $payload);

        $response->assertRedirect(route('contact.index') . '#contact-form');
        $response->assertSessionHas('success', 'Your message has been sent successfully!');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Prof. Tariq Mansoor',
            'email' => 'tariq.mansoor@yu.edu.jo',
            'subject' => 'Faculty Exchange and Cyber Curriculum Collaboration',
        ]);
    }
}
