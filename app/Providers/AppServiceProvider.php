<?php

namespace App\Providers;

use App\Models\AcademicPeriod;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->ensureDatabaseSchema();

        // Share active academic period to public and student views
        View::composer(['home', 'pages.*', 'mahasiswa.*', 'layouts.*'], function ($view) {
            static $cachedPeriod = null;
            static $resolved = false;

            if (! $resolved) {
                try {
                    if (Schema::hasTable('academic_periods')) {
                        $cachedPeriod = AcademicPeriod::active()
                            ->with(['schedules', 'openStudyPrograms', 'activeRequirements'])
                            ->first();
                    }
                } catch (\Throwable $e) {
                    $cachedPeriod = null;
                }
                $resolved = true;
            }

            $view->with('currentActivePeriod', $cachedPeriod);
        });
    }

    /**
     * Otomasi Self-Healing Skema Database:
     * Memastikan seluruh kolom penunjang alur seleksi & wawancara otomatis ditambahkan ke MySQL
     * jika migrasi belum sempat dieksekusi secara manual, mencegah error 1054 Unknown column.
     */
    protected function ensureDatabaseSchema(): void
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }
        $ensured = true;

        try {
            if (Schema::hasTable('applications')) {
                $needsColumns = [
                    'interview_date' => fn ($t) => $t->dateTime('interview_date')->nullable(),
                    'interview_platform' => fn ($t) => $t->string('interview_platform', 50)->nullable(),
                    'interview_link' => fn ($t) => $t->string('interview_link', 500)->nullable(),
                    'interview_interviewer' => fn ($t) => $t->string('interview_interviewer', 255)->nullable(),
                    'interview_language_score' => fn ($t) => $t->unsignedTinyInteger('interview_language_score')->nullable(),
                    'interview_academic_score' => fn ($t) => $t->unsignedTinyInteger('interview_academic_score')->nullable(),
                    'interview_recommendation' => fn ($t) => $t->string('interview_recommendation', 50)->nullable(),
                    'interview_notes' => fn ($t) => $t->text('interview_notes')->nullable(),
                    'loa_token' => fn ($t) => $t->string('loa_token', 64)->nullable(),
                    'rejection_reason' => fn ($t) => $t->text('rejection_reason')->nullable(),
                    'scholarship_id' => fn ($t) => $t->unsignedBigInteger('scholarship_id')->nullable(),
                    'scholarship_status' => fn ($t) => $t->string('scholarship_status', 30)->default('none'),
                ];

                $missing = [];
                foreach ($needsColumns as $col => $definition) {
                    if (! Schema::hasColumn('applications', $col)) {
                        $missing[$col] = $definition;
                    }
                }

                if (! empty($missing)) {
                    Schema::table('applications', function ($table) use ($missing) {
                        foreach ($missing as $definition) {
                            $definition($table);
                        }
                    });
                }

                if (\Illuminate\Support\Facades\DB::getDriverName() === 'mysql') {
                    try {
                        \Illuminate\Support\Facades\DB::statement("ALTER TABLE `applications` MODIFY `status` VARCHAR(50) NOT NULL DEFAULT 'draft'");
                    } catch (\Throwable $e) {}
                }
            }

            if (Schema::hasTable('application_documents')) {
                $docCols = [
                    'status' => fn ($t) => $t->string('status', 50)->default('pending'),
                    'admin_feedback' => fn ($t) => $t->text('admin_feedback')->nullable(),
                    'verified_at' => fn ($t) => $t->timestamp('verified_at')->nullable(),
                ];
                $missingDocs = [];
                foreach ($docCols as $col => $def) {
                    if (! Schema::hasColumn('application_documents', $col)) {
                        $missingDocs[$col] = $def;
                    }
                }
                if (! empty($missingDocs)) {
                    Schema::table('application_documents', function ($table) use ($missingDocs) {
                        foreach ($missingDocs as $def) {
                            $def($table);
                        }
                    });
                }
            }

            if (Schema::hasTable('scholarships')) {
                $schCols = [
                    'name' => fn ($t) => $t->string('name')->nullable(),
                    'title' => fn ($t) => $t->string('title')->nullable(),
                    'slug' => fn ($t) => $t->string('slug')->nullable(),
                    'coverage_type' => fn ($t) => $t->string('coverage_type', 50)->default('Full'),
                    'coverage_details' => fn ($t) => $t->text('coverage_details')->nullable(),
                    'eligibility' => fn ($t) => $t->text('eligibility')->nullable(),
                    'quota' => fn ($t) => $t->integer('quota')->default(0),
                    'additional_requirements' => fn ($t) => $t->json('additional_requirements')->nullable(),
                    'is_active' => fn ($t) => $t->boolean('is_active')->default(true),
                ];
                $missingSch = [];
                foreach ($schCols as $col => $def) {
                    if (! Schema::hasColumn('scholarships', $col)) {
                        $missingSch[$col] = $def;
                    }
                }
                if (! empty($missingSch)) {
                    Schema::table('scholarships', function ($table) use ($missingSch) {
                        foreach ($missingSch as $def) {
                            $def($table);
                        }
                    });
                }
            }
        } catch (\Throwable $e) {
            // Ignore gracefully
        }
    }
}
