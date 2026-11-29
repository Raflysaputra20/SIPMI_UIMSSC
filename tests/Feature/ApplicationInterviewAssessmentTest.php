<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationInterviewAssessmentTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $student;
    protected Application $application;
    protected AcademicPeriod $period;
    protected StudyProgram $prodi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'email' => 'admin.interview@uinssc.ac.id']);
        $this->student = User::factory()->create(['role' => 'mahasiswa', 'email' => 'student.interview@uinssc.ac.id']);

        $this->period = AcademicPeriod::create([
            'name' => 'Intake 2027/2028',
            'academic_year' => '2027/2028',
            'semester' => 'Gasal',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addMonths(2)->toDateString(),
            'is_active' => true,
        ]);

        $this->prodi = StudyProgram::create([
            'name' => 'Cyber Informatics',
            'code' => 'CI-99',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'faculty' => 'FST',
            'quota' => 25,
            'is_active' => true,
        ]);

        $this->application = Application::create([
            'user_id' => $this->student->id,
            'study_program_id' => $this->prodi->id,
            'academic_period_id' => $this->period->id,
            'application_number' => 'UINSSC-2027-ITV01',
            'full_name' => $this->student->name,
            'passport_number' => 'B98765432',
            'status' => 'submitted',
        ]);
    }

    public function test_verify_all_documents_updates_status_to_passed_document_screening(): void
    {
        // Create 10 dummy required documents
        foreach (Application::REQUIRED_DOCUMENTS as $code => $title) {
            ApplicationDocument::create([
                'application_id' => $this->application->id,
                'document_type' => $code,
                'file_path' => 'docs/'.$code.'.pdf',
                'original_name' => $code.'.pdf',
                'file_size' => 150,
                'verification_status' => 'pending',
                'status' => 'pending',
            ]);
        }

        $response = $this->actingAs($this->admin)
            ->post(route('admin.applications.verify.all', $this->application->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->application->refresh();
        $this->assertEquals('passed_document_screening', $this->application->status);
    }

    public function test_admin_can_schedule_online_interview(): void
    {
        $this->application->update(['status' => 'passed_document_screening']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.applications.interview.schedule', $this->application->id), [
                'interview_date' => now()->addDays(3)->format('Y-m-d H:i:s'),
                'interview_platform' => 'Google Meet',
                'interview_link' => 'https://meet.google.com/abc-defg-hij',
                'interview_interviewer' => 'Dr. H. Ahmad Fauzi, M.Ag.',
                'interview_notes' => 'Please have your original passport and certificate ready.',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->application->refresh();
        $this->assertEquals('interview_scheduled', $this->application->status);
        $this->assertEquals('Google Meet', $this->application->interview_platform);
        $this->assertEquals('https://meet.google.com/abc-defg-hij', $this->application->interview_link);
    }

    public function test_admin_can_submit_interview_evaluation_and_scores(): void
    {
        $this->application->update([
            'status' => 'interview_scheduled',
            'interview_date' => now()->addDay(),
            'interview_link' => 'https://meet.google.com/test',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.applications.interview.evaluation', $this->application->id), [
                'interview_language_score' => 88,
                'interview_academic_score' => 92,
                'interview_recommendation' => 'Sangat Direkomendasikan',
                'interview_notes' => 'Candidate exhibits exceptional academic commitment and fluency.',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->application->refresh();
        $this->assertEquals(88, $this->application->interview_language_score);
        $this->assertEquals(92, $this->application->interview_academic_score);
        $this->assertEquals('Sangat Direkomendasikan', $this->application->interview_recommendation);
    }

    public function test_student_dashboard_displays_interview_invitation_banner(): void
    {
        $this->application->update([
            'status' => 'interview_scheduled',
            'interview_date' => now()->addDays(2),
            'interview_platform' => 'Zoom Meeting',
            'interview_link' => 'https://zoom.us/j/123456789',
            'interview_interviewer' => 'Prof. Dr. Syekh Nurjati',
        ]);

        $response = $this->actingAs($this->student)->get(route('student.dashboard'));

        $response->assertOk();
        $response->assertSee('Interview Invitation &bull; Online Assessment Scheduled', false);
        $response->assertSee('https://zoom.us/j/123456789');
        $response->assertSee('Zoom Meeting');
        $response->assertSee('Prof. Dr. Syekh Nurjati');
    }

    public function test_loa_download_only_allowed_when_accepted(): void
    {
        // 1. When status is still interview_scheduled, download LoA must be blocked
        $this->application->update(['status' => 'interview_scheduled']);

        $response = $this->actingAs($this->admin)->get(route('admin.applications.loa.download', $this->application->id));
        $response->assertRedirect();
        $response->assertSessionHas('error');

        // 2. When status becomes accepted, download LoA succeeds
        $this->application->update(['status' => 'accepted']);
        $this->application->ensureLoaDetails();

        $response = $this->actingAs($this->admin)->get(route('admin.applications.loa.download', $this->application->id));
        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }
}

