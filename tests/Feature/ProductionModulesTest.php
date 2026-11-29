<?php

namespace Tests\Feature;

use App\Mail\AdmissionAnnouncementMail;
use App\Mail\ApplicationSubmittedMail;
use App\Mail\DocumentRejectedMail;
use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Requirement;
use App\Models\StudyProgram;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Mail::fake();
    }

    public function test_student_dashboard_displays_welcome_card_and_action_hub(): void
    {
        $period = AcademicPeriod::create([
            'name' => 'Intake Ganjil 2026/2027',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'start_date' => '2026-06-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $student = User::factory()->mahasiswa()->create(['name' => 'Fatima Al-Zahra']);
        $program = StudyProgram::create([
            'name' => 'Informatics Engineering',
            'code' => 'TIF-01',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'faculty' => 'FTIK',
            'is_active' => true,
        ]);

        $app = Application::create([
            'user_id' => $student->id,
            'application_number' => 'UINSSC-2026-0099',
            'full_name' => 'Fatima Al-Zahra',
            'country_of_origin' => 'Egypt',
            'passport_number' => 'EGY987654',
            'study_program_id' => $program->id,
            'academic_period_id' => $period->id,
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($student)->get(route('student.dashboard'));

        $response->assertOk();
        $response->assertSee('Fatima Al-Zahra');
        $response->assertSee('UINSSC-2026-0099');
        $response->assertSee('Egypt');
        $response->assertSee('Intake Ganjil 2026/2027');
        $response->assertSee('Cetak Kartu Registrasi (PDF)');
    }

    public function test_student_can_reupload_rejected_document(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $app = Application::create([
            'user_id' => $student->id,
            'application_number' => 'UINSSC-2026-0100',
            'full_name' => $student->name,
            'status' => 'submitted',
        ]);

        $doc = ApplicationDocument::create([
            'application_id' => $app->id,
            'document_type' => 'passport',
            'file_path' => 'documents/old_passport.pdf',
            'original_name' => 'old_passport.pdf',
            'file_size' => 150,
            'verification_status' => 'rejected',
            'admin_note' => 'Halaman foto paspor terpotong, tolong upload scan penuh.',
        ]);

        $newFile = UploadedFile::fake()->create('valid_passport.pdf', 300, 'application/pdf');

        $response = $this->actingAs($student)->post(route('student.documents.reupload', $doc->id), [
            'document_file' => $newFile,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $doc->refresh();
        $this->assertEquals('pending', $doc->verification_status);
        $this->assertEquals('valid_passport.pdf', $doc->original_name);
        $this->assertFalse($doc->is_verified);
    }

    public function test_student_can_download_registration_card_pdf(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $app = Application::create([
            'user_id' => $student->id,
            'application_number' => 'UINSSC-2026-0101',
            'full_name' => $student->name,
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($student)->get(route('student.card.download'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_student_can_download_loa_only_when_accepted(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $app = Application::create([
            'user_id' => $student->id,
            'application_number' => 'UINSSC-2026-0102',
            'full_name' => $student->name,
            'status' => 'submitted', // Not accepted yet
        ]);

        // Attempt when submitted -> should be redirected with error
        $response = $this->actingAs($student)->get(route('student.loa.download'));
        $response->assertRedirect();
        $response->assertSessionHas('error');

        // Update to accepted
        $app->update(['status' => 'accepted']);

        $responseAccepted = $this->actingAs($student->fresh())->get(route('student.loa.download'));
        $responseAccepted->assertOk();
        $responseAccepted->assertHeader('content-type', 'application/pdf');
    }

    public function test_public_loa_verification_page_and_pdf_download(): void
    {
        $app = Application::create([
            'user_id' => User::factory()->create()->id,
            'application_number' => 'UINSSC-2026-0103',
            'full_name' => 'Tariq Mansoor',
            'status' => 'accepted',
        ]);
        $app->ensureLoaDetails();

        // 1. Valid hash verification view
        $response = $this->get(route('public.loa.verify', $app->loa_hash));
        $response->assertOk();
        $response->assertSee('Authentic Letter of Acceptance');
        $response->assertSee('Tariq Mansoor');
        $response->assertSee($app->loa_number);

        // 2. Invalid hash verification view
        $responseInvalid = $this->get(route('public.loa.verify', 'invalid-fake-hash-12345'));
        $responseInvalid->assertOk();
        $responseInvalid->assertSee('Document Verification Failed');

        // 3. Embassy/public PDF download
        $pdfResponse = $this->get(route('public.loa.download', $app->loa_hash));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_export_streams_csv_with_correct_structure(): void
    {
        $admin = User::factory()->admin()->create();

        $period = AcademicPeriod::create([
            'name' => 'Batch 2026',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'start_date' => '2026-06-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $app = Application::create([
            'user_id' => User::factory()->create(['email' => 'tariq@example.com'])->id,
            'application_number' => 'UINSSC-2026-0104',
            'full_name' => 'Tariq Mansoor',
            'passport_number' => 'T998877',
            'country_of_origin' => 'Pakistan',
            'academic_period_id' => $period->id,
            'status' => 'accepted',
            'degree_level' => 'Bachelor',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.applications.export', [
            'academic_period_id' => $period->id,
        ]));

        $response->assertOk();
        $this->assertEquals('text/csv; charset=UTF-8', $response->headers->get('Content-Type'));

        // Check CSV content inside stream
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString('Nomor Registrasi', $content);
        $this->assertStringContainsString('UINSSC-2026-0104', $content);
        $this->assertStringContainsString('Tariq Mansoor', $content);
        $this->assertStringContainsString('Pakistan', $content);
        $this->assertStringContainsString('ACCEPTED', $content);
    }

    public function test_mailables_content_and_attachments(): void
    {
        $student = User::factory()->create(['email' => 'student@example.com']);
        $app = Application::create([
            'user_id' => $student->id,
            'application_number' => 'UINSSC-2026-0105',
            'full_name' => 'Ahmad Dahlan',
            'status' => 'accepted',
        ]);

        // 1. ApplicationSubmittedMail
        $submittedMail = new ApplicationSubmittedMail($app);
        $submittedMail->assertHasSubject('Pendaftaran Berhasil Dikirim - UIN Siber Syekh Nurjati Cirebon [UINSSC-2026-0105]');

        // 2. DocumentRejectedMail
        $doc = ApplicationDocument::create([
            'application_id' => $app->id,
            'document_type' => 'passport',
            'file_path' => 'test.pdf',
        ]);
        $rejectedMail = new DocumentRejectedMail($app, $doc, 'Foto paspor kabur.');
        $rejectedMail->assertHasSubject('Perlu Revisi Dokumen Persyaratan - UIN Siber Syekh Nurjati Cirebon [UINSSC-2026-0105]');

        // 3. AdmissionAnnouncementMail (Accepted -> has LoA attachment)
        $announcementMail = new AdmissionAnnouncementMail($app);
        $announcementMail->assertHasSubject('Hasil Seleksi Pendaftaran Mahasiswa Internasional UINSSC [DITERIMA / ACCEPTED]');
        $attachments = $announcementMail->attachments();
        $this->assertCount(1, $attachments);
    }
}
