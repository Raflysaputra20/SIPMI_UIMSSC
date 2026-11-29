<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Kaleidoscope;
use App\Models\Partner;
use App\Models\Scholarship;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSidebarRealCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin.sidebar@uinssc.ac.id',
        ]);

        Storage::fake('public');
    }

    public function test_admin_dashboard_loads_with_live_database_metrics(): void
    {
        $period = AcademicPeriod::create([
            'code' => 'TA-2027-GASAL',
            'name' => 'Tahun Akademik 2027/2028 Gasal',
            'academic_year' => '2027/2028',
            'semester' => 'Gasal',
            'start_date' => now()->subDays(5),
            'end_date' => now()->addDays(25),
            'announcement_date' => now()->addDays(35),
            'is_active' => true,
        ]);
        $prodi = StudyProgram::create([
            'code' => 'PBI-S1',
            'name' => 'Pendidikan Bahasa Inggris',
            'faculty' => 'Tarbiyah',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Pd.',
            'quota' => 30,
            'is_active' => true,
        ]);

        $applicantUser = User::factory()->create(['role' => 'mahasiswa']);
        Application::create([
            'user_id' => $applicantUser->id,
            'academic_period_id' => $period->id,
            'study_program_id' => $prodi->id,
            'application_number' => 'UINSSC-2027-TEST',
            'registration_number' => 'UINSSC-2027-TEST',
            'full_name' => $applicantUser->name,
            'status' => 'submitted',
        ]);

        ContactMessage::create([
            'sender_name' => 'John Doe',
            'sender_email' => 'john@example.com',
            'sender_country' => 'Egypt',
            'subject' => 'Inquiry on Visa Support',
            'message' => 'Hello, what are the requirements?',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('stats');
        $response->assertViewHas('recentApplicants');
        $response->assertViewHas('recentMessages');
    }

    public function test_application_pipeline_counters_and_filters(): void
    {
        $period = AcademicPeriod::create([
            'name' => 'Intake 2027',
            'academic_year' => '2027/2028',
            'semester' => 'Gasal',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'is_active' => true,
        ]);
        $prodi = StudyProgram::create([
            'name' => 'Cyber Law',
            'code' => 'CL-01',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.H.',
            'faculty' => 'Syariah',
            'is_active' => true,
        ]);
        $student = User::factory()->create(['role' => 'mahasiswa']);

        Application::create([
            'user_id' => $student->id,
            'academic_period_id' => $period->id,
            'study_program_id' => $prodi->id,
            'application_number' => 'UINSSC-2027-FILTER',
            'full_name' => 'Hassan Mansoor',
            'status' => 'under_review',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.applications.index', [
                'status' => 'under_review',
                'period_id' => $period->id,
                'search' => 'Hassan',
            ]));

        $response->assertStatus(200);
        $response->assertViewHas('applications');
        $response->assertViewHas('counts');
        $response->assertSee('Hassan Mansoor');
    }

    public function test_scholarship_real_crud_and_toggle_active(): void
    {
        // 1. Store
        $storeResponse = $this->actingAs($this->adminUser)
            ->post(route('admin.scholarships.store'), [
                'title' => 'Global Cyber Islamic Scholarship 2027',
                'coverage_type' => 'Full',
                'description' => 'Fully funded scholarship for international researchers.',
                'eligibility_requirements' => 'Minimum GPA 3.5 and English fluency.',
                'benefits' => 'Tuition fee, monthly stipend, flight tickets.',
                'is_active' => '1',
            ]);

        $storeResponse->assertRedirect(route('admin.scholarships.index'));

        $scholarship = Scholarship::where('title', 'Global Cyber Islamic Scholarship 2027')->first();
        $this->assertNotNull($scholarship);
        $this->assertEquals('Full', $scholarship->coverage_type);
        $this->assertTrue((bool)$scholarship->is_active);

        // 2. Toggle Active
        $toggleResponse = $this->actingAs($this->adminUser)
            ->patch(route('admin.scholarships.toggle', $scholarship->id));

        $toggleResponse->assertRedirect();
        $scholarship->refresh();
        $this->assertFalse((bool)$scholarship->is_active);

        // 3. Update
        $updateResponse = $this->actingAs($this->adminUser)
            ->put(route('admin.scholarships.update', $scholarship->id), [
                'title' => 'Global Cyber Islamic Scholarship 2027 (Updated)',
                'coverage_type' => 'Partial',
                'description' => 'Updated description.',
                'is_active' => '1',
            ]);

        $updateResponse->assertRedirect(route('admin.scholarships.index'));
        $scholarship->refresh();
        $this->assertEquals('Global Cyber Islamic Scholarship 2027 (Updated)', $scholarship->title);
        $this->assertEquals('Partial', $scholarship->coverage_type);

        // 4. Destroy
        $deleteResponse = $this->actingAs($this->adminUser)
            ->delete(route('admin.scholarships.destroy', $scholarship->id));

        $deleteResponse->assertRedirect(route('admin.scholarships.index'));
        $this->assertDatabaseMissing('scholarships', ['id' => $scholarship->id]);
    }

    public function test_article_crud_with_thumbnail_and_auto_slug(): void
    {
        $fakeImage = UploadedFile::fake()->image('cyber-campus.jpg', 800, 600);

        // Store
        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.articles.store'), [
                'title' => 'UINSSC Welcomes 150 International Cyber Students',
                'category' => 'Campus Life',
                'content' => 'Full article content regarding orientation week.',
                'thumbnail' => $fakeImage,
                'is_published' => '1',
            ]);

        $response->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'UINSSC Welcomes 150 International Cyber Students')->first();
        $this->assertNotNull($article);
        $this->assertNotEmpty($article->slug);
        $this->assertTrue((bool)$article->is_published);
        $this->assertNotNull($article->thumbnail);
        Storage::disk('public')->assertExists($article->thumbnail);
    }

    public function test_partner_crud_with_logo_and_country_filter(): void
    {
        $fakeLogo = UploadedFile::fake()->image('al-azhar-logo.png', 300, 300);

        // Store
        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.partners.store'), [
                'institution_name' => 'Al-Azhar University Cairo',
                'country' => 'Egypt',
                'partnership_type' => 'Dual Degree & Research Exchange',
                'website_url' => 'https://www.azhar.edu.eg',
                'start_date' => '2025-01-01',
                'end_date' => '2030-12-31',
                'logo' => $fakeLogo,
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('admin.partners.index'));

        $partner = Partner::where('institution_name', 'Al-Azhar University Cairo')->first();
        $this->assertNotNull($partner);
        $this->assertEquals('Egypt', $partner->country);
        $this->assertNotNull($partner->logo);
        Storage::disk('public')->assertExists($partner->logo);

        // Filter by country
        $filterResponse = $this->actingAs($this->adminUser)
            ->get(route('admin.partners.index', ['country' => 'Egypt']));
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Al-Azhar University Cairo');
    }

    public function test_kaleidoscope_crud_with_cover_and_gallery_images(): void
    {
        $cover = UploadedFile::fake()->image('cover.jpg', 1200, 800);
        $gallery1 = UploadedFile::fake()->image('gallery1.jpg', 800, 600);
        $gallery2 = UploadedFile::fake()->image('gallery2.jpg', 800, 600);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.kaleidoscopes.store'), [
                'title' => 'International Student Cultural Fest 2026',
                'year' => 2026,
                'event_date' => '2026-08-17',
                'category' => 'Cultural Night',
                'description' => 'Grand annual gathering of students from 25 countries.',
                'cover_image' => $cover,
                'gallery_images' => [$gallery1, $gallery2],
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('admin.kaleidoscopes.index'));

        $item = Kaleidoscope::where('title', 'International Student Cultural Fest 2026')->first();
        $this->assertNotNull($item);
        $this->assertNotNull($item->cover_image);
        $this->assertIsArray($item->gallery_images);
        $this->assertCount(2, $item->gallery_images);
    }

    public function test_contact_messages_index_show_read_reply_and_delete(): void
    {
        $message = ContactMessage::create([
            'sender_name' => 'Fatima Zahra',
            'sender_email' => 'fatima@alazhar.edu',
            'sender_country' => 'Egypt',
            'subject' => 'Admission Requirements Inquiry',
            'message' => 'Is English certificate required for admission?',
            'is_read' => false,
            'is_replied' => false,
        ]);

        // 1. Index & Filter
        $indexResponse = $this->actingAs($this->adminUser)
            ->get(route('admin.messages.index', ['filter' => 'unread']));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Fatima Zahra');

        // 2. Show (Otomatis is_read = true)
        $showResponse = $this->actingAs($this->adminUser)
            ->get(route('admin.messages.show', $message->id));
        $showResponse->assertStatus(200);
        $message->refresh();
        $this->assertTrue((bool)$message->is_read);

        // 3. Reply
        $replyResponse = $this->actingAs($this->adminUser)
            ->post(route('admin.messages.reply', $message->id), [
                'reply_message' => 'Dear Fatima, Yes, TOEFL iBT 70 or IELTS 5.5 is required.',
            ]);

        $replyResponse->assertRedirect();
        $message->refresh();
        $this->assertTrue((bool)$message->is_replied);
        $this->assertNotNull($message->replied_at);
        $this->assertStringContainsString('TOEFL iBT 70', $message->admin_note);

        // 4. Destroy
        $deleteResponse = $this->actingAs($this->adminUser)
            ->delete(route('admin.messages.destroy', $message->id));
        $deleteResponse->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }
}
