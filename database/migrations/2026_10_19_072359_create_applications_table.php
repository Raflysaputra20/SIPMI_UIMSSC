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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('study_program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('application_number')->unique();
            $table->string('full_name');
            $table->string('passport_number')->nullable();
            $table->string('country_of_origin')->nullable();
            $table->string('phone_number')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->enum('degree_level', ['Bachelor', 'Master', 'Doctorate', 'Cyber PJJ'])->default('Bachelor');
            $table->enum('status', ['draft', 'submitted', 'under_review', 'interview_scheduled', 'accepted', 'rejected'])->default('draft');
            $table->enum('payment_status', ['unpaid', 'paid', 'waived_scholarship'])->default('waived_scholarship');
            $table->string('loa_file_path')->nullable();
            $table->text('admin_notes')->nullable();
            $table->dateTime('interview_date')->nullable();
            $table->string('interview_link')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
