<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Upgrade scholarships table if existing
        if (Schema::hasTable('scholarships')) {
            Schema::table('scholarships', function (Blueprint $table) {
                if (! Schema::hasColumn('scholarships', 'name')) {
                    $table->string('name')->nullable()->after('id');
                }
                if (! Schema::hasColumn('scholarships', 'coverage_type')) {
                    $table->string('coverage_type', 50)->default('Full')->after('slug');
                }
                if (! Schema::hasColumn('scholarships', 'coverage_details')) {
                    $table->text('coverage_details')->nullable()->after('coverage_type');
                }
                if (! Schema::hasColumn('scholarships', 'eligibility')) {
                    $table->text('eligibility')->nullable()->after('coverage_details');
                }
                if (! Schema::hasColumn('scholarships', 'quota')) {
                    $table->integer('quota')->default(0)->after('eligibility');
                }
                if (! Schema::hasColumn('scholarships', 'additional_requirements')) {
                    $table->json('additional_requirements')->nullable()->after('quota');
                }
            });
        }

        // 2. Add scholarship_id & scholarship_status to applications table
        if (Schema::hasTable('applications')) {
            Schema::table('applications', function (Blueprint $table) {
                if (! Schema::hasColumn('applications', 'scholarship_id')) {
                    $table->foreignId('scholarship_id')
                        ->nullable()
                        ->after('study_program_id')
                        ->constrained('scholarships')
                        ->nullOnDelete();
                }
                if (! Schema::hasColumn('applications', 'scholarship_status')) {
                    $table->string('scholarship_status', 30)
                        ->default('none')
                        ->after('scholarship_id');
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
                if (Schema::hasColumn('applications', 'scholarship_id')) {
                    $table->dropForeign(['scholarship_id']);
                    $table->dropColumn('scholarship_id');
                }
                if (Schema::hasColumn('applications', 'scholarship_status')) {
                    $table->dropColumn('scholarship_status');
                }
            });
        }
    }
};

