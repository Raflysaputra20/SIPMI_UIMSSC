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
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('title')->nullable();
            $table->string('slug')->unique();
            $table->enum('coverage_type', ['Full', 'Partial'])->default('Full');
            $table->text('coverage_details')->nullable();
            $table->text('eligibility')->nullable();
            $table->integer('quota')->default(0);
            $table->json('additional_requirements')->nullable();
            $table->text('coverage')->nullable();
            $table->string('target_audience')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarships');
    }
};
