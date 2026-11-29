<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeriodCentricWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_access_periods_index_with_applicant_counts(): void
    {
        $admin = $this->createAdmin();

        $period = AcademicPeriod::create([
            'name' => 'Intake Gasal 2026/2027',
            'academic_year' => '2026/2027',
            'semester' => 'Gasal',
            'start_date' => '2026-06-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $student = User::factory()->create(['role' => 'mahasiswa']);
        $prodi = StudyProgram::create([
            'code' => 'TI-01',
            'name' => 'Teknik Informatika',
            'faculty' => 'Fakultas Sains',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'quota' => 30,
            'is_active' => true,
        ]);

        Application::create([
            'user_id' => $student->id,
            'study_program_id' => $prodi->id,
            'academic_period_id' => $period->id,
            'application_number' => 'PMI-2026-0001',
            'full_name' => 'Michael Scott',
            'passport_number' => 'US987654321',
            'country_of_origin' => 'United States',
            'degree_level' => 'Bachelor',
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.periods.index'));

        $response->assertStatus(200);
        $response->assertSee('Intake Gasal 2026/2027');
        $response->assertSee('1 Baru');
        $response->assertSee('Lihat Pendaftar (1)');
    }

    public function test_admin_can_view_applications_scoped_to_period(): void
    {
        $admin = $this->createAdmin();

        $period1 = AcademicPeriod::create([
            'name' => 'Periode 2026 Gasal',
            'academic_year' => '2026/2027',
            'semester' => 'Gasal',
            'start_date' => '2026-06-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $period2 = AcademicPeriod::create([
            'name' => 'Periode 2025 Genap (Arsip)',
            'academic_year' => '2025/2026',
            'semester' => 'Genap',
            'start_date' => '2025-01-01',
            'end_date' => '2025-03-31',
            'is_active' => false,
        ]);

        $prodi = StudyProgram::create([
            'code' => 'SI-01',
            'name' => 'Sistem Informasi',
            'faculty' => 'Fakultas Sains',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'quota' => 25,
            'is_active' => true,
        ]);

        $app1 = Application::create([
            'user_id' => User::factory()->create(['role' => 'mahasiswa'])->id,
            'study_program_id' => $prodi->id,
            'academic_period_id' => $period1->id,
            'application_number' => 'PMI-2026-P1',
            'full_name' => 'Alice Wonder',
            'passport_number' => 'UK111',
            'country_of_origin' => 'United Kingdom',
            'degree_level' => 'Bachelor',
            'status' => 'submitted',
        ]);

        $app2 = Application::create([
            'user_id' => User::factory()->create(['role' => 'mahasiswa'])->id,
            'study_program_id' => $prodi->id,
            'academic_period_id' => $period2->id,
            'application_number' => 'PMI-2025-P2',
            'full_name' => 'Bob Builder',
            'passport_number' => 'AU222',
            'country_of_origin' => 'Australia',
            'degree_level' => 'Bachelor',
            'status' => 'accepted',
        ]);

        // Access period 1 applications
        $response1 = $this->actingAs($admin)->get(route('admin.periods.applications', $period1->id));
        $response1->assertStatus(200);
        $response1->assertSee('Alice Wonder');
        $response1->assertDontSee('Bob Builder');

        // Access period 2 applications
        $response2 = $this->actingAs($admin)->get(route('admin.periods.applications', $period2->id));
        $response2->assertStatus(200);
        $response2->assertSee('Bob Builder');
        $response2->assertDontSee('Alice Wonder');

        // Access global /admin/applications -> should default to active period (period 1)
        $responseGlobal = $this->actingAs($admin)->get(route('admin.applications.index'));
        $responseGlobal->assertStatus(200);
        $responseGlobal->assertSee('Alice Wonder');
    }

    public function test_admin_can_export_period_applications_csv(): void
    {
        $admin = $this->createAdmin();

        $period = AcademicPeriod::create([
            'name' => 'Intake Export 2026',
            'academic_year' => '2026/2027',
            'semester' => 'Gasal',
            'start_date' => '2026-06-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.periods.applications.export', $period->id));
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
    }

    public function test_admin_country_filter_only_lists_valid_countries_from_period(): void
    {
        $admin = $this->createAdmin();

        $period1 = AcademicPeriod::create([
            'name' => 'Intake 2026 Test',
            'academic_year' => '2026/2027',
            'semester' => 'Gasal',
            'start_date' => '2026-06-01',
            'end_date' => '2026-08-31',
            'is_active' => true,
        ]);

        $period2 = AcademicPeriod::create([
            'name' => 'Intake 2025 Test',
            'academic_year' => '2025/2026',
            'semester' => 'Genap',
            'start_date' => '2025-01-01',
            'end_date' => '2025-03-31',
            'is_active' => false,
        ]);

        $prodi = StudyProgram::create([
            'code' => 'TI-COUNTRY',
            'name' => 'Teknik Informatika',
            'faculty' => 'Fakultas Sains',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'quota' => 30,
            'is_active' => true,
        ]);

        // Valid applicant in period 1
        Application::create([
            'user_id' => User::factory()->create(['role' => 'mahasiswa'])->id,
            'study_program_id' => $prodi->id,
            'academic_period_id' => $period1->id,
            'application_number' => 'APP-EG-1',
            'full_name' => 'Ahmed Hassan',
            'passport_number' => 'EG123456',
            'country_of_origin' => 'Egypt',
            'degree_level' => 'Bachelor',
            'status' => 'submitted',
        ]);

        // Invalid numeric country applicant in period 1
        Application::create([
            'user_id' => User::factory()->create(['role' => 'mahasiswa'])->id,
            'study_program_id' => $prodi->id,
            'academic_period_id' => $period1->id,
            'application_number' => 'APP-NUM-1',
            'full_name' => 'Spam Bot',
            'passport_number' => 'SPAM123',
            'country_of_origin' => '421412',
            'degree_level' => 'Bachelor',
            'status' => 'submitted',
        ]);

        // Valid applicant in period 2
        Application::create([
            'user_id' => User::factory()->create(['role' => 'mahasiswa'])->id,
            'study_program_id' => $prodi->id,
            'academic_period_id' => $period2->id,
            'application_number' => 'APP-JP-1',
            'full_name' => 'Kenji Sato',
            'passport_number' => 'JP123456',
            'country_of_origin' => 'Japan',
            'degree_level' => 'Bachelor',
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.periods.applications', $period1->id));
        $response->assertStatus(200);

        // Filter dropdown must contain Egypt
        $response->assertSee('<option value="Egypt"', false);

        // Filter dropdown must NOT contain numeric '421412' or Period 2's 'Japan'
        $response->assertDontSee('<option value="421412"', false);
        $response->assertDontSee('<option value="Japan"', false);
    }

    public function test_student_registration_rejects_numeric_country(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($student)->post(route('mahasiswa.profile.update'), [
            'full_name' => 'Jane Doe',
            'nationality' => 'Foreign',
            'country_of_origin' => '421412',
            'passport_number' => 'PASS9999',
            'date_of_birth' => '2002-05-15',
            'place_of_birth' => 'Cairo',
            'gender' => 'female',
            'phone_number' => '+20123456789',
            'home_address' => 'Street 10, Maadi',
        ]);

        $response->assertSessionHasErrors('country_of_origin');
    }

    public function test_student_registration_accepts_valid_iso_country(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $prodi = StudyProgram::create([
            'code' => 'TI-ISO',
            'name' => 'Teknik Informatika',
            'faculty' => 'Fakultas Sains',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom.',
            'quota' => 30,
            'is_active' => true,
        ]);

        $response = $this->actingAs($student)->post(route('mahasiswa.profile.update'), [
            'full_name' => 'Jane Doe',
            'nationality' => 'Egyptian',
            'country_of_origin' => 'Egypt',
            'passport_number' => 'PASS9999',
            'date_of_birth' => '2002-05-15',
            'place_of_birth' => 'Cairo',
            'gender' => 'female',
            'phone_number' => '+20123456789',
            'address' => 'Street 10, Maadi',
            'degree_level' => 'Bachelor',
            'study_program_id' => $prodi->id,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('applications', [
            'user_id' => $student->id,
            'country_of_origin' => 'Egypt',
        ]);
    }
}

