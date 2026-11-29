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
        // 1. Tambah required_documents & selection_stages pada tabel scholarships jika belum ada
        if (Schema::hasTable('scholarships')) {
            Schema::table('scholarships', function (Blueprint $table) {
                if (! Schema::hasColumn('scholarships', 'required_documents')) {
                    $table->json('required_documents')->nullable()->after('quota');
                }
                if (! Schema::hasColumn('scholarships', 'selection_stages')) {
                    $table->string('selection_stages', 100)->nullable()->after('required_documents');
                }
            });
        }

        // 2. Tabel scholarship_applications
        if (! Schema::hasTable('scholarship_applications')) {
            Schema::create('scholarship_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
                $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
                $table->string('status', 50)->default('submitted'); // draft, submitted, under_review, interview, awarded, rejected
                $table->decimal('score', 5, 2)->nullable();
                $table->text('interviewer_notes')->nullable();
                $table->text('admin_feedback')->nullable();
                $table->timestamps();

                $table->unique(['scholarship_id', 'application_id'], 'unique_student_scholarship');
            });
        }

        // 3. Tabel scholarship_documents
        if (! Schema::hasTable('scholarship_documents')) {
            Schema::create('scholarship_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('scholarship_application_id')->constrained('scholarship_applications')->cascadeOnDelete();
                $table->string('document_name');
                $table->string('file_path');
                $table->string('status', 30)->default('pending'); // pending, verified, rejected
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_documents');
        Schema::dropIfExists('scholarship_applications');

        if (Schema::hasTable('scholarships')) {
            Schema::table('scholarships', function (Blueprint $table) {
                if (Schema::hasColumn('scholarships', 'required_documents')) {
                    $table->dropColumn('required_documents');
                }
                if (Schema::hasColumn('scholarships', 'selection_stages')) {
                    $table->dropColumn('selection_stages');
                }
            });
        }
    }
};

