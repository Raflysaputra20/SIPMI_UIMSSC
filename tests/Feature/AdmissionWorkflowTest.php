<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdmissionWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_view_profile_and_update_biodata(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();
        $program = StudyProgram::create([
            'code' => 'SI-INT',
            'name' => 'Cyber Information Systems',
            'faculty' => 'Faculty of Cyber Science',
            'degree_level' => 'Bachelor',
            'degree_title' => 'S.Kom',
            'duration' => '4 Years',
            'language' => 'English',
            'quota' => 20,
            'is_active' => true,
        ]);

        $response = $this->actingAs($mahasiswa)->get(route('mahasiswa.profile'));
        $response->assertStatus(200);

        $response = $this->actingAs($mahasiswa)->post(route('mahasiswa.profile.update'), [
            'full_name' => 'Fatima Al-Zahra',
            'passport_number' => 'M12345678',
            'country_of_origin' => 'Yemen',
            'phone_number' => '+967712345678',
            'gender' => 'female',
            'date_of_birth' => '2004-05-12',
            'address' => 'Sana\'a, Yemen',
            'study_program_id' => $program->id,
            'degree_level' => 'Bachelor',
        ]);

        $response->assertRedirect(route('mahasiswa.documents'));
        $this->assertDatabaseHas('applications', [
            'user_id' => $mahasiswa->id,
            'full_name' => 'Fatima Al-Zahra',
            'passport_number' => 'M12345678',
            'country_of_origin' => 'Yemen',
        ]);
    }

    public function test_admin_can_view_applications_and_export_csv(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();

        $app = Application::create([
            'user_id' => $student->id,
            'application_number' => 'PMI-2026-TEST',
            'full_name' => 'John Doe',
            'passport_number' => 'US98765432',
            'country_of_origin' => 'United States',
            'phone_number' => '+12025550143',
            'gender' => 'male',
            'date_of_birth' => '2003-08-15',
            'address' => 'Washington D.C.',
            'degree_level' => 'Bachelor',
            'status' => 'submitted',
        ]);

        // Admin index
        $response = $this->actingAs($admin)->get(route('admin.applications.index'));
        $response->assertStatus(200);
        $response->assertSee('John Doe');
        $response->assertSee('PMI-2026-TEST');

        // Admin show
        $response = $this->actingAs($admin)->get(route('admin.applications.show', $app->id));
        $response->assertStatus(200);
        $response->assertSee('John Doe');
        $response->assertSee('Verifikasi 10 Dokumen');

        // Admin export CSV
        $response = $this->actingAs($admin)->get(route('admin.applications.export'));
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
    }

    public function test_admin_can_manage_schedules(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.schedules.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($admin)->post(route('admin.schedules.store'), [
            'stage_name' => 'Initial Document Screening',
            'date_label' => '10 - 20 Agustus 2026',
            'order_index' => 1,
            'is_highlighted' => '1',
            'is_active' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('schedules', [
            'stage_name' => 'Initial Document Screening',
            'date_label' => '10 - 20 Agustus 2026',
        ]);
    }
}
