<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentRegistrationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $student;
    protected AcademicPeriod $period;
    protected StudyProgram $prodi;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->student = User::factory()->create([
            'role' => 'mahasiswa',
            'email' => 'new.student@uinssc.ac.id',
        ]);

        $this->period = AcademicPeriod::create([
            'name' => 'Intake 2027/2028',
            'academic_year' => '2027/2028',
            'semester' => 'Gasal',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addMonths(2)->toDateString(),
            'is_active' => true,
        ]);

        $this->prodi = StudyProgram::create([
            'name' => 'Informatics Engineering',
            'code' => 'TIF-01',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'faculty' => 'Sains dan Teknologi',
            'quota' => 30,
            'is_active' => true,
        ]);
    }

    public function test_dashboard_redirects_to_apply_form_if_user_has_no_application(): void
    {
        $response = $this->actingAs($this->student)->get(route('student.dashboard'));

        $response->assertRedirect(route('student.apply'));
        $response->assertSessionHas('info', 'Please complete your initial registration form first.');
        $this->assertDatabaseMissing('applications', [
            'user_id' => $this->student->id,
        ]);
    }

    public function test_dashboard_is_read_only_and_does_not_mutate_academic_period(): void
    {
        $app = Application::create([
            'user_id' => $this->student->id,
            'study_program_id' => $this->prodi->id,
            'academic_period_id' => null,
            'application_number' => 'UINSSC-2027-0099',
            'full_name' => $this->student->name,
            'passport_number' => 'A12345678',
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($this->student)->get(route('student.dashboard'));

        $response->assertOk();
        $response->assertViewIs('student.dashboard');

        // Verify that academic_period_id was NOT modified in the database during GET request
        $this->assertDatabaseHas('applications', [
            'id' => $app->id,
            'academic_period_id' => null,
        ]);
    }

    public function test_profile_submission_prevents_duplicate_passport_per_period_gracefully(): void
    {
        // Existing application with passport P12345 in active period
        $otherStudent = User::factory()->create(['role' => 'mahasiswa']);
        Application::create([
            'user_id' => $otherStudent->id,
            'study_program_id' => $this->prodi->id,
            'academic_period_id' => $this->period->id,
            'application_number' => 'UINSSC-2027-0001',
            'full_name' => 'Existing Student',
            'passport_number' => 'P12345',
            'status' => 'submitted',
        ]);

        // New student attempts to register the exact same passport number
        $response = $this->actingAs($this->student)->post(route('mahasiswa.profile.update'), [
            'full_name' => 'New Student',
            'passport_number' => 'P12345',
            'country_of_origin' => 'Malaysia',
            'phone_number' => '+60123456789',
            'gender' => 'male',
            'date_of_birth' => '2005-01-15',
            'address' => 'Kuala Lumpur',
            'degree_level' => 'Bachelor',
            'study_program_id' => $this->prodi->id,
        ]);

        $response->assertSessionHasErrors('passport_number');
        $this->assertDatabaseMissing('applications', [
            'user_id' => $this->student->id,
        ]);
    }

    public function test_student_can_reupload_document_and_clears_feedback(): void
    {
        $app = Application::create([
            'user_id' => $this->student->id,
            'study_program_id' => $this->prodi->id,
            'academic_period_id' => $this->period->id,
            'application_number' => 'UINSSC-2027-REUP',
            'full_name' => $this->student->name,
            'status' => 'action_required',
        ]);

        $doc = ApplicationDocument::create([
            'application_id' => $app->id,
            'document_type' => 'high_school_certificate',
            'file_path' => 'documents/'.$app->id.'/old.pdf',
            'original_name' => 'old.pdf',
            'file_size' => 100,
            'status' => 'rejected',
            'verification_status' => 'rejected',
            'admin_feedback' => 'Document is blurry',
        ]);

        $newPdf = UploadedFile::fake()->create('Clear_Certificate.pdf', 800, 'application/pdf');

        $response = $this->actingAs($this->student)
            ->post(route('student.documents.reupload', $doc->id), [
                'file' => $newPdf,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $doc->refresh();
        $this->assertEquals('pending', $doc->status);
        $this->assertEquals('pending', $doc->verification_status);
        $this->assertNull($doc->admin_feedback);
    }
}

