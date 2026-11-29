<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for CMS, Mobility, Kaleidoscope, Documents, Settings and augment existing tables.
     */
    public function up(): void
    {
        // 1. Partnerships Table
        if (! Schema::hasTable('partnerships')) {
            Schema::create('partnerships', function (Blueprint $table) {
                $table->id();
                $table->string('partner_name');
                $table->string('country');
                $table->string('logo')->nullable();
                $table->string('mou_status')->default('Active'); // Active, In Review, Extended
                $table->string('program_type')->default('Student Exchange'); // Student Exchange, Joint Research, Visiting Scholar, Seminar
                $table->text('description')->nullable();
                $table->string('website')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 2. Mobility Programs Table
        if (! Schema::hasTable('mobility_programs')) {
            Schema::create('mobility_programs', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('category')->default('Inbound'); // Inbound, Outbound, Fellowship
                $table->string('level')->default('Undergraduate'); // Undergraduate, Master, Doctorate, Faculty
                $table->string('duration')->default('1 Semester');
                $table->unsignedInteger('target_quota')->default(15);
                $table->date('deadline')->nullable();
                $table->text('requirements')->nullable();
                $table->text('benefits')->nullable();
                $table->boolean('is_open')->default(true);
                $table->timestamps();
            });
        }

        // 3. Kaleidoscopes Table (Milestones & Annual Reports)
        if (! Schema::hasTable('kaleidoscopes')) {
            Schema::create('kaleidoscopes', function (Blueprint $table) {
                $table->id();
                $table->string('year', 4)->default('2025');
                $table->string('title');
                $table->string('category')->default('Delegations'); // Delegations, Cultural Events, MoUs, Academic
                $table->string('image')->nullable();
                $table->text('description')->nullable();
                $table->text('highlights')->nullable();
                $table->string('pdf_report_path')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        // 4. Download Documents Table
        if (! Schema::hasTable('download_documents')) {
            Schema::create('download_documents', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->default('Admission Templates');
                $table->text('description')->nullable();
                $table->string('file_path')->nullable();
                $table->string('file_type', 10)->default('PDF');
                $table->string('file_size', 50)->default('1.5 MB');
                $table->unsignedInteger('download_count')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 5. Site Settings Table
        if (! Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->string('group')->default('general');
                $table->string('label')->nullable();
                $table->timestamps();
            });
        }

        // 6. News Posts Table (Dedicated table alongside existing posts)
        if (! Schema::hasTable('news_posts')) {
            Schema::create('news_posts', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->default('Event'); // Event, Announcement
                $table->string('thumbnail')->nullable();
                $table->longText('content')->nullable();
                $table->string('author')->default('International Office');
                $table->dateTime('published_at')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        // 7. Update contact_messages table if columns missing
        Schema::table('contact_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('contact_messages', 'is_replied')) {
                $table->boolean('is_replied')->default(false)->after('is_read');
            }
            if (! Schema::hasColumn('contact_messages', 'admin_note')) {
                $table->text('admin_note')->nullable()->after('is_replied');
            }
        });

        // 8. Update schedules table if columns missing
        Schema::table('schedules', function (Blueprint $table) {
            if (! Schema::hasColumn('schedules', 'title')) {
                $table->string('title')->nullable()->after('stage_name');
            }
            if (! Schema::hasColumn('schedules', 'start_date')) {
                $table->date('start_date')->nullable()->after('title');
            }
            if (! Schema::hasColumn('schedules', 'end_date')) {
                $table->date('end_date')->nullable()->after('start_date');
            }
            if (! Schema::hasColumn('schedules', 'status_text')) {
                $table->string('status_text')->nullable()->default('Open')->after('date_label');
            }
        });

        // 9. Update study_programs table if accreditation missing
        Schema::table('study_programs', function (Blueprint $table) {
            if (! Schema::hasColumn('study_programs', 'accreditation')) {
                $table->string('accreditation')->default('Unggul / A')->after('degree_title');
            }
        });

        // 10. Update scholarships table if provider/requirements missing
        Schema::table('scholarships', function (Blueprint $table) {
            if (! Schema::hasColumn('scholarships', 'provider')) {
                $table->string('provider')->nullable()->default('UIN Siber Syekh Nurjati Cirebon')->after('title');
            }
            if (! Schema::hasColumn('scholarships', 'requirements')) {
                $table->text('requirements')->nullable()->after('coverage');
            }
            if (! Schema::hasColumn('scholarships', 'coverage_details')) {
                $table->text('coverage_details')->nullable()->after('requirements');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_posts');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('download_documents');
        Schema::dropIfExists('kaleidoscopes');
        Schema::dropIfExists('mobility_programs');
        Schema::dropIfExists('partnerships');
    }
};
