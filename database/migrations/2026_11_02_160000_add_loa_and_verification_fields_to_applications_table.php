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
        Schema::table('applications', function (Blueprint $table) {
            $table->string('loa_number')->nullable()->after('loa_file_path');
            $table->string('loa_hash', 64)->nullable()->unique()->after('loa_number');
            $table->dateTime('loa_issued_at')->nullable()->after('loa_hash');
            $table->string('scholarship_scheme')->default('UINSSC International Excellence Scholarship')->after('loa_issued_at');
            $table->timestamp('verified_at')->nullable()->after('submitted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['loa_number', 'loa_hash', 'loa_issued_at', 'scholarship_scheme', 'verified_at']);
        });
    }
};
