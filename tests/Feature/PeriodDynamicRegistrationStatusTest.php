<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\Requirement;
use App\Models\StudyProgram;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeriodDynamicRegistrationStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_academic_period_registration_status_calculation(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-15 10:00:00'));

        // 1. Upcoming Period
        $upcoming = AcademicPeriod::create([
            'name' => 'Intake Ganjil 2026',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'start_date' => '2026-07-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $this->assertEquals('upcoming', $upcoming->registration_status);
        $this->assertEquals('Akan Datang', $upcoming->registration_status_label);
        $this->assertFalse($upcoming->isRegistrationOpen());
        $this->assertStringContainsString('Akan Datang', (string) $upcoming->status_badge);
        $this->assertStringContainsString('bg-blue-50', (string) $upcoming->status_badge);

        // 2. Open Period (Active and within dates)
        $open = AcademicPeriod::create([
            'name' => 'Intake Berjalan 2026',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-30',
            'is_active' => true,
        ]);

        $this->assertEquals('open', $open->registration_status);
        $this->assertEquals('Sedang Dibuka', $open->registration_status_label);
        $this->assertTrue($open->isRegistrationOpen());
        $this->assertStringContainsString('Sedang Dibuka', (string) $open->status_badge);
        $this->assertStringContainsString('bg-emerald-50', (string) $open->status_badge);

        // 3. Closed Period (Date expired)
        $closed = AcademicPeriod::create([
            'name' => 'Intake Lalu 2025',
            'academic_year' => '2025/2026',
            'semester' => 'Genap',
            'start_date' => '2026-01-01',
            'end_date' => '2026-03-31',
            'is_active' => false,
        ]);

        $this->assertEquals('closed', $closed->registration_status);
        $this->assertEquals('Sudah Ditutup', $closed->registration_status_label);
        $this->assertFalse($closed->isRegistrationOpen());
        $this->assertStringContainsString('Sudah Ditutup', (string) $closed->status_badge);
        $this->assertStringContainsString('bg-rose-50', (string) $closed->status_badge);

        // 4. Period active but expired (Closed with warning state)
        $activeExpired = AcademicPeriod::create([
            'name' => 'Intake Expired But Active',
            'academic_year' => '2025/2026',
            'semester' => 'Genap',
            'start_date' => '2026-01-01',
            'end_date' => '2026-05-31',
            'is_active' => true,
        ]);

        $this->assertEquals('closed', $activeExpired->registration_status);
        $this->assertFalse($activeExpired->isRegistrationOpen());

        Carbon::setTestNow(); // Reset Carbon
    }

    public function test_scope_active_registration_and_current_open_helper(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-15 10:00:00'));

        $openPeriod = AcademicPeriod::create([
            'name' => 'Open Intake',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-30',
            'is_active' => true,
        ]);

        $closedPeriod = AcademicPeriod::create([
            'name' => 'Expired Intake',
            'academic_year' => '2025/2026',
            'semester' => 'Genap',
            'start_date' => '2026-01-01',
            'end_date' => '2026-05-31',
            'is_active' => true,
        ]);

        $this->assertEquals($openPeriod->id, AcademicPeriod::currentOpen()?->id);
        $this->assertEquals(1, AcademicPeriod::activeRegistration()->count());

        Carbon::setTestNow();
    }

    public function test_admin_periods_index_shows_dynamic_status_badges_and_warning(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-15 10:00:00'));

        $admin = User::factory()->admin()->create();

        $activeExpired = AcademicPeriod::create([
            'name' => 'Periode Aktif Kedaluwarsa',
            'academic_year' => '2025/2026',
            'semester' => 'Genap',
            'start_date' => '2026-01-01',
            'end_date' => '2026-05-31',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.periods.index'));

        $response->assertOk();
        $response->assertSee('Sudah Ditutup');
        $response->assertSee('Periode aktif namun tanggal pendaftaran telah berakhir');

        Carbon::setTestNow();
    }

    public function test_student_cannot_submit_application_when_period_registration_is_closed(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-15 10:00:00'));

        $closedPeriod = AcademicPeriod::create([
            'name' => 'Intake Telah Ditutup',
            'academic_year' => '2025/2026',
            'semester' => 'Genap',
            'start_date' => '2026-01-01',
            'end_date' => '2026-05-31',
            'is_active' => true,
        ]);

        $student = User::factory()->mahasiswa()->create();
        $program = StudyProgram::create([
            'name' => 'Computer Science',
            'code' => 'CS-01',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'faculty' => 'FTIK',
            'is_active' => true,
        ]);

        $application = Application::create([
            'user_id' => $student->id,
            'application_number' => 'UINSSC-2026-0001',
            'full_name' => $student->name,
            'status' => 'draft',
            'degree_level' => 'Bachelor',
            'study_program_id' => $program->id,
            'passport_number' => 'PASS123456',
            'academic_period_id' => $closedPeriod->id,
        ]);

        $req = Requirement::firstOrCreate(
            ['code' => 'passport'],
            [
                'title' => 'Paspor',
                'is_mandatory' => true,
                'is_active' => true,
                'allowed_types' => ['pdf'],
                'max_size_kb' => 2048,
            ]
        );
        $closedPeriod->requirements()->attach($req->id, ['is_mandatory' => true, 'is_active' => true]);

        // Upload doc
        $application->documents()->create([
            'document_type' => 'passport',
            'file_path' => 'documents/test.pdf',
            'original_name' => 'test.pdf',
            'file_size' => 100,
        ]);

        // Attempt submit
        $response = $this->actingAs($student)->post(route('mahasiswa.submit'));

        $response->assertRedirect(route('mahasiswa.dashboard'));
        $response->assertSessionHas('error');
        $this->assertEquals('draft', $application->fresh()->status);

        Carbon::setTestNow();
    }

    public function test_student_can_submit_application_when_period_registration_is_open(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-15 10:00:00'));

        $openPeriod = AcademicPeriod::create([
            'name' => 'Intake Sedang Dibuka',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-30',
            'is_active' => true,
        ]);

        $student = User::factory()->mahasiswa()->create();
        $program = StudyProgram::create([
            'name' => 'Computer Science',
            'code' => 'CS-02',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'faculty' => 'FTIK',
            'is_active' => true,
        ]);

        $application = Application::create([
            'user_id' => $student->id,
            'application_number' => 'UINSSC-2026-0002',
            'full_name' => $student->name,
            'status' => 'draft',
            'degree_level' => 'Bachelor',
            'study_program_id' => $program->id,
            'passport_number' => 'PASS987654',
            'academic_period_id' => $openPeriod->id,
        ]);

        $req = Requirement::firstOrCreate(
            ['code' => 'passport'],
            [
                'title' => 'Paspor',
                'is_mandatory' => true,
                'is_active' => true,
                'allowed_types' => ['pdf'],
                'max_size_kb' => 2048,
            ]
        );
        $openPeriod->requirements()->attach($req->id, ['is_mandatory' => true, 'is_active' => true]);

        // Upload doc
        $application->documents()->create([
            'document_type' => 'passport',
            'file_path' => 'documents/test.pdf',
            'original_name' => 'test.pdf',
            'file_size' => 100,
        ]);

        // Attempt submit
        $response = $this->actingAs($student)->post(route('mahasiswa.submit'));

        $response->assertRedirect(route('mahasiswa.dashboard'));
        $response->assertSessionHas('success');
        $this->assertEquals('submitted', $application->fresh()->status);

        Carbon::setTestNow();
    }
}
