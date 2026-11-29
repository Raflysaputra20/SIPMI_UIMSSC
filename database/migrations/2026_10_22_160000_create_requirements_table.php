<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('requirements', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('allowed_types')->nullable();
            $table->unsignedInteger('max_size_kb')->default(2048);
            $table->boolean('is_mandatory')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('order_number')->default(1);
            $table->softDeletes();
            $table->timestamps();
        });

        // Seed initial 10 official requirements if table is empty
        $defaults = [
            [
                'code' => 'high_school_certificate',
                'title' => 'Certificate & Academic Transcript of Senior High School',
                'description' => 'Legalized certificate and academic transcript from senior high school or equivalent institution.',
                'allowed_types' => json_encode(['pdf', 'jpg', 'png']),
                'max_size_kb' => 2048,
                'is_mandatory' => true,
                'is_active' => true,
                'order_number' => 1,
            ],
            [
                'code' => 'passport',
                'title' => 'Valid Passport',
                'description' => 'Scan of passport cover and data identity page with at least 18 months remaining validity.',
                'allowed_types' => json_encode(['pdf', 'jpg', 'png']),
                'max_size_kb' => 2048,
                'is_mandatory' => true,
                'is_active' => true,
                'order_number' => 2,
            ],
            [
                'code' => 'photo',
                'title' => 'Colorful Photo 4×6',
                'description' => 'Official color passport-size photograph (4x6 cm) with formal attire against plain background.',
                'allowed_types' => json_encode(['jpg', 'png']),
                'max_size_kb' => 2048,
                'is_mandatory' => true,
                'is_active' => true,
                'order_number' => 3,
            ],
            [
                'code' => 'motivation_letter',
                'title' => 'Motivation Letter',
                'description' => 'Personal statement outlining academic background, career goals, and reason for choosing UINSSC.',
                'allowed_types' => json_encode(['pdf', 'docx']),
                'max_size_kb' => 2048,
                'is_mandatory' => true,
                'is_active' => true,
                'order_number' => 4,
            ],
            [
                'code' => 'cv',
                'title' => 'Curriculum Vitae (CV)',
                'description' => 'Comprehensive curriculum vitae detailing educational history, achievements, and activities.',
                'allowed_types' => json_encode(['pdf', 'docx']),
                'max_size_kb' => 2048,
                'is_mandatory' => true,
                'is_active' => true,
                'order_number' => 5,
            ],
            [
                'code' => 'recommendation_letter',
                'title' => 'Recommendation Letter (Indonesian representative / school)',
                'description' => 'Formal letter of recommendation from Indonesian embassy, school principal, or academic supervisor.',
                'allowed_types' => json_encode(['pdf']),
                'max_size_kb' => 2048,
                'is_mandatory' => true,
                'is_active' => true,
                'order_number' => 6,
            ],
            [
                'code' => 'statement_not_married',
                'title' => 'Statement Letter (not getting married during study)',
                'description' => 'Official declaration statement letter not to get married during the scholarship/study duration.',
                'allowed_types' => json_encode(['pdf']),
                'max_size_kb' => 2048,
                'is_mandatory' => true,
                'is_active' => true,
                'order_number' => 7,
            ],
            [
                'code' => 'statement_finish_on_time',
                'title' => 'Statement Letter with stamp (finish study on time)',
                'description' => 'Signed and stamped declaration committing to complete cyber academic studies on time.',
                'allowed_types' => json_encode(['pdf']),
                'max_size_kb' => 2048,
                'is_mandatory' => true,
                'is_active' => true,
                'order_number' => 8,
            ],
            [
                'code' => 'health_certificate',
                'title' => 'Health Certificate',
                'description' => 'Official medical health certificate from authorized hospital or registered medical practitioner.',
                'allowed_types' => json_encode(['pdf', 'jpg', 'png']),
                'max_size_kb' => 2048,
                'is_mandatory' => true,
                'is_active' => true,
                'order_number' => 9,
            ],
            [
                'code' => 'language_certificate',
                'title' => 'Certificate of English / Arabic Competence',
                'description' => 'TOEFL / IELTS / TOAFL or equivalent institutional proficiency certificate.',
                'allowed_types' => json_encode(['pdf']),
                'max_size_kb' => 2048,
                'is_mandatory' => false,
                'is_active' => true,
                'order_number' => 10,
            ],
        ];

        $now = now();
        foreach ($defaults as &$record) {
            $record['created_at'] = $now;
            $record['updated_at'] = $now;
        }

        DB::table('requirements')->insert($defaults);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requirements');
    }
};
