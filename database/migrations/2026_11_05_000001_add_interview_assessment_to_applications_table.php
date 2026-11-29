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
        if (Schema::hasTable('applications')) {
            // Ensure status column accommodates custom status strings
            try {
                if (DB::getDriverName() === 'mysql') {
                    DB::statement("ALTER TABLE `applications` MODIFY `status` VARCHAR(50) NOT NULL DEFAULT 'draft'");
                }
            } catch (\Throwable $e) {
                // Ignore if not supported or already modified
            }

            Schema::table('applications', function (Blueprint $table) {
                if (! Schema::hasColumn('applications', 'interview_date')) {
                    $table->dateTime('interview_date')->nullable()->after('status');
                }
                if (! Schema::hasColumn('applications', 'interview_platform')) {
                    $table->string('interview_platform', 50)->nullable()->after('interview_date');
                }
                if (! Schema::hasColumn('applications', 'interview_link')) {
                    $table->string('interview_link', 500)->nullable()->after('interview_platform');
                }
                if (! Schema::hasColumn('applications', 'interview_interviewer')) {
                    $table->string('interview_interviewer', 255)->nullable()->after('interview_link');
                }
                if (! Schema::hasColumn('applications', 'interview_language_score')) {
                    $table->unsignedTinyInteger('interview_language_score')->nullable()->after('interview_interviewer');
                }
                if (! Schema::hasColumn('applications', 'interview_academic_score')) {
                    $table->unsignedTinyInteger('interview_academic_score')->nullable()->after('interview_language_score');
                }
                if (! Schema::hasColumn('applications', 'interview_recommendation')) {
                    $table->string('interview_recommendation', 50)->nullable()->after('interview_academic_score');
                }
                if (! Schema::hasColumn('applications', 'interview_notes')) {
                    $table->text('interview_notes')->nullable()->after('interview_recommendation');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('applications')) {
            Schema::table('applications', function (Blueprint $table) {
                $cols = [
                    'interview_notes',
                    'interview_recommendation',
                    'interview_academic_score',
                    'interview_language_score',
                    'interview_interviewer',
                    'interview_platform',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('applications', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};

