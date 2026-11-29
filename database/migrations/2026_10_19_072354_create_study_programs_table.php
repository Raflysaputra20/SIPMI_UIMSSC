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
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('faculty');
            $table->enum('degree_level', ['Bachelor', 'Master', 'Doctorate', 'Cyber PJJ'])->default('Bachelor');
            $table->string('degree_title');
            $table->string('duration')->default('4 Years / 8 Semesters');
            $table->string('language')->default('English / Indonesian');
            $table->unsignedInteger('quota')->default(25);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
