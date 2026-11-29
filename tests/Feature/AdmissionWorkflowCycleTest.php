<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Requirement;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdmissionWorkflowCycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        Mail::fake();
    }

    public function test_complete_admission_workflow_cycle(): void
    {
        // 1. Setup Admin, Mahasiswa, Periode, Prodi, dan 10 Dokumen
        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();

        $period = AcademicPeriod::create([
            'name' => 'Intake 2027/2028',
            'academic_year' => '2027/2028',
            'semester' => 'Gasal',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addMonths(2)->toDateString(),
            'is_active' => true,
        ]);

        $program = StudyProgram::create([
            'name' => 'Cyber Islamic Studies',
            'code' => 'CIS-01',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Ag.',
            'faculty' => 'FTIK',
            'quota' => 5,
            'is_active' => true,
        ]);

        $period->studyPrograms()->attach($program->id, ['quota' => 5]);

        $application = Application::create([
            'user_id' => $student->id,
            'study_program_id' => $program->id,
            'academic_period_id' => $period->id,
            'application_number' => 'UINSSC-2027-0050',
            'full_name' => $student->name,
            'status' => 'submitted',
        ]);

        // Buat 10 dokumen pendaftaran
        $docKeys = array_keys(Application::REQUIRED_DOCUMENTS);
        $documents = [];
        foreach ($docKeys as $key) {
            $documents[$key] = ApplicationDocument::create([
                'application_id' => $application->id,
                'document_type' => $key,
                'status' => 'pending',
                'verification_status' => 'pending',
                'file_path' => "admission_documents/{$application->id}/{$key}.pdf",
                'original_name' => "{$key}.pdf",
            ]);
        }

        // ============================================================
        // TAHAP 1: Admin mereview dan memverifikasi berkas
        // ============================================================
        $reviewRes = $this->actingAs($admin)->get(route('admin.applications.review', $application->id));
        $reviewRes->assertOk();
        $reviewRes->assertViewHas('totalRequirements', 10);

        // Verifikasi dokumen selain 'photo' -> valid
        foreach ($docKeys as $key) {
            if ($key === 'photo') {
                continue;
            }
            $doc = $documents[$key];
            $verifyRes = $this->actingAs($admin)->post(route('admin.applications.documents.verify', $doc->id), [
                'status' => 'verified',
            ]);
            $verifyRes->assertSessionHas('success');

            $doc->refresh();
            $this->assertEquals('verified', $doc->status);
            $this->assertNotNull($doc->verified_at);
            $this->assertNull($doc->admin_feedback);
        }

        // Dokumen 'photo' ditolak dengan catatan revisi
        $rejectedDoc = $documents['photo'];
        $rejectRes = $this->actingAs($admin)->post(route('admin.applications.documents.verify', $rejectedDoc->id), [
            'status' => 'rejected',
            'feedback' => 'Halaman foto terpotong, tolong unggah scan lengkap beresolusi tinggi.',
        ]);
        $rejectRes->assertSessionHas('success');

        $rejectedDoc->refresh();
        $this->assertEquals('rejected', $rejectedDoc->status);
        $this->assertEquals('Halaman foto terpotong, tolong unggah scan lengkap beresolusi tinggi.', $rejectedDoc->admin_feedback);

        // Status aplikasi otomatis menjadi 'action_required'
        $application->refresh();
        $this->assertEquals('action_required', $application->status);

        // ============================================================
        // TAHAP 2: Admin mencoba accept padahal belum 100% verified -> Gagal
        // ============================================================
        $prematureAccept = $this->actingAs($admin)->post(route('admin.applications.decision', $application->id), [
            'decision' => 'accepted',
        ]);
        $prematureAccept->assertSessionHas('error');
        $this->assertStringContainsString('Seluruh berkas persyaratan harus diverifikasi terlebih dahulu', session('error'));

        // ============================================================
        // TAHAP 3: Mahasiswa membuka dashboard dan mengunggah ulang dokumen revisi
        // ============================================================
        $dashRes = $this->actingAs($student)->get(route('student.dashboard'));
        $dashRes->assertOk();
        $dashRes->assertSee('Action Required');
        $dashRes->assertSee('Halaman foto terpotong, tolong unggah scan lengkap beresolusi tinggi.');

        // Uji coba: Pas foto resmi diizinkan JPG/PNG atau PDF
        $replacementFile = UploadedFile::fake()->create('formal_photograph.jpg', 400, 'image/jpeg');
        $reuploadRes = $this->actingAs($student)->post(route('student.documents.reupload', $rejectedDoc->id), [
            'file' => $replacementFile,
        ]);
        $reuploadRes->assertSessionHas('success');

        $rejectedDoc->refresh();
        $this->assertEquals('pending', $rejectedDoc->status);
        $this->assertNull($rejectedDoc->admin_feedback);

        // Karena tidak ada lagi dokumen yang 'rejected', status aplikasi kembali ke 'under_review'
        $application->refresh();
        $this->assertEquals('under_review', $application->status);

        // ============================================================
        // TAHAP 4: Admin menyetujui dokumen perbaikan & menetapkan Accepted
        // ============================================================
        $verifyFinal = $this->actingAs($admin)->post(route('admin.applications.documents.verify', $rejectedDoc->id), [
            'status' => 'verified',
        ]);
        $verifyFinal->assertSessionHas('success');

        $finalDecisionRes = $this->actingAs($admin)->post(route('admin.applications.decision', $application->id), [
            'decision' => 'accepted',
            'scholarship_scheme' => 'Full Global Cyber Scholarship',
            'notes' => 'Selamat atas kelulusan seleksi berkas dan portofolio.',
        ]);
        $finalDecisionRes->assertSessionHas('success');

        $application->refresh();
        $this->assertEquals('accepted', $application->status);
        $this->assertNotNull($application->loa_token);
        $this->assertEquals(40, strlen($application->loa_token));

        // ============================================================
        // TAHAP 5: Mahasiswa mengunduh LoA resmi ber-QR Code
        // ============================================================
        $downloadRes = $this->actingAs($student)->get(route('student.loa', $application->id));
        $downloadRes->assertOk();
        $downloadRes->assertHeader('content-type', 'application/pdf');

        // ============================================================
        // TAHAP 6: Verifikasi publik melalui QR Code / verify-loa/{token}
        // ============================================================
        $verifyPublicRes = $this->get(route('public.loa.verify', $application->loa_token));
        $verifyPublicRes->assertOk();
        $verifyPublicRes->assertSee($application->full_name);
        $verifyPublicRes->assertSee($application->application_number);

        // ============================================================
        // TAHAP 7: Validasi penguncian berkas saat sudah Accepted
        // ============================================================
        $lockedRes = $this->actingAs($student)->post(route('student.documents.reupload', $rejectedDoc->id), [
            'file' => UploadedFile::fake()->create('attempt.pdf', 300, 'application/pdf'),
        ]);
        $lockedRes->assertSessionHas('error', 'Application is finalized. Document changes are locked.');
    }

    public function test_document_format_rules_enforce_pdf_except_photo(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $application = Application::create([
            'user_id' => $student->id,
            'application_number' => 'UINSSC-2027-0099',
            'full_name' => $student->name,
            'status' => 'action_required',
        ]);

        $passportDoc = ApplicationDocument::create([
            'application_id' => $application->id,
            'document_type' => 'passport',
            'status' => 'rejected',
            'file_path' => 'documents/old.pdf',
        ]);

        // 1. Mengunggah JPG pada dokumen non-photo (misal paspor) HARUS GAGAL
        $invalidUpload = $this->actingAs($student)->post(route('student.documents.reupload', $passportDoc->id), [
            'file' => UploadedFile::fake()->create('fake_passport.jpg', 300, 'image/jpeg'),
        ]);
        $invalidUpload->assertSessionHasErrors('file');

        // 2. Mengunggah PDF valid pada paspor HARUS BERHASIL
        $validUpload = $this->actingAs($student)->post(route('student.documents.reupload', $passportDoc->id), [
            'file' => UploadedFile::fake()->create('valid_passport.pdf', 300, 'application/pdf'),
        ]);
        $validUpload->assertSessionHas('success');
    }
}
