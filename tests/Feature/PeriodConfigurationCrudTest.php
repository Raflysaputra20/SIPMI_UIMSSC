<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\Requirement;
use App\Models\Schedule;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeriodConfigurationCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    private function createPeriod(bool $isActive = true): AcademicPeriod
    {
        return AcademicPeriod::create([
            'name' => 'Intake Gasal 2026/2027',
            'academic_year' => '2026/2027',
            'semester' => 'Gasal',
            'start_date' => '2026-06-01',
            'end_date' => '2026-08-31',
            'is_active' => $isActive,
        ]);
    }

    public function test_configure_page_renders_with_modals_and_crud_elements(): void
    {
        $admin = $this->createAdmin();
        $period = $this->createPeriod();

        $response = $this->actingAs($admin)->get(route('admin.periods.configure', $period->id));

        $response->assertStatus(200);
        $response->assertSee('Kembali ke Daftar Periode');
        $response->assertSee('Tambah Tahapan Jadwal');
        $response->assertSee('Tambah Program Studi');
        $response->assertSee('Tambah Dokumen Persyaratan');
        $response->assertSee('x-teleport="body"', false);
        $response->assertSee('z-[999]');
    }

    public function test_admin_can_crud_schedule_for_period(): void
    {
        $admin = $this->createAdmin();
        $period = $this->createPeriod();

        // 1. Create schedule
        $storeResponse = $this->actingAs($admin)->post(route('admin.periods.configure.schedules', $period->id), [
            'stage_name' => 'Tes Kemampuan Bahasa',
            'date_label' => '01 - 05 Juli 2026',
            'order_index' => 1,
            'is_highlighted' => 0,
            'is_active' => 1,
        ]);

        $storeResponse->assertRedirect();
        $this->assertDatabaseHas('schedules', [
            'academic_period_id' => $period->id,
            'stage_name' => 'Tes Kemampuan Bahasa',
            'date_label' => '01 - 05 Juli 2026',
            'order_index' => 1,
        ]);

        $schedule = Schedule::where('academic_period_id', $period->id)->first();

        // 2. Update schedule
        $updateResponse = $this->actingAs($admin)->put(route('admin.periods.configure.schedules.update', [$period->id, $schedule->id]), [
            'stage_name' => 'Wawancara Daring',
            'date_label' => '10 - 12 Juli 2026',
            'order_index' => 2,
            'is_highlighted' => 1,
            'is_active' => 1,
        ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('schedules', [
            'id' => $schedule->id,
            'stage_name' => 'Wawancara Daring',
            'date_label' => '10 - 12 Juli 2026',
            'order_index' => 2,
        ]);

        // 3. Delete schedule
        $deleteResponse = $this->actingAs($admin)->delete(route('admin.periods.configure.schedules.destroy', [$period->id, $schedule->id]));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }

    public function test_admin_can_crud_study_programs_in_period(): void
    {
        $admin = $this->createAdmin();
        $period = $this->createPeriod();

        $program = StudyProgram::create([
            'code' => 'CS-01',
            'name' => 'Computer Science',
            'faculty' => 'Faculty of Engineering',
            'degree_level' => 'Bachelor',
            'degree_title' => 'B.Sc.',
            'quota' => 25,
            'is_active' => true,
        ]);

        // 1. Add existing program to period
        $addResponse = $this->actingAs($admin)->post(route('admin.periods.configure.programs.add', $period->id), [
            'study_program_id' => $program->id,
            'quota' => 35,
            'is_open' => 1,
        ]);

        $addResponse->assertRedirect();
        $this->assertDatabaseHas('academic_period_study_program', [
            'academic_period_id' => $period->id,
            'study_program_id' => $program->id,
            'quota' => 35,
            'is_open' => 1,
        ]);

        // 1b. Create brand new program on the fly and attach
        $newProgResponse = $this->actingAs($admin)->post(route('admin.periods.configure.programs.add', $period->id), [
            'mode' => 'new',
            'new_name' => 'International Business Law',
            'new_code' => 'IBL-S1',
            'new_faculty' => 'Faculty of Law',
            'new_degree_level' => 'Bachelor',
            'new_degree_title' => 'LL.B.',
            'new_language' => 'English',
            'quota' => 40,
            'is_open' => 1,
        ]);

        $newProgResponse->assertRedirect();
        $this->assertDatabaseHas('study_programs', [
            'code' => 'IBL-S1',
            'name' => 'International Business Law',
        ]);
        $createdProg = StudyProgram::where('code', 'IBL-S1')->first();
        $this->assertDatabaseHas('academic_period_study_program', [
            'academic_period_id' => $period->id,
            'study_program_id' => $createdProg->id,
            'quota' => 40,
        ]);

        // 2. Update program in period
        $updateResponse = $this->actingAs($admin)->put(route('admin.periods.configure.programs.update', [$period->id, $program->id]), [
            'quota' => 45,
            'is_open' => 1,
        ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('academic_period_study_program', [
            'academic_period_id' => $period->id,
            'study_program_id' => $program->id,
            'quota' => 45,
        ]);

        // 3. Prevent detachment if applicant exists
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $application = Application::create([
            'user_id' => $student->id,
            'study_program_id' => $program->id,
            'academic_period_id' => $period->id,
            'application_number' => 'APP-TEST-001',
            'full_name' => 'John Doe',
            'passport_number' => 'PASSPORT123',
            'country_of_origin' => 'Japan',
            'degree_level' => 'Bachelor',
            'status' => 'submitted',
        ]);

        $failedDeleteResponse = $this->actingAs($admin)->delete(route('admin.periods.configure.programs.destroy', [$period->id, $program->id]));
        $failedDeleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('academic_period_study_program', [
            'academic_period_id' => $period->id,
            'study_program_id' => $program->id,
        ]);

        // Remove application, now detachment should succeed
        $application->delete();
        $successDeleteResponse = $this->actingAs($admin)->delete(route('admin.periods.configure.programs.destroy', [$period->id, $program->id]));
        $successDeleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('academic_period_study_program', [
            'academic_period_id' => $period->id,
            'study_program_id' => $program->id,
        ]);
    }

    public function test_admin_can_crud_requirements_for_period(): void
    {
        $admin = $this->createAdmin();
        $period = $this->createPeriod();

        // 1. Create & attach new requirement
        $createResponse = $this->actingAs($admin)->post(route('admin.periods.configure.requirements.create', $period->id), [
            'code' => 'REQ_PASSPORT_PAGE',
            'title' => 'Salinan Halaman Identitas Paspor',
            'description' => 'Masa berlaku minimal 18 bulan',
            'allowed_types' => 'pdf,jpg,png',
            'max_size_mb' => 3,
            'is_mandatory' => 1,
        ]);

        $createResponse->assertRedirect();
        $this->assertDatabaseHas('requirements', [
            'code' => 'req_passport_page',
            'title' => 'Salinan Halaman Identitas Paspor',
            'max_size_kb' => 3072,
        ]);

        $requirement = Requirement::where('code', 'req_passport_page')->first();
        $this->assertDatabaseHas('academic_period_requirement', [
            'academic_period_id' => $period->id,
            'requirement_id' => $requirement->id,
            'is_mandatory' => 1,
        ]);

        // 2. Toggle mandatory status
        $toggleResponse = $this->actingAs($admin)->post(route('admin.periods.configure.requirements.toggle-mandatory', [$period->id, $requirement->id]));
        $toggleResponse->assertRedirect();
        $this->assertDatabaseHas('academic_period_requirement', [
            'academic_period_id' => $period->id,
            'requirement_id' => $requirement->id,
            'is_mandatory' => 0,
        ]);

        // 3. Update requirement details
        $updateResponse = $this->actingAs($admin)->put(route('admin.periods.configure.requirements.update', [$period->id, $requirement->id]), [
            'title' => 'Paspor Internasional Valid',
            'description' => 'Masa berlaku minimal 24 bulan',
            'allowed_types' => 'pdf',
            'max_size_mb' => 5,
            'is_mandatory' => 1,
        ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('requirements', [
            'id' => $requirement->id,
            'title' => 'Paspor Internasional Valid',
            'max_size_kb' => 5120,
        ]);

        // 4. Detach requirement from period
        $deleteResponse = $this->actingAs($admin)->delete(route('admin.periods.configure.requirements.destroy', [$period->id, $requirement->id]));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('academic_period_requirement', [
            'academic_period_id' => $period->id,
            'requirement_id' => $requirement->id,
        ]);
    }
}
