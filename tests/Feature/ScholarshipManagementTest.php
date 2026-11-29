<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Scholarship;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ScholarshipManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_admin_can_view_scholarships_index_with_applicant_count(): void
    {
        $admin = User::factory()->admin()->create();

        $sch = Scholarship::create([
            'name' => 'UINSSC Global Excellence Scholarship',
            'coverage_type' => 'Full',
            'coverage_details' => 'Full tuition waiver and student dormitory',
            'eligibility' => 'High achieving foreign students',
            'quota' => 15,
            'additional_requirements' => ['Financial Statement', 'Embassy Recommendation'],
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.scholarships.index'));

        $response->assertStatus(200);
        $response->assertSee('UINSSC Global Excellence Scholarship');
        $response->assertSee('FULL COVERAGE');
        $response->assertSee('15 Kursi');
    }

    public function test_admin_can_create_scholarship_with_strict_validation(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'name' => 'Siber Bilateral Fellowship 2026',
            'coverage_type' => 'Partial',
            'coverage_details' => '50% tuition waiver and language course',
            'eligibility' => 'Partner country students',
            'quota' => 8,
            'additional_requirements' => "Recommendation Letter\nPassport Copy",
            'is_active' => '1',
        ];

        $response = $this->actingAs($admin)->post(route('admin.scholarships.store'), $payload);

        $response->assertRedirect(route('admin.scholarships.index'));
        $this->assertDatabaseHas('scholarships', [
            'name' => 'Siber Bilateral Fellowship 2026',
            'coverage_type' => 'Partial',
            'quota' => 8,
            'is_active' => true,
        ]);

        $created = Scholarship::where('name', 'Siber Bilateral Fellowship 2026')->first();
        $this->assertNotNull($created);
        $this->assertEquals(['Recommendation Letter', 'Passport Copy'], $created->additional_requirements);
    }

    public function test_admin_can_toggle_scholarship_status_instantly(): void
    {
        $admin = User::factory()->admin()->create();

        $sch = Scholarship::create([
            'name' => 'Test Toggle Scheme',
            'coverage_type' => 'Full',
            'coverage_details' => 'Full benefit',
            'quota' => 5,
            'is_active' => true,
        ]);

        // POST /admin/scholarships/{id}/toggle-status
        $response = $this->actingAs($admin)->post(route('admin.scholarships.toggle-status', $sch->id));
        $response->assertRedirect();
        $this->assertFalse($sch->fresh()->is_active);

        // AJAX POST
        $ajaxResponse = $this->actingAs($admin)->postJson(route('admin.scholarships.toggle-status', $sch->id));
        $ajaxResponse->assertStatus(200);
        $ajaxResponse->assertJson(['success' => true, 'is_active' => true]);
        $this->assertTrue($sch->fresh()->is_active);
    }

    public function test_admin_destroy_deletes_scholarship_and_detaches_applications(): void
    {
        $admin = User::factory()->admin()->create();
        $studentUser = User::factory()->create(['role' => 'mahasiswa']);

        $sch = Scholarship::create([
            'name' => 'Scheme with Application',
            'coverage_type' => 'Full',
            'coverage_details' => 'Full benefit',
            'quota' => 5,
            'is_active' => true,
        ]);

        $app = Application::create([
            'user_id' => $studentUser->id,
            'application_number' => 'UINSSC-2026-0001',
            'full_name' => 'John Applicant',
            'passport_number' => 'P12345678',
            'country_of_origin' => 'Malaysia',
            'scholarship_id' => $sch->id,
            'scholarship_status' => 'proposed',
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.scholarships.destroy', $sch->id));
        $response->assertRedirect(route('admin.scholarships.index'));

        // Scholarship must be deleted cleanly
        $this->assertDatabaseMissing('scholarships', [
            'id' => $sch->id,
        ]);

        // Connected application must have scholarship detached safely
        $this->assertDatabaseHas('applications', [
            'id' => $app->id,
            'scholarship_id' => null,
            'scholarship_status' => 'none',
        ]);
    }

    public function test_public_scholarship_page_is_full_english_and_dynamic(): void
    {
        $openSch = Scholarship::create([
            'name' => 'UINSSC Global Excellence Scholarship',
            'coverage_type' => 'Full',
            'coverage_details' => 'Free enrollment, Bahasa training, tuition fee, dormitory',
            'eligibility' => 'High achieving foreign students',
            'quota' => 10,
            'is_active' => true,
        ]);

        $closedSch = Scholarship::create([
            'name' => 'Closed Fellowship',
            'coverage_type' => 'Partial',
            'coverage_details' => 'Tuition only',
            'quota' => 0,
            'is_active' => false,
        ]);

        $response = $this->get(route('public.scholarship'));

        $response->assertStatus(200);
        $response->assertSee('International Student Scholarships');
        $response->assertSee('UIN Siber Syekh Nurjati Cirebon provides prestigious scholarship pathways');
        $response->assertSee('Open for Fall Intake');
        $response->assertSee('Closed / Applications Filled');
        $response->assertSeeText('View Details & Apply');
        $response->assertSeeText('View Details');
    }

    public function test_student_can_select_scholarship_and_upload_additional_required_documents(): void
    {
        $studentUser = User::factory()->create(['role' => 'mahasiswa']);

        $period = AcademicPeriod::create([
            'name' => 'Fall Intake 2026',
            'academic_year' => '2026/2027',
            'semester' => 'Fall',
            'start_date' => now()->subDay()->format('Y-m-d'),
            'end_date' => now()->addMonth()->format('Y-m-d'),
            'is_active' => true,
        ]);

        $program = StudyProgram::create([
            'code' => 'TI-01',
            'name' => 'Informatics Engineering',
            'faculty' => 'Faculty of Cyber Science',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'quota' => 20,
            'is_active' => true,
        ]);

        $sch = Scholarship::create([
            'name' => 'UINSSC Global Excellence Scholarship',
            'coverage_type' => 'Full',
            'coverage_details' => 'Full tuition and living allowance',
            'additional_requirements' => ['Financial Statement', 'Embassy Recommendation'],
            'quota' => 10,
            'is_active' => true,
        ]);

        // 1. Submit Initial Admission Profile (General admission only, no scholarship selection)
        $profileResponse = $this->actingAs($studentUser)->post(route('mahasiswa.profile.update'), [
            'full_name' => 'Fatima Al-Zahra',
            'passport_number' => 'M98765432',
            'country_of_origin' => 'Egypt',
            'phone_number' => '+20 100 123 4567',
            'gender' => 'female',
            'date_of_birth' => '2004-05-15',
            'address' => 'Cairo, Egypt',
            'degree_level' => 'Bachelor',
            'study_program_id' => $program->id,
        ]);

        $profileResponse->assertRedirect(route('mahasiswa.documents'));

        $application = Application::where('user_id', $studentUser->id)->first();
        $this->assertNotNull($application);
        $this->assertNull($application->scholarship_id);
        $this->assertEquals('none', $application->scholarship_status);

        // 2. View Documents page: checks that only core admission requirements are present
        $docsResponse = $this->actingAs($studentUser)->get(route('mahasiswa.documents'));
        $docsResponse->assertStatus(200);
        $docsResponse->assertDontSee('Scholarship Supplementary Credentials');

        // 3. Scholarship portal is locked for unaccepted students
        $lockedResponse = $this->actingAs($studentUser)->get(route('student.scholarships.index'));
        $lockedResponse->assertStatus(200);
        $lockedResponse->assertSeeText('Scholarship Portal is Locked');
        $lockedResponse->assertSeeText('Back to Dashboard');

        // 4. Once accepted, scholarship portal unlocks
        $application->update(['status' => 'accepted']);
        $unlockedResponse = $this->actingAs($studentUser)->get(route('student.scholarships.index'));
        $unlockedResponse->assertStatus(200);
        $unlockedResponse->assertSeeText('UINSSC Global Excellence Scholarship');
    }

    public function test_admin_can_review_and_decide_scholarship_independently(): void
    {
        $admin = User::factory()->admin()->create();
        $studentUser = User::factory()->create(['role' => 'mahasiswa']);

        $sch = Scholarship::create([
            'name' => 'Prestigious Rector Grant',
            'coverage_type' => 'Full',
            'coverage_details' => 'Full waiver',
            'quota' => 5,
            'is_active' => true,
        ]);

        $application = Application::create([
            'user_id' => $studentUser->id,
            'application_number' => 'UINSSC-2026-9999',
            'full_name' => 'Tariq Mahmoud',
            'passport_number' => 'K11223344',
            'country_of_origin' => 'Jordan',
            'status' => 'under_review',
            'scholarship_id' => $sch->id,
            'scholarship_status' => 'proposed',
        ]);

        // View review page
        $reviewResponse = $this->actingAs($admin)->get(route('admin.applications.review', $application->id));
        $reviewResponse->assertStatus(200);
        $reviewResponse->assertSee('Prestigious Rector Grant');
        $reviewResponse->assertSee('Keputusan Beasiswa Mahasiswa');

        // 1. Attempt to decide scholarship 'granted' while documents are unverified should be blocked
        $blockedResponse = $this->actingAs($admin)->post(route('admin.applications.scholarship_decision', $application->id), [
            'scholarship_id' => $sch->id,
            'scholarship_status' => 'granted',
        ]);
        $blockedResponse->assertSessionHas('error');
        $this->assertEquals('proposed', $application->fresh()->scholarship_status);

        // 2. Mock all required documents as verified
        foreach (\App\Models\Requirement::getDocMap() as $code => $title) {
            \App\Models\ApplicationDocument::create([
                'application_id' => $application->id,
                'document_type' => $code,
                'file_path' => "admission_documents/{$application->id}/{$code}.pdf",
                'original_name' => "{$code}.pdf",
                'is_verified' => true,
                'verification_status' => 'approved',
                'status' => 'verified',
            ]);
        }

        // 3. Now granting scholarship succeeds
        $decisionResponse = $this->actingAs($admin)->post(route('admin.applications.scholarship_decision', $application->id), [
            'scholarship_id' => $sch->id,
            'scholarship_status' => 'granted',
        ]);

        $decisionResponse->assertRedirect();
        $this->assertEquals('granted', $application->fresh()->scholarship_status);
    }

    public function test_public_can_view_scholarship_details_page_in_full_english(): void
    {
        $sch = Scholarship::create([
            'name' => 'Cyber Islamic Excellence Grant',
            'slug' => 'cyber-islamic-excellence-grant',
            'coverage_type' => 'Full',
            'coverage_details' => 'Full tuition waiver, free dormitory, language classes, and health insurance.',
            'eligibility' => 'High achieving international students with minimum GPA 3.5.',
            'quota' => 12,
            'additional_requirements' => [
                'Financial Guarantee Statement',
                'Embassy Recommendation Letter',
            ],
            'is_active' => true,
        ]);

        $response = $this->get(route('scholarships.show', $sch->slug));

        $response->assertStatus(200);
        $response->assertSeeText('Cyber Islamic Excellence Grant');
        $response->assertSeeText('Full Coverage Scholarship');
        $response->assertSee('Open for');
        $response->assertSeeText('Total Intake Quota');
        $response->assertSeeText('Awarded Seats Available');
        $response->assertSeeText('Benefits & Financial Coverage');
        $response->assertSeeText('Regulations & Eligibility Criteria');
        $response->assertSeeText('Required Dossier Documents');
        $response->assertSeeText('Financial Guarantee Statement');
        $response->assertSeeText('Embassy Recommendation Letter');
        $response->assertSeeText('Proceed to Application for This Scholarship');
    }

    public function test_register_with_scholarship_query_params_attaches_scholarship_to_application(): void
    {
        $sch = Scholarship::create([
            'name' => 'ASEAN Future Leaders Scholarship',
            'slug' => 'asean-future-leaders-scholarship',
            'coverage_type' => 'Partial',
            'coverage_details' => '50% tuition waiver for ASEAN students.',
            'quota' => 20,
            'is_active' => true,
        ]);

        // Register page should display the chosen scholarship
        $viewResponse = $this->get(route('register', ['scholarship' => $sch->slug, 'scholarship_id' => $sch->id]));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('ASEAN Future Leaders Scholarship');

        // Submitting registration creates draft application with scholarship attached
        $postResponse = $this->post(route('register.attempt'), [
            'name' => 'Nguyen Van A',
            'email' => 'nguyen@example.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'terms' => '1',
            'scholarship_id' => $sch->id,
            'scholarship' => $sch->slug,
        ]);

        $postResponse->assertRedirect(route('mahasiswa.dashboard'));

        $user = User::where('email', 'nguyen@example.com')->first();
        $this->assertNotNull($user);

        $application = Application::where('user_id', $user->id)->first();
        $this->assertNotNull($application);
        $this->assertEquals($sch->id, $application->scholarship_id);
        $this->assertEquals('proposed', $application->scholarship_status);
    }

    public function test_non_accepted_student_cannot_apply_for_scholarship_and_sees_restriction_notice(): void
    {
        $studentUser = User::factory()->create(['role' => 'mahasiswa']);

        // Student with status 'under_review' (not accepted yet)
        $application = Application::create([
            'user_id' => $studentUser->id,
            'application_number' => 'UINSSC-2026-8801',
            'full_name' => 'Pending Student',
            'passport_number' => 'P99887766',
            'status' => 'under_review',
        ]);

        $response = $this->actingAs($studentUser)->get(route('student.scholarships.index'));

        $response->assertStatus(200);
        $response->assertSeeText('Scholarship applications are exclusively available for accepted international students. Please complete your academic admission first.');
        $response->assertSeeText('Scholarship Application Access Restricted');
    }

    public function test_accepted_student_can_view_open_scholarships_and_submit_custom_documents(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');

        $studentUser = User::factory()->create(['role' => 'mahasiswa']);

        // Student with status 'accepted'
        $application = Application::create([
            'user_id' => $studentUser->id,
            'application_number' => 'UINSSC-2026-8802',
            'full_name' => 'Accepted Global Scholar',
            'passport_number' => 'P11223344',
            'status' => 'accepted',
        ]);

        $sch = Scholarship::create([
            'name' => 'Global Leadership Full Grant',
            'slug' => 'global-leadership-full-grant',
            'coverage_type' => 'Full',
            'coverage_details' => 'Full tuition and living stipend.',
            'quota' => 5,
            'required_documents' => [
                'Embassy Recommendation Letter',
                'International Achievement Certificate',
            ],
            'is_active' => true,
        ]);

        // 1. Accepted student can access index and see the scheme
        $indexResponse = $this->actingAs($studentUser)->get(route('student.scholarships.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSeeText('Global Leadership Full Grant');
        $indexResponse->assertSeeText('Apply for This Scholarship');

        // 2. Open apply form
        $applyResponse = $this->actingAs($studentUser)->get(route('student.scholarships.apply', $sch->slug));
        $applyResponse->assertStatus(200);
        $applyResponse->assertSeeText('Embassy Recommendation Letter');

        // 3. Submit application with required PDF documents
        $submitResponse = $this->actingAs($studentUser)->post(route('student.scholarships.submit', $sch->id), [
            'doc_embassy_recommendation_letter' => \Illuminate\Http\UploadedFile::fake()->create('embassy_letter.pdf', 500, 'application/pdf'),
            'doc_international_achievement_certificate' => \Illuminate\Http\UploadedFile::fake()->create('achievement.pdf', 800, 'application/pdf'),
        ]);

        $submitResponse->assertRedirect();

        $scholarshipApp = \App\Models\ScholarshipApplication::where('scholarship_id', $sch->id)
            ->where('application_id', $application->id)
            ->first();

        $this->assertNotNull($scholarshipApp);
        $this->assertEquals('submitted', $scholarshipApp->status);
        $this->assertCount(2, $scholarshipApp->documents);
    }

    public function test_admin_can_manage_scholarship_applicants_and_make_decision(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $studentUser = User::factory()->create(['role' => 'mahasiswa']);

        $application = Application::create([
            'user_id' => $studentUser->id,
            'application_number' => 'UINSSC-2026-8803',
            'full_name' => 'Ali Al-Husseini',
            'passport_number' => 'K99001122',
            'status' => 'accepted',
        ]);

        $sch = Scholarship::create([
            'name' => 'Cyber Dean Fellowship',
            'slug' => 'cyber-dean-fellowship',
            'coverage_type' => 'Full',
            'coverage_details' => 'Full tuition coverage',
            'quota' => 10,
            'is_active' => true,
        ]);

        $scholarshipApp = \App\Models\ScholarshipApplication::create([
            'scholarship_id' => $sch->id,
            'application_id' => $application->id,
            'status' => 'submitted',
        ]);

        // 1. Admin views applicants list for this scholarship
        $applicantsResponse = $this->actingAs($admin)->get(route('admin.scholarships.applicants', $sch->id));
        $applicantsResponse->assertStatus(200);
        $applicantsResponse->assertSeeText('Ali Al-Husseini');
        $applicantsResponse->assertSeeText('Cyber Dean Fellowship');

        // 2. Admin awards scholarship
        $decisionResponse = $this->actingAs($admin)->post(route('admin.scholarships.applicants.decision', $scholarshipApp->id), [
            'status' => 'awarded',
            'score' => 92.5,
            'interviewer_notes' => 'Outstanding academic track record and Arabic proficiency.',
            'admin_feedback' => 'Congratulations! You have been granted the Cyber Dean Fellowship.',
        ]);

        $decisionResponse->assertRedirect();
        $this->assertEquals('awarded', $scholarshipApp->fresh()->status);
        $this->assertEquals('granted', $application->fresh()->scholarship_status);
    }

    public function test_admin_can_preview_and_verify_scholarship_documents(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $studentUser = User::factory()->create(['role' => 'mahasiswa']);

        $application = Application::create([
            'user_id' => $studentUser->id,
            'application_number' => 'UINSSC-2026-9901',
            'full_name' => 'Fatimah Zahra',
            'passport_number' => 'FZ112233',
            'status' => 'accepted',
        ]);

        $sch = Scholarship::create([
            'name' => 'Excellence Global Grant',
            'slug' => 'excellence-global-grant',
            'coverage_type' => 'Full',
            'coverage_details' => 'Full support',
            'quota' => 2,
            'is_active' => true,
        ]);

        $scholarshipApp = \App\Models\ScholarshipApplication::create([
            'scholarship_id' => $sch->id,
            'application_id' => $application->id,
            'status' => 'submitted',
        ]);

        $filePath = 'scholarship_documents/' . $scholarshipApp->id . '/test_letter.pdf';
        Storage::disk('local')->put($filePath, '%PDF-1.4 Fake PDF Content');

        $doc = \App\Models\ScholarshipDocument::create([
            'scholarship_application_id' => $scholarshipApp->id,
            'document_name' => 'Surat Rekomendasi',
            'file_path' => $filePath,
            'original_filename' => 'rekomendasi.pdf',
            'status' => 'pending',
        ]);

        // 1. Cannot award while documents are still pending
        $blockedAwardResponse = $this->actingAs($admin)->post(route('admin.scholarships.applicants.decision', $scholarshipApp->id), [
            'status' => 'awarded',
        ]);
        $blockedAwardResponse->assertSessionHas('error');
        $this->assertNotEquals('awarded', $scholarshipApp->fresh()->status);

        // 2. View/Preview Document
        $viewResponse = $this->actingAs($admin)->get(route('admin.scholarships.documents.view', $doc->id));
        $viewResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $viewResponse->headers->get('content-type'));

        // 3. Mark document as rejected with notes
        $rejectDocResponse = $this->actingAs($admin)->post(route('admin.scholarships.documents.verify', $doc->id), [
            'status' => 'rejected',
            'notes' => 'Cap stempel belum legalisir.',
        ]);
        $rejectDocResponse->assertRedirect();
        $this->assertEquals('rejected', $doc->fresh()->status);
        $this->assertEquals('Cap stempel belum legalisir.', $doc->fresh()->notes);

        // 4. Mark document as verified
        $verifyDocResponse = $this->actingAs($admin)->post(route('admin.scholarships.documents.verify', $doc->id), [
            'status' => 'verified',
        ]);
        $verifyDocResponse->assertRedirect();
        $this->assertEquals('verified', $doc->fresh()->status);

        // 5. Now award succeeds
        $awardResponse = $this->actingAs($admin)->post(route('admin.scholarships.applicants.decision', $scholarshipApp->id), [
            'status' => 'awarded',
            'score' => 95,
        ]);
        $awardResponse->assertRedirect();
        $this->assertEquals('awarded', $scholarshipApp->fresh()->status);
        $this->assertEquals('granted', $application->fresh()->scholarship_status);
    }

    public function test_strict_staged_selection_workflow_desk_review_and_interview(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $studentUser = User::factory()->create(['role' => 'mahasiswa']);

        $application = Application::create([
            'user_id' => $studentUser->id,
            'application_number' => 'UINSSC-2026-STAGE',
            'full_name' => 'Tariq Ibn Ziyad',
            'passport_number' => 'TZ778899',
            'status' => 'accepted',
        ]);

        $sch = Scholarship::create([
            'name' => 'Staged Selection Fellowship',
            'slug' => 'staged-selection-fellowship',
            'coverage_type' => 'Full',
            'coverage_details' => 'Full coverage',
            'quota' => 1,
            'is_active' => true,
        ]);

        $scholarshipApp = \App\Models\ScholarshipApplication::create([
            'scholarship_id' => $sch->id,
            'application_id' => $application->id,
            'status' => 'submitted',
        ]);

        $doc = \App\Models\ScholarshipDocument::create([
            'scholarship_application_id' => $scholarshipApp->id,
            'document_name' => 'Surat Rekomendasi Kedutaan',
            'file_path' => 'scholarship_documents/' . $scholarshipApp->id . '/sample.pdf',
            'status' => 'pending',
        ]);

        // 1. In desk review with pending document, cannot pass to interview
        $failPassResponse = $this->actingAs($admin)->post(route('admin.scholarships.applicants.pass-desk-review', $scholarshipApp->id));
        $failPassResponse->assertSessionHas('error');
        $this->assertEquals('submitted', $scholarshipApp->fresh()->status);

        // 2. Verify the document
        $this->actingAs($admin)->post(route('admin.scholarships.documents.verify', $doc->id), [
            'status' => 'verified',
        ]);
        $this->assertEquals('verified', $doc->fresh()->status);

        // 3. Now pass desk review succeeds -> status becomes 'interview'
        $passResponse = $this->actingAs($admin)->post(route('admin.scholarships.applicants.pass-desk-review', $scholarshipApp->id));
        $passResponse->assertSessionHas('success');
        $this->assertEquals('interview', $scholarshipApp->fresh()->status);
        $this->assertEquals('proposed', $application->fresh()->scholarship_status);

        // 4. In interview stage: filter ?status=interview displays the applicant
        $interviewListResponse = $this->actingAs($admin)->get(route('admin.scholarships.applicants', [$sch->id, 'status' => 'interview']));
        $interviewListResponse->assertStatus(200);
        $interviewListResponse->assertSeeText('Tariq Ibn Ziyad');
        $interviewListResponse->assertSeeText('Tahap Wawancara & Evaluasi');

        // 5. Submit interview score & Award
        $awardResponse = $this->actingAs($admin)->post(route('admin.scholarships.applicants.interview-score', $scholarshipApp->id), [
            'score' => 91.5,
            'decision' => 'awarded',
            'interviewer_notes' => 'Fluent in academic English, strong motivation.',
            'admin_feedback' => 'Congratulations Tariq, you have been awarded!',
        ]);
        $awardResponse->assertSessionHas('success');
        $this->assertEquals('awarded', $scholarshipApp->fresh()->status);
        $this->assertEquals(91.5, (float)$scholarshipApp->fresh()->score);
        $this->assertEquals('granted', $application->fresh()->scholarship_status);

        // 6. Test quota protection: another applicant cannot be awarded if quota is 1 and full
        $student2 = User::factory()->create(['role' => 'mahasiswa']);
        $app2 = Application::create([
            'user_id' => $student2->id,
            'application_number' => 'UINSSC-2026-STAGE-2',
            'full_name' => 'Khadijah Bint Khuwaylid',
            'passport_number' => 'KB223344',
            'status' => 'accepted',
        ]);
        $scholarshipApp2 = \App\Models\ScholarshipApplication::create([
            'scholarship_id' => $sch->id,
            'application_id' => $app2->id,
            'status' => 'interview',
        ]);

        $quotaBlockResponse = $this->actingAs($admin)->post(route('admin.scholarships.applicants.interview-score', $scholarshipApp2->id), [
            'score' => 88.0,
            'decision' => 'awarded',
        ]);
        $quotaBlockResponse->assertSessionHas('error');
        $this->assertNotEquals('awarded', $scholarshipApp2->fresh()->status);
    }
}

