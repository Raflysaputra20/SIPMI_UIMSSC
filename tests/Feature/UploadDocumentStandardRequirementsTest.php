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
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadDocumentStandardRequirementsTest extends TestCase
{
    use RefreshDatabase;

    protected User $student;
    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->student = User::factory()->create([
            'role' => 'mahasiswa',
            'email' => 'student.foreign@example.com',
        ]);

        $period = AcademicPeriod::create([
            'name' => 'Intake 2027/2028',
            'academic_year' => '2027/2028',
            'semester' => 'Gasal',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addMonths(2)->toDateString(),
            'is_active' => true,
        ]);

        $prodi = StudyProgram::create([
            'name' => 'Cyber Islamic Studies',
            'code' => 'CIS-01',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Ag.',
            'faculty' => 'Tarbiyah',
            'quota' => 20,
            'is_active' => true,
        ]);

        $this->application = Application::create([
            'user_id' => $this->student->id,
            'study_program_id' => $prodi->id,
            'academic_period_id' => $period->id,
            'application_number' => 'UINSSC-2027-UPLOAD',
            'full_name' => $this->student->name,
            'status' => 'draft',
        ]);
    }

    public function test_student_can_upload_document_without_sql_status_column_error(): void
    {
        $fakePdf = UploadedFile::fake()->create('Manuscript-Adi.pdf', 900, 'application/pdf');

        $response = $this->actingAs($this->student)
            ->post(route('mahasiswa.documents.upload'), [
                'document_type' => 'high_school_certificate',
                'document_file' => $fakePdf,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('application_documents', [
            'application_id' => $this->application->id,
            'document_type' => 'high_school_certificate',
            'original_name' => 'Manuscript-Adi.pdf',
        ]);
    }

    public function test_student_document_upload_page_displays_standard_indonesian_university_requirements(): void
    {
        $response = $this->actingAs($this->student)
            ->get(route('mahasiswa.documents'));

        $response->assertOk();
        // Cek bahasa Inggris
        $response->assertSee('Upload Requirement Documents');
        $response->assertSee('Back to Student Dashboard');
        $response->assertSee('Document Progress:');
        $response->assertSee('Mandatory');

        // Cek persyaratan standar
        $response->assertSee('Financial Guarantee Statement');
        $response->assertSee('Declaration Statement');
    }
}

