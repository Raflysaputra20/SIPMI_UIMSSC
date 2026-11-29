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
        Schema::table('applications', function (Blueprint $table) {
            // 1. Add unique constraint for (academic_period_id, passport_number) to prevent duplicate submissions per intake
            $table->unique(['academic_period_id', 'passport_number'], 'unique_passport_per_period');
        });

        // 2. Add protective foreign key constraint: restrict on delete so academic periods with applicants cannot be purged
        if (DB::getDriverName() === 'mysql') {
            Schema::table('applications', function (Blueprint $table) {
                // Drop existing nullOnDelete foreign key if present and replace with restrictOnDelete
                $table->dropForeign(['academic_period_id']);
                $table->foreign('academic_period_id')
                    ->references('id')
                    ->on('academic_periods')
                    ->restrictOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropUnique('unique_passport_per_period');

            if (DB::getDriverName() === 'mysql') {
                $table->dropForeign(['academic_period_id']);
                $table->foreign('academic_period_id')
                    ->references('id')
                    ->on('academic_periods')
                    ->nullOnDelete();
            }
        });
    }
};
