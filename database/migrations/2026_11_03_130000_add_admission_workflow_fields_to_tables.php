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
        // 1. Penyesuaian skema application_documents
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

        // 2. Penyesuaian skema applications
        Schema::table('applications', function (Blueprint $table) {
            if (! Schema::hasColumn('applications', 'loa_token')) {
                $table->string('loa_token', 64)->nullable()->unique()->after('status');
            }
            if (! Schema::hasColumn('applications', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
        });

        // Pastikan data eksisting tersinkronisasi
        DB::table('application_documents')->whereNull('status')->orWhere('status', '')->update([
            'status' => DB::raw("CASE WHEN verification_status = 'approved' THEN 'verified' WHEN verification_status = 'rejected' THEN 'rejected' ELSE 'pending' END")
        ]);

        if (Schema::hasColumn('applications', 'loa_hash') && Schema::hasColumn('applications', 'loa_token')) {
            DB::statement("UPDATE applications SET loa_token = loa_hash WHERE loa_token IS NULL AND loa_hash IS NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_documents', function (Blueprint $table) {
            if (Schema::hasColumn('application_documents', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('application_documents', 'admin_feedback')) {
                $table->dropColumn('admin_feedback');
            }
            if (Schema::hasColumn('application_documents', 'verified_at')) {
                $table->dropColumn('verified_at');
            }
        });

        Schema::table('applications', function (Blueprint $table) {
            if (Schema::hasColumn('applications', 'loa_token')) {
                $table->dropColumn('loa_token');
            }
            if (Schema::hasColumn('applications', 'rejection_reason')) {
                $table->dropColumn('rejection_reason');
            }
        });
    }
};

