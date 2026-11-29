<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\DownloadDocument;
use App\Models\Kaleidoscope;
use App\Models\Partnership;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $studentUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create([
            'name' => 'Administrator IOP',
            'email' => 'admin.test@uinssc.ac.id',
            'role' => 'admin',
        ]);

        $this->studentUser = User::factory()->create([
            'name' => 'John Foreign Student',
            'email' => 'student.test@example.com',
            'role' => 'mahasiswa',
        ]);
    }

    public function test_guest_and_student_cannot_access_admin_cms(): void
    {
        // Guest
        $guestResponse = $this->get(route('admin.dashboard'));
        $guestResponse->assertRedirect(route('login'));

        // Student (Role: mahasiswa)
        $studentResponse = $this->actingAs($this->studentUser)->get(route('admin.dashboard'));
        $studentResponse->assertStatus(403);
    }

    public function test_admin_can_access_all_cms_modules(): void
    {
        $this->actingAs($this->adminUser);

        $this->get(route('admin.dashboard'))->assertStatus(200);
        $this->get(route('admin.schedules.index'))->assertStatus(200);
        $this->get(route('admin.programs.index'))->assertStatus(200);
        $this->get(route('admin.scholarships.index'))->assertStatus(200);
        $this->get(route('admin.posts.index'))->assertStatus(200);
        $this->get(route('admin.mobility.index'))->assertStatus(200);
        $this->get(route('admin.kaleidoscopes.index'))->assertStatus(200);
        $this->get(route('admin.documents.index'))->assertStatus(200);
        $this->get(route('admin.messages.index'))->assertStatus(200);
        $this->get(route('admin.settings.index'))->assertStatus(200);
    }

    public function test_admin_can_create_mobility_partner(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post(route('admin.mobility.partners.store'), [
            'partner_name' => 'Cairo Cyber University',
            'country' => 'Egypt',
            'mou_status' => 'Active',
            'program_type' => 'Student Exchange',
            'description' => 'Joint curriculum research agreement.',
            'is_active' => '1',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('partnerships', [
            'partner_name' => 'Cairo Cyber University',
            'country' => 'Egypt',
        ]);
    }

    public function test_admin_can_create_kaleidoscope_event(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post(route('admin.kaleidoscopes.store'), [
            'year' => '2025',
            'title' => 'ASEAN Islamic Education Forum',
            'category' => 'Delegations',
            'description' => 'Hosting university leaders across Southeast Asia.',
            'highlights' => '15 Rectors attended.',
            'is_published' => '1',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('kaleidoscopes', [
            'title' => 'ASEAN Islamic Education Forum',
            'year' => '2025',
        ]);
    }

    public function test_admin_can_create_download_document(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post(route('admin.documents.store'), [
            'title' => 'Curriculum Vitae International Template',
            'category' => 'Admission Templates',
            'description' => 'Standard CV template for international applicants.',
            'file_type' => 'DOCX',
            'is_active' => '1',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('download_documents', [
            'title' => 'Curriculum Vitae International Template',
            'file_type' => 'DOCX',
        ]);
    }

    public function test_admin_can_view_and_update_contact_message_status(): void
    {
        $this->actingAs($this->adminUser);

        $msg = ContactMessage::create([
            'name' => 'Fatima Al-Zahra',
            'country_institution' => 'Morocco / Mohammed V University',
            'email' => 'fatima@example.com',
            'subject' => 'PhD in Islamic Fintech Inquiry',
            'message' => 'Please provide information regarding doctoral scholarship requirements.',
            'is_read' => false,
            'is_replied' => false,
        ]);

        $this->get(route('admin.messages.show', $msg->id))->assertStatus(200);

        // Verify marked as read
        $this->assertTrue($msg->fresh()->is_read);

        // Update status and admin note
        $response = $this->put(route('admin.messages.update.status', $msg->id), [
            'is_read' => '1',
            'is_replied' => '1',
            'admin_note' => 'Email replied with brochure on Oct 22.',
        ]);

        $response->assertSessionHas('success');
        $this->assertTrue($msg->fresh()->is_replied);
        $this->assertEquals('Email replied with brochure on Oct 22.', $msg->fresh()->admin_note);
    }

    public function test_admin_can_update_site_settings(): void
    {
        $this->actingAs($this->adminUser);

        $response = $this->post(route('admin.settings.update'), [
            'primary_email' => 'new.international@uinssc.ac.id',
            'whatsapp_number' => '+62 899 9999 8888',
            'hero_headline' => 'Welcome Global Scholars 2026',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('site_settings', [
            'key' => 'primary_email',
            'value' => 'new.international@uinssc.ac.id',
        ]);
        $this->assertDatabaseHas('site_settings', [
            'key' => 'hero_headline',
            'value' => 'Welcome Global Scholars 2026',
        ]);
    }

    public function test_admin_can_crud_requirements_and_toggle_status(): void
    {
        $this->actingAs($this->adminUser);

        // 1. View requirements list
        $indexResponse = $this->get(route('admin.requirements.index'));
        $indexResponse->assertStatus(200);

        // 2. Create new requirement
        $createResponse = $this->get(route('admin.requirements.create'));
        $createResponse->assertStatus(200);

        $storeResponse = $this->post(route('admin.requirements.store'), [
            'title' => 'Financial Guarantee Letter',
            'code' => 'financial_guarantee_letter',
            'description' => 'Official bank statement or sponsorship guarantee letter.',
            'allowed_types' => ['pdf', 'jpg'],
            'max_size_kb' => 3072,
            'is_mandatory' => '1',
            'is_active' => '1',
            'order_number' => 11,
        ]);

        $storeResponse->assertRedirect(route('admin.requirements.index'));
        $this->assertDatabaseHas('requirements', [
            'code' => 'financial_guarantee_letter',
            'title' => 'Financial Guarantee Letter',
            'max_size_kb' => 3072,
        ]);

        $req = \App\Models\Requirement::where('code', 'financial_guarantee_letter')->first();

        // 3. Toggle status
        $toggleResponse = $this->patch(route('admin.requirements.toggle', $req->id));
        $toggleResponse->assertRedirect();
        $this->assertFalse($req->fresh()->is_active);

        // 4. Update requirement
        $updateResponse = $this->put(route('admin.requirements.update', $req->id), [
            'title' => 'Financial Guarantee Letter Updated',
            'code' => 'financial_guarantee_letter',
            'description' => 'Updated instruction.',
            'allowed_types' => ['pdf'],
            'max_size_kb' => 4096,
            'is_mandatory' => '0',
            'is_active' => '1',
            'order_number' => 12,
        ]);

        $updateResponse->assertRedirect(route('admin.requirements.index'));
        $this->assertEquals('Financial Guarantee Letter Updated', $req->fresh()->title);
        $this->assertEquals(4096, $req->fresh()->max_size_kb);
        $this->assertTrue($req->fresh()->is_active);
    }

    public function test_requirements_dynamically_reflected_in_public_and_student_views(): void
    {
        // Add custom requirement
        \App\Models\Requirement::create([
            'title' => 'Special Cyber Cyber Security Portfolio',
            'code' => 'cyber_portfolio',
            'description' => 'Sample code or cybersecurity write-up.',
            'allowed_types' => ['pdf'],
            'max_size_kb' => 5120,
            'is_mandatory' => false,
            'is_active' => true,
            'order_number' => 99,
        ]);

        // 1. Public Home Landing Page
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Special Cyber Cyber Security Portfolio');

        // 2. Public Admission Page
        $admissionResponse = $this->get(route('admission'));
        $admissionResponse->assertStatus(200);
        $admissionResponse->assertSee('Special Cyber Cyber Security Portfolio');

        // 3. Student Document Upload View
        $studentResponse = $this->actingAs($this->studentUser)->get(route('mahasiswa.documents'));
        $studentResponse->assertStatus(200);
        $studentResponse->assertSee('Special Cyber Cyber Security Portfolio');
    }
}
