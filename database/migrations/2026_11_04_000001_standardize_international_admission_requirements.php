<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to standardize international student admission requirements
     * and ensure schema integrity across all environments.
     */
    public function up(): void
    {
        // 1. Pastikan kolom-kolom pada application_documents tersedia
        if (Schema::hasTable('application_documents')) {
            Schema::table('application_documents', function (Blueprint $table) {
                if (! Schema::hasColumn('application_documents', 'status')) {
                    $table->string('status')->default('pending')->after('document_type');
                }
                if (! Schema::hasColumn('application_documents', 'admin_feedback')) {
                    $table->text('admin_feedback')->nullable()->after('verification_status');
                }
                if (! Schema::hasColumn('application_documents', 'verified_at')) {
                    $table->timestamp('verified_at')->nullable()->after('is_verified');
                }
            });
        }

        // 2. Pastikan kolom-kolom pada applications tersedia dan status mendukung string
        if (Schema::hasTable('applications')) {
            try {
                if (DB::getDriverName() === 'mysql') {
                    DB::statement("ALTER TABLE `applications` MODIFY `status` VARCHAR(50) NOT NULL DEFAULT 'draft'");
                }
            } catch (\Throwable $e) {
                // Ignore if not supported
            }

            Schema::table('applications', function (Blueprint $table) {
                if (! Schema::hasColumn('applications', 'loa_token')) {
                    $table->string('loa_token', 64)->nullable()->unique()->after('status');
                }
                if (! Schema::hasColumn('applications', 'rejection_reason')) {
                    $table->text('rejection_reason')->nullable()->after('status');
                }
            });
        }

        // 3. Standarisasi data pada tabel requirements agar sesuai standar umum mahasiswa asing di Indonesia
        if (Schema::hasTable('requirements')) {
            // Update High School / Academic Certificate
            DB::table('requirements')->where('code', 'high_school_certificate')->update([
                'title' => 'Academic Certificate & Transcript of Previous Degree',
                'description' => 'Legalized educational certificate/diploma of previous study (High School Diploma for Undergraduate / Bachelor for Master) with sworn translation if not in English or Indonesian.',
                'allowed_types' => json_encode(['pdf', 'jpg', 'png']),
                'updated_at' => now(),
            ]);

            // Update Passport
            DB::table('requirements')->where('code', 'passport')->update([
                'title' => 'Valid Passport (Data & Identity Page)',
                'description' => 'Clear scan of passport cover and bio-data identity page with at least 18 months remaining validity.',
                'allowed_types' => json_encode(['pdf', 'jpg', 'png']),
                'updated_at' => now(),
            ]);

            // Update Photo
            DB::table('requirements')->where('code', 'photo')->update([
                'title' => 'Official Formal Photograph (4×6 cm)',
                'description' => 'Official color formal passport photograph (4x6 cm) against a plain background in formal attire.',
                'allowed_types' => json_encode(['jpg', 'png']),
                'updated_at' => now(),
            ]);

            // Ganti Statement Not Married menjadi Financial Guarantee Statement (Standar Kemendikbud & Kemenag)
            DB::table('requirements')->where('code', 'statement_not_married')->update([
                'title' => 'Financial Guarantee Statement (Proof of Funds / Sponsor)',
                'description' => 'Official financial statement letter, bank account statement, or sponsorship guarantee confirming sufficient funds for study and living expenses in Indonesia.',
                'allowed_types' => json_encode(['pdf', 'jpg', 'png']),
                'updated_at' => now(),
            ]);

            // Ganti Statement Finish on Time menjadi Declaration of Law Abidance & Campus Regulations
            DB::table('requirements')->where('code', 'statement_finish_on_time')->update([
                'title' => 'Declaration Statement (Law Abidance & Campus Regulations)',
                'description' => 'Signed declaration statement committing to abide by Indonesian laws, immigration rules, not take unauthorized employment, and adhere to UINSSC academic regulations and code of ethics.',
                'allowed_types' => json_encode(['pdf', 'jpg', 'png']),
                'updated_at' => now(),
            ]);

            // Update Medical / Health Certificate
            DB::table('requirements')->where('code', 'health_certificate')->update([
                'title' => 'Medical & Health Certificate (Fit to Study)',
                'description' => 'Official health certificate issued by a registered medical doctor/hospital certifying physical and mental fitness to study and free from communicable diseases.',
                'allowed_types' => json_encode(['pdf', 'jpg', 'png']),
                'updated_at' => now(),
            ]);

            // Update Language Certificate
            DB::table('requirements')->where('code', 'language_certificate')->update([
                'title' => 'Language Proficiency Certificate (English / Arabic / Indonesian)',
                'description' => 'Official language proficiency certificate (TOEFL, IELTS, TOAFL, BIPA, or institutional English/Arabic proficiency letter).',
                'allowed_types' => json_encode(['pdf', 'jpg', 'png']),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op rollback
    }
};

