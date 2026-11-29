<?php

namespace Tests\Feature;

use App\Mail\AdmissionAnnouncementMail;
use App\Mail\DocumentRejectedMail;
use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ApplicationReviewWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $studentUser;
    protected AcademicPeriod $period;
    protected StudyProgram $program;
    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();

        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin_review@uinssc.ac.id',
        ]);

        $this->studentUser = User::factory()->create([
            'role' => 'mahasiswa',
            'name' => 'Tariq Al-Mansoor',
            'email' => 'tariq@example.com',
        ]);

        $this->period = AcademicPeriod::create([
            'name' => 'Tahun Akademik 2027/2028 (Gasal)',
            'academic_year' => '2027/2028',
            'semester' => 'Gasal',
            'start_date' => now()->subMonth(),
            'end_date' => now()->addMonths(5),
            'is_active' => true,
        ]);

        $this->program = StudyProgram::create([
            'code' => 'TI-S1',
            'name' => 'S1 Teknik Informatika',
            'faculty' => 'Fakultas Sains dan Teknologi Siber',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'quota' => 15,
            'is_active' => true,
        ]);

        $this->period->studyPrograms()->attach($this->program->id, [
            'quota' => 5,
            'is_open' => true,
        ]);

        $this->application = Application::create([
            'user_id' => $this->studentUser->id,
            'study_program_id' => $this->program->id,
            'academic_period_id' => $this->period->id,
            'application_number' => 'UINSSC-2027-0042',
            'full_name' => 'Tariq Al-Mansoor',
            'passport_number' => 'A98765432',
            'country_of_origin' => 'Egypt',
            'phone_number' => '+20 100 123 4567',
            'gender' => 'male',
            'degree_level' => 'Bachelor',
            'status' => 'submitted',
        ]);

        // Seed the 10 official requirement documents
        foreach (Application::REQUIRED_DOCUMENTS as $type => $label) {
            ApplicationDocument::create([
                'application_id' => $this->application->id,
                'document_type' => $type,
                'file_path' => "admission_documents/{$this->application->id}/{$type}_sample.pdf",
                'original_name' => "{$type}_sample.pdf",
                'file_size' => 256000,
                'is_verified' => false,
                'verification_status' => 'pending',
            ]);
        }
    }

    public function test_admin_can_access_application_review_page(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.applications.review', $this->application->id));

        $response->assertOk();
        $response->assertViewIs('admin.applications.review');
        $response->assertSee('Tariq Al-Mansoor');
        $response->assertSee('UINSSC-2027-0042');
        $response->assertSee('Verifikasi 10 Dokumen Persyaratan');
        $response->assertSee('S1 Teknik Informatika');
    }

    public function test_admin_can_verify_single_document(): void
    {
        $doc = $this->application->documents->first();

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.applications.documents.verify', $doc->id), [
                'verification_status' => 'approved',
            ]);

        $response->assertRedirect();
        $doc->refresh();

        $this->assertTrue($doc->is_verified);
        $this->assertEquals('approved', $doc->verification_status);
    }

    public function test_admin_can_reject_document_with_feedback_and_triggers_email(): void
    {
        $doc = $this->application->documents->where('document_type', 'passport')->first();

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.applications.documents.verify', $doc->id), [
                'verification_status' => 'rejected',
                'admin_feedback' => 'Halaman biodata paspor buram, harap unggah scan berwarna.',
            ]);

        $response->assertRedirect();
        $doc->refresh();

        $this->assertFalse($doc->is_verified);
        $this->assertEquals('rejected', $doc->verification_status);
        $this->assertEquals('Halaman biodata paspor buram, harap unggah scan berwarna.', $doc->admin_note);

        Mail::assertSent(DocumentRejectedMail::class, function ($mail) {
            return $mail->hasTo('tariq@example.com');
        });
    }

    public function test_admin_cannot_accept_application_if_documents_are_not_fully_verified(): void
    {
        // Only 5 documents verified
        $this->application->documents()->take(5)->update([
            'is_verified' => true,
            'verification_status' => 'approved',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.applications.decide', $this->application->id), [
                'decision' => 'accepted',
            ]);

        $response->assertSessionHas('error');
        $this->application->refresh();
        $this->assertNotEquals('accepted', $this->application->status);
    }

    public function test_admin_can_accept_application_when_all_10_documents_are_verified(): void
    {
        // Mark all 10 documents as verified
        $this->application->documents()->update([
            'is_verified' => true,
            'verification_status' => 'approved',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.applications.decide', $this->application->id), [
                'decision' => 'accepted',
                'scholarship_scheme' => 'Full International Excellence Scholarship',
                'admin_notes' => 'Selamat, berkas lengkap dan terverifikasi sah.',
            ]);

        $response->assertSessionHas('success');
        $this->application->refresh();

        $this->assertEquals('accepted', $this->application->status);
        $this->assertNotEmpty($this->application->loa_hash);
        $this->assertNotEmpty($this->application->loa_number);

        Mail::assertSent(AdmissionAnnouncementMail::class, function ($mail) {
            return $mail->hasTo('tariq@example.com');
        });
    }

    public function test_admin_can_download_loa_pdf_for_accepted_applicant(): void
    {
        $this->application->update([
            'status' => 'accepted',
            'loa_hash' => 'hash_test_1234567890abcdef',
            'loa_number' => 'B-0042/Un.24/R.IOP/PP.00.9/2027',
            'loa_issued_at' => now(),
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.applications.loa.download', $this->application->id));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type') ?? '');
    }

    public function test_public_can_verify_loa_via_token_route(): void
    {
        $this->application->update([
            'status' => 'accepted',
            'loa_hash' => 'token_secure_987654321',
            'loa_number' => 'B-0042/Un.24/R.IOP/PP.00.9/2027',
            'loa_issued_at' => now(),
        ]);

        $response = $this->get(route('public.loa.verify_token', 'token_secure_987654321'));
        $response->assertOk();
        $response->assertSee('Tariq Al-Mansoor');
        $response->assertSee('B-0042/Un.24/R.IOP/PP.00.9/2027');
    }
}
