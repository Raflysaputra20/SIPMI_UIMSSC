<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningAndBugPreventionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
    }

    public function test_pessimistic_locking_and_quota_rollback_when_full(): void
    {
        Mail::fake();

        $admin = User::factory()->admin()->create();

        $period = AcademicPeriod::create([
            'name' => 'Intake Gasal 2026/2027',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'start_date' => '2026-06-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $program = StudyProgram::create([
            'name' => 'Cyber Security',
            'code' => 'CS-01',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'faculty' => 'FTIK',
            'quota' => 1,
            'is_active' => true,
        ]);

        // Attach with quota = 1
        $period->studyPrograms()->attach($program->id, [
            'quota' => 1,
            'is_open' => true,
        ]);

        // Student 1: already accepted (fills quota)
        $app1 = Application::create([
            'user_id' => User::factory()->mahasiswa()->create()->id,
            'application_number' => 'UINSSC-2026-0001',
            'full_name' => 'Student One',
            'passport_number' => 'PASS001',
            'academic_period_id' => $period->id,
            'study_program_id' => $program->id,
            'status' => 'accepted',
        ]);

        // Student 2: submitted, waiting
        $app2 = Application::create([
            'user_id' => User::factory()->mahasiswa()->create()->id,
            'application_number' => 'UINSSC-2026-0002',
            'full_name' => 'Student Two',
            'passport_number' => 'PASS002',
            'academic_period_id' => $period->id,
            'study_program_id' => $program->id,
            'status' => 'submitted',
        ]);

        // 1. Attempt to accept Student 2 without override -> should fail and rollback
        $response = $this->actingAs($admin)->post(route('admin.applications.update.status', $app2->id), [
            'status' => 'accepted',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $response->assertSessionHas('quota_full', true);

        // Verify status was rolled back
        $this->assertEquals('submitted', $app2->fresh()->status);

        // 2. Attempt with override_quota = true -> should succeed
        $responseOverride = $this->actingAs($admin)->post(route('admin.applications.update.status', $app2->id), [
            'status' => 'accepted',
            'override_quota' => 1,
        ]);

        $responseOverride->assertRedirect();
        $responseOverride->assertSessionHas('success');
        $this->assertEquals('accepted', $app2->fresh()->status);
        $this->assertNotNull($app2->fresh()->loa_hash);
    }

    public function test_document_access_controller_authorization(): void
    {
        $studentA = User::factory()->mahasiswa()->create();
        $studentB = User::factory()->mahasiswa()->create();
        $admin = User::factory()->admin()->create();

        $appA = Application::create([
            'user_id' => $studentA->id,
            'application_number' => 'UINSSC-2026-0003',
            'full_name' => 'Student A',
        ]);

        // Store private document in local disk
        $filePath = 'admission_documents/'.$appA->id.'/passport_secret_hash123.pdf';
        Storage::disk('local')->put($filePath, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");

        $doc = ApplicationDocument::create([
            'application_id' => $appA->id,
            'document_type' => 'passport',
            'file_path' => $filePath,
            'original_name' => 'my_passport.pdf',
        ]);

        // 1. Guest -> redirected to login
        $resGuest = $this->get(route('documents.view', $doc->id));
        $resGuest->assertRedirect(route('login'));

        // 2. Student B (not owner) -> 403 Forbidden
        $resB = $this->actingAs($studentB)->get(route('documents.view', $doc->id));
        $resB->assertStatus(403);

        // 3. Student A (owner) -> 200 OK
        $resA = $this->actingAs($studentA)->get(route('documents.view', $doc->id));
        $resA->assertOk();
        $resA->assertHeader('Content-Type', 'application/pdf');

        // 4. Admin -> 200 OK
        $resAdmin = $this->actingAs($admin)->get(route('documents.view', $doc->id));
        $resAdmin->assertOk();
        $resAdmin->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_form_request_strict_mime_and_size_validation(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $app = Application::create([
            'user_id' => $student->id,
            'application_number' => 'UINSSC-2026-0004',
            'full_name' => $student->name,
            'status' => 'draft',
        ]);

        // 1. Uploading a .php or .txt file as certificate -> rejected
        $fakeScript = UploadedFile::fake()->create('malicious.php', 100, 'text/plain');
        $resBad = $this->actingAs($student)->post(route('mahasiswa.documents.upload'), [
            'document_type' => 'passport',
            'document_file' => $fakeScript,
        ]);
        $resBad->assertSessionHasErrors('document_file');

        // 2. Uploading a valid PDF <= 2MB -> accepted and stored with unguessable sanitized name
        $validPdf = UploadedFile::fake()->create('official_passport.pdf', 300, 'application/pdf');
        $resGood = $this->actingAs($student)->post(route('mahasiswa.documents.upload'), [
            'document_type' => 'passport',
            'document_file' => $validPdf,
        ]);
        $resGood->assertRedirect();
        $resGood->assertSessionHas('success');

        $doc = ApplicationDocument::where('application_id', $app->id)
            ->where('document_type', 'passport')
            ->first();

        $this->assertNotNull($doc);
        // Ensure not stored with raw original name from client
        $this->assertStringNotContainsString('official_passport.pdf', $doc->file_path);
        $this->assertStringStartsWith('admission_documents/'.$app->id.'/passport_', $doc->file_path);
        Storage::disk('local')->assertExists($doc->file_path);
    }

    public function test_unique_passport_per_period_constraint(): void
    {
        $period1 = AcademicPeriod::create([
            'name' => 'Intake 2026',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'is_active' => true,
        ]);

        $program = StudyProgram::create([
            'name' => 'Software Eng',
            'code' => 'SE-01',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'faculty' => 'FTIK',
            'is_active' => true,
        ]);

        // First application with passport X12345 in Period 1
        Application::create([
            'user_id' => User::factory()->mahasiswa()->create()->id,
            'application_number' => 'UINSSC-2026-0005',
            'full_name' => 'First User',
            'passport_number' => 'X12345',
            'academic_period_id' => $period1->id,
            'study_program_id' => $program->id,
            'status' => 'submitted',
        ]);

        // Second student attempting to register the SAME passport in Period 1
        $student2 = User::factory()->mahasiswa()->create();
        $app2 = Application::create([
            'user_id' => $student2->id,
            'application_number' => 'UINSSC-2026-0006',
            'full_name' => 'Second User',
            'academic_period_id' => $period1->id,
            'status' => 'draft',
        ]);

        $resDuplicate = $this->actingAs($student2)->post(route('mahasiswa.profile.update'), [
            'full_name' => 'Second User',
            'passport_number' => 'X12345', // duplicate in same period!
            'country_of_origin' => 'Malaysia',
            'phone_number' => '+60123456789',
            'gender' => 'male',
            'date_of_birth' => '2002-05-10',
            'address' => 'Kuala Lumpur',
            'degree_level' => 'Bachelor',
            'study_program_id' => $program->id,
        ]);

        $resDuplicate->assertSessionHasErrors('passport_number');
    }

    public function test_server_side_registration_date_window_validation(): void
    {
        $closedPeriod = AcademicPeriod::create([
            'name' => 'Intake Past',
            'academic_year' => '2025/2026',
            'semester' => 'Genap',
            'start_date' => '2025-01-01',
            'end_date' => '2025-04-30',
            'is_active' => true,
        ]);

        $student = User::factory()->mahasiswa()->create();
        $app = Application::create([
            'user_id' => $student->id,
            'application_number' => 'UINSSC-2025-0001',
            'full_name' => 'Past User',
            'academic_period_id' => $closedPeriod->id,
            'status' => 'draft',
        ]);

        $res = $this->actingAs($student)->post(route('mahasiswa.profile.update'), [
            'full_name' => 'Past User',
            'passport_number' => 'Z99999',
            'country_of_origin' => 'Yemen',
            'phone_number' => '+967123456',
            'gender' => 'male',
            'date_of_birth' => '2000-01-01',
            'address' => 'Sanaa',
            'degree_level' => 'Bachelor',
            'study_program_id' => 1,
        ]);

        $res->assertRedirect(route('mahasiswa.profile'));
        $res->assertSessionHas('error');
    }

    public function test_safe_handling_when_smtp_email_fails(): void
    {
        $admin = User::factory()->admin()->create();

        $app = Application::create([
            'user_id' => User::factory()->create(['email' => 'student@test.com'])->id,
            'application_number' => 'UINSSC-2026-0007',
            'full_name' => 'Student Email Test',
            'status' => 'submitted',
        ]);

        // Mock Mail to throw SMTP connection failure exception
        Mail::shouldReceive('to')
            ->once()
            ->andReturnSelf();
        Mail::shouldReceive('send')
            ->once()
            ->andThrow(new \Exception('Connection could not be established with host mailpit:1025'));

        // Admin updates status to accepted
        $response = $this->actingAs($admin)->post(route('admin.applications.update.status', $app->id), [
            'status' => 'accepted',
        ]);

        // Operation should succeed in DB without failing or 500 error!
        $response->assertRedirect();
        $response->assertSessionHas('success');
        $response->assertSessionHas('warning', 'Status berhasil diubah, namun email gagal terkirim.');

        $this->assertEquals('accepted', $app->fresh()->status);
        $this->assertNotNull($app->fresh()->loa_number);
    }
}
