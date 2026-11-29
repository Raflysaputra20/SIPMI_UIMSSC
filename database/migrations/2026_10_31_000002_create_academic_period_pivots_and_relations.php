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
        // Add academic_period_id to schedules
        Schema::table('schedules', function (Blueprint $table) {
            $table->foreignId('academic_period_id')
                ->nullable()
                ->after('id')
                ->constrained('academic_periods')
                ->cascadeOnDelete();
        });

        // Add academic_period_id to applications
        Schema::table('applications', function (Blueprint $table) {
            $table->foreignId('academic_period_id')
                ->nullable()
                ->after('study_program_id')
                ->constrained('academic_periods')
                ->nullOnDelete();
        });

        // Pivot table for Academic Period and Study Program
        Schema::create('academic_period_study_program', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('study_program_id')->constrained('study_programs')->cascadeOnDelete();
            $table->unsignedInteger('quota')->default(0);
            $table->boolean('is_open')->default(true);
            $table->timestamps();

            $table->unique(['academic_period_id', 'study_program_id'], 'period_program_unique');
        });

        // Pivot table for Academic Period and Requirements
        Schema::create('academic_period_requirement', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('requirement_id')->constrained('requirements')->cascadeOnDelete();
            $table->boolean('is_mandatory')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['academic_period_id', 'requirement_id'], 'period_requirement_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_period_requirement');
        Schema::dropIfExists('academic_period_study_program');

        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['academic_period_id']);
            $table->dropColumn('academic_period_id');
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['academic_period_id']);
            $table->dropColumn('academic_period_id');
        });
    }
};
