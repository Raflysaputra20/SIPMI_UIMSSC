<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicPeriodTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_academic_periods_index(): void
    {
        $admin = User::factory()->admin()->create();

        $period = AcademicPeriod::create([
            'name' => 'Tahun Akademik 2026/2027 - Fall Intake',
            'academic_year' => '2026/2027',
            'semester' => 'Fall',
            'start_date' => '2026-07-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.periods.index'));

        $response->assertStatus(200);
        $response->assertSee('Tahun Akademik 2026/2027 - Fall Intake');
        $response->assertSee('Manajemen Periode Tahun Akademik');
    }

    public function test_admin_can_create_academic_period(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.periods.store'), [
            'name' => 'Tahun Akademik 2027/2028 - Fall Intake',
            'academic_year' => '2027/2028',
            'semester' => 'Fall',
            'start_date' => '2027-07-01',
            'end_date' => '2027-08-31',
            'is_active' => '1',
            'description' => 'Penerimaan mahasiswa baru 2027/2028',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('academic_periods', [
            'name' => 'Tahun Akademik 2027/2028 - Fall Intake',
            'academic_year' => '2027/2028',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_set_active_period_atomically_ensuring_only_one_active(): void
    {
        $admin = User::factory()->admin()->create();

        $period1 = AcademicPeriod::create([
            'name' => 'Tahun Akademik 2025/2026',
            'academic_year' => '2025/2026',
            'semester' => 'Fall',
            'start_date' => '2025-07-01',
            'end_date' => '2025-08-31',
            'is_active' => true,
        ]);

        $period2 = AcademicPeriod::create([
            'name' => 'Tahun Akademik 2026/2027',
            'academic_year' => '2026/2027',
            'semester' => 'Fall',
            'start_date' => '2026-07-01',
            'end_date' => '2026-08-31',
            'is_active' => false,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.periods.set-active', $period2->id));

        $response->assertRedirect();
        $this->assertFalse($period1->fresh()->is_active);
        $this->assertTrue($period2->fresh()->is_active);
    }

    public function test_admin_can_configure_study_programs_and_quotas_for_period(): void
    {
        $admin = User::factory()->admin()->create();

        $period = AcademicPeriod::create([
            'name' => 'Tahun Akademik 2026/2027',
            'academic_year' => '2026/2027',
            'semester' => 'Fall',
            'start_date' => '2026-07-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $prog1 = StudyProgram::create([
            'code' => 'TI-01',
            'name' => 'Teknik Informatika',
            'faculty' => 'Fakultas Sains',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'quota' => 20,
        ]);

        $prog2 = StudyProgram::create([
            'code' => 'SI-01',
            'name' => 'Sistem Informasi',
            'faculty' => 'Fakultas Sains',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'quota' => 25,
        ]);

        // Open only prog1 with custom quota 40
        $response = $this->actingAs($admin)->post(route('admin.periods.configure.programs', $period->id), [
            'opened_programs' => [$prog1->id],
            'quotas' => [
                $prog1->id => 40,
                $prog2->id => 10,
            ],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('academic_period_study_program', [
            'academic_period_id' => $period->id,
            'study_program_id' => $prog1->id,
            'is_open' => true,
            'quota' => 40,
        ]);

        $this->assertDatabaseHas('academic_period_study_program', [
            'academic_period_id' => $period->id,
            'study_program_id' => $prog2->id,
            'is_open' => false,
        ]);
    }

    public function test_admin_can_manage_schedules_under_period(): void
    {
        $admin = User::factory()->admin()->create();

        $period = AcademicPeriod::create([
            'name' => 'Tahun Akademik 2026/2027',
            'academic_year' => '2026/2027',
            'semester' => 'Fall',
            'start_date' => '2026-07-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.periods.configure.schedules', $period->id), [
            'stage_name' => 'Interview Portofolio',
            'date_label' => '10 - 20 Agustus 2026',
            'order_index' => 1,
            'is_highlighted' => '1',
            'is_active' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('schedules', [
            'academic_period_id' => $period->id,
            'stage_name' => 'Interview Portofolio',
            'date_label' => '10 - 20 Agustus 2026',
        ]);
    }

    public function test_admin_can_copy_settings_from_another_period(): void
    {
        $admin = User::factory()->admin()->create();

        $sourcePeriod = AcademicPeriod::create([
            'name' => 'Periode 2025/2026',
            'academic_year' => '2025/2026',
            'semester' => 'Fall',
            'start_date' => '2025-07-01',
            'end_date' => '2025-08-31',
            'is_active' => false,
        ]);

        $sourcePeriod->schedules()->create([
            'stage_name' => 'Tes Bahasa',
            'date_label' => '05 Agustus 2025',
            'order_index' => 1,
            'is_highlighted' => true,
            'is_active' => true,
        ]);

        $targetPeriod = AcademicPeriod::create([
            'name' => 'Periode 2026/2027',
            'academic_year' => '2026/2027',
            'semester' => 'Fall',
            'start_date' => '2026-07-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.periods.copy-settings', $targetPeriod->id), [
            'source_period_id' => $sourcePeriod->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('schedules', [
            'academic_period_id' => $targetPeriod->id,
            'stage_name' => 'Tes Bahasa',
        ]);
    }

    public function test_mahasiswa_only_sees_opened_study_programs_of_active_period(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        $activePeriod = AcademicPeriod::create([
            'name' => 'Tahun Akademik 2026/2027',
            'academic_year' => '2026/2027',
            'semester' => 'Fall',
            'start_date' => now()->subDay()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
            'is_active' => true,
        ]);

        $openedProgram = StudyProgram::create([
            'code' => 'OPEN-01',
            'name' => 'Program Studi Terbuka',
            'faculty' => 'Fakultas Sains',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'quota' => 20,
            'is_active' => true,
        ]);

        $closedProgram = StudyProgram::create([
            'code' => 'CLOSED-01',
            'name' => 'Program Studi Tertutup',
            'faculty' => 'Fakultas Sains',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'quota' => 20,
            'is_active' => true,
        ]);

        $activePeriod->studyPrograms()->sync([
            $openedProgram->id => ['quota' => 20, 'is_open' => true],
            $closedProgram->id => ['quota' => 0, 'is_open' => false],
        ]);

        $response = $this->actingAs($mahasiswa)->get(route('mahasiswa.profile'));

        $response->assertStatus(200);
        $response->assertSee('Program Studi Terbuka');
        $response->assertDontSee('Program Studi Tertutup');
    }

    public function test_public_pages_display_active_period_and_closed_notice_when_no_active_period(): void
    {
        // 1. Without active period: shows closed notice in hero
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('Admissions are currently closed. Next intake will open soon.');
        $response->assertSee('Read More');

        // 2. With active period: shows clean English active intake banner & Start Application button
        $period = AcademicPeriod::create([
            'name' => 'Tahun Akademik 2026/2027 - Fall Intake',
            'academic_year' => '2026/2027',
            'semester' => 'Fall',
            'start_date' => now()->subDay()->format('Y-m-d'),
            'end_date' => now()->addMonth()->format('Y-m-d'),
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('Active Intake: Academic Year 2026/2027 (Fall Intake)');
        $response->assertSee('Start Application');
        $response->assertSee('Read More');
    }

    public function test_admin_can_activate_period_via_activate_route_and_view_renders_badge_without_button(): void
    {
        $admin = User::factory()->admin()->create();

        $period1 = AcademicPeriod::create([
            'name' => 'Tahun Akademik 2025/2026',
            'academic_year' => '2025/2026',
            'semester' => 'Fall',
            'start_date' => '2025-07-01',
            'end_date' => '2025-08-31',
            'is_active' => true,
        ]);

        $period2 = AcademicPeriod::create([
            'name' => 'Tahun Akademik 2026/2027',
            'academic_year' => '2026/2027',
            'semester' => 'Fall',
            'start_date' => '2026-07-01',
            'end_date' => '2026-08-31',
            'is_active' => false,
        ]);

        // Activate period2 via POST /admin/periods/{id}/activate
        $response = $this->actingAs($admin)->post(route('admin.periods.activate', $period2->id));
        $response->assertRedirect();

        $this->assertFalse($period1->fresh()->is_active);
        $this->assertTrue($period2->fresh()->is_active);

        // Check index view table
        $indexResponse = $this->actingAs($admin)->get(route('admin.periods.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('AKTIF');
        $indexResponse->assertSee('Jadikan Aktif');
    }
}
