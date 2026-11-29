<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for the complete admin sidebar menus.
     */
    public function up(): void
    {
        // a. Tabel scholarships (Penyesuaian kolom)
        Schema::table('scholarships', function (Blueprint $table) {
            if (! Schema::hasColumn('scholarships', 'coverage_type')) {
                $table->string('coverage_type')->default('Full')->after('slug');
            }
            if (! Schema::hasColumn('scholarships', 'eligibility_requirements')) {
                $table->text('eligibility_requirements')->nullable()->after('description');
            }
            if (! Schema::hasColumn('scholarships', 'benefits')) {
                $table->text('benefits')->nullable()->after('eligibility_requirements');
            }
        });

        // b. Tabel articles (Berita & Artikel)
        if (! Schema::hasTable('articles')) {
            Schema::create('articles', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->default('News'); // News, Event, Announcement, Academic
                $table->string('thumbnail')->nullable();
                $table->longText('content');
                $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
                $table->boolean('is_published')->default(true);
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        // c. Tabel partners (Mobility & Mitra Global)
        if (! Schema::hasTable('partners')) {
            Schema::create('partners', function (Blueprint $table) {
                $table->id();
                $table->string('institution_name');
                $table->string('country');
                $table->string('partnership_type')->default('MoU'); // MoU, MoA, Student Exchange, Joint Research
                $table->string('logo')->nullable();
                $table->string('website_url')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // d. Tabel kaleidoscopes (Penyesuaian kolom cover & gallery)
        Schema::table('kaleidoscopes', function (Blueprint $table) {
            if (! Schema::hasColumn('kaleidoscopes', 'cover_image')) {
                $table->string('cover_image')->nullable()->after('title');
            }
            if (! Schema::hasColumn('kaleidoscopes', 'gallery_images')) {
                $table->json('gallery_images')->nullable()->after('cover_image');
            }
        });

        // e. Tabel contact_messages (Penyesuaian kolom sender)
        Schema::table('contact_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('contact_messages', 'sender_name')) {
                $table->string('sender_name')->nullable()->after('id');
            }
            if (! Schema::hasColumn('contact_messages', 'sender_email')) {
                $table->string('sender_email')->nullable()->after('sender_name');
            }
            if (! Schema::hasColumn('contact_messages', 'sender_country')) {
                $table->string('sender_country')->nullable()->after('sender_email');
            }
            if (! Schema::hasColumn('contact_messages', 'replied_at')) {
                $table->timestamp('replied_at')->nullable()->after('is_read');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
        Schema::dropIfExists('articles');

        Schema::table('scholarships', function (Blueprint $table) {
            if (Schema::hasColumn('scholarships', 'coverage_type')) {
                $table->dropColumn(['coverage_type', 'eligibility_requirements', 'benefits']);
            }
        });

        Schema::table('kaleidoscopes', function (Blueprint $table) {
            if (Schema::hasColumn('kaleidoscopes', 'cover_image')) {
                $table->dropColumn(['cover_image', 'gallery_images']);
            }
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            if (Schema::hasColumn('contact_messages', 'sender_name')) {
                $table->dropColumn(['sender_name', 'sender_email', 'sender_country', 'replied_at']);
            }
        });
    }
};

