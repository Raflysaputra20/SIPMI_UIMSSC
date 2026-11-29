<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationVerifyAllTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $student;
    protected Application $application;
    protected ApplicationDocument $doc1;
    protected ApplicationDocument $doc2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'email' => 'admin.verify@uinssc.ac.id']);
        $this->student = User::factory()->create(['role' => 'mahasiswa', 'email' => 'student.verify@uinssc.ac.id']);

        $period = AcademicPeriod::create([
            'name' => 'Intake 2027',
            'academic_year' => '2027/2028',
            'semester' => 'Gasal',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addMonths(2)->toDateString(),
            'is_active' => true,
        ]);

        $prodi = StudyProgram::create([
            'name' => 'Cyber Informatics',
            'code' => 'CI-01',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'faculty' => 'FST',
            'quota' => 30,
            'is_active' => true,
        ]);

        $this->application = Application::create([
            'user_id' => $this->student->id,
            'study_program_id' => $prodi->id,
            'academic_period_id' => $period->id,
            'application_number' => 'UINSSC-2027-VTEST',
            'full_name' => $this->student->name,
            'status' => 'submitted',
        ]);

        $this->doc1 = ApplicationDocument::create([
            'application_id' => $this->application->id,
            'document_type' => 'high_school_certificate',
            'file_path' => 'docs/cert.pdf',
            'original_name' => 'cert.pdf',
            'verification_status' => 'pending',
        ]);

        $this->doc2 = ApplicationDocument::create([
            'application_id' => $this->application->id,
            'document_type' => 'passport',
            'file_path' => 'docs/passport.pdf',
            'original_name' => 'passport.pdf',
            'verification_status' => 'pending',
        ]);
    }

    public function test_admin_can_verify_single_document_without_where_status_sql_error(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.applications.verify.document', [
                'id' => $this->application->id,
                'documentId' => $this->doc1->id,
            ]), [
                'status' => 'verified',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->doc1->refresh();
        $this->assertTrue((bool)$this->doc1->is_verified);
        $this->assertEquals('approved', $this->doc1->verification_status);
    }

    public function test_admin_can_reject_document_with_feedback_without_where_status_sql_error(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.applications.verify.document', [
                'id' => $this->application->id,
                'documentId' => $this->doc1->id,
            ]), [
                'status' => 'rejected',
                'feedback' => 'Foto dokumen paspor terpotong, silakan unggah ulang halaman identitas penuh.',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->doc1->refresh();
        $this->assertFalse((bool)$this->doc1->is_verified);
        $this->assertEquals('rejected', $this->doc1->verification_status);
        $this->assertEquals('Foto dokumen paspor terpotong, silakan unggah ulang halaman identitas penuh.', $this->doc1->admin_note);

        // Application status becomes action_required
        $this->application->refresh();
        $this->assertEquals('action_required', $this->application->status);
    }

    public function test_admin_can_accept_all_documents_simultaneously(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.applications.verify.all', $this->application->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->doc1->refresh();
        $this->doc2->refresh();

        $this->assertTrue((bool)$this->doc1->is_verified);
        $this->assertEquals('approved', $this->doc1->verification_status);

        $this->assertTrue((bool)$this->doc2->is_verified);
        $this->assertEquals('approved', $this->doc2->verification_status);

        // Application status updated to under_review
        $this->application->refresh();
        $this->assertEquals('under_review', $this->application->status);
    }
}
