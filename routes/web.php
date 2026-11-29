<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AcademicPeriodController as AdminAcademicPeriodController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\DocumentCenterController as AdminDocumentCenterController;
use App\Http\Controllers\Admin\KaleidoscopeController as AdminKaleidoscopeController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\MobilityController as AdminMobilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\RequirementController as AdminRequirementController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\ScholarshipController as AdminScholarshipController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaleidoscopeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Mahasiswa\ApplicationController as StudentApplicationController;
use App\Http\Controllers\MobilityController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public / Guest Routes (Tanpa Login: IOP UINSSC Theme)
|--------------------------------------------------------------------------
*/
Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/admission', 'admission')->name('admission');
    Route::get('/program-studi', 'prodi')->name('public.prodi');
    Route::get('/beasiswa', [\App\Http\Controllers\PublicScholarshipController::class, 'index'])->name('public.beasiswa');
    Route::get('/scholarship', [\App\Http\Controllers\PublicScholarshipController::class, 'index'])->name('public.scholarship');
    Route::get('/scholarship/{slug}', [\App\Http\Controllers\PublicScholarshipController::class, 'show'])->name('scholarships.show');
    Route::get('/beasiswa/{slug}', [\App\Http\Controllers\PublicScholarshipController::class, 'show']);
    Route::get('/persyaratan', 'persyaratan')->name('public.persyaratan');
    Route::get('/timeline', 'timeline')->name('public.timeline');
});

// Modul Verifikasi Publik Letter of Acceptance (LoA) (QR Code Otentikasi Kedutaan/Imigrasi)
Route::controller(\App\Http\Controllers\LoaVerificationController::class)->group(function () {
    Route::get('/verify-loa/{hash}', 'verify')->name('public.loa.verify');
    Route::get('/verify/loa/{token}', 'verifyLoa')->name('public.loa.verify_token');
    Route::get('/verify-loa/{hash}/download', 'downloadPdf')->name('public.loa.download');
});

// Modul Informasi Profil (About Us)
Route::controller(AboutController::class)->prefix('about')->name('about.')->group(function () {
    Route::get('/international-office', 'internationalOffice')->name('office');
    Route::get('/uin-siber-syekh-nurjati', 'uinssc')->name('uinssc');
    Route::get('/team', 'team')->name('team');
});

// Modul Mobilitas & Kemitraan Internasional (Mobility)
Route::controller(MobilityController::class)->prefix('mobility')->name('mobility.')->group(function () {
    Route::get('/roadmap-2025', 'roadmap')->name('roadmap');
    Route::get('/international-partnership', 'partnership')->name('partnership');
    Route::get('/executive-summary', 'executiveSummary')->name('executive-summary');
    Route::get('/international-seminar-workshop', 'seminarWorkshop')->name('seminar');
});

// Switch Language (Localization: English, Indonesian, Arabic)
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'id', 'ar'], true)) {
        session(['locale' => $locale]);
    }

    return redirect()->back(fallback: route('home'));
})->name('lang.switch');

// Modul Berita & Informasi (News Update)
Route::controller(NewsController::class)->group(function () {
    Route::get('/news', 'index')->name('news.index');
    Route::get('/news/{slug}', 'show')->name('news.show');
    Route::get('/berita', 'index')->name('public.berita');
    Route::get('/berita/{slug}', 'show')->name('public.berita.show');
});

// Modul Kilas Balik & Pencapaian Internasional (Kaleidoscope)
Route::controller(KaleidoscopeController::class)->group(function () {
    Route::get('/kaleidoscope', 'index')->name('kaleidoscope.index');
    Route::get('/kaleidoscope/download-report/{year?}', 'downloadReport')->name('kaleidoscope.report.download');
});

// Modul Informasi Lainnya (Other: Living in Cirebon, Downloads, FAQ)
Route::controller(PageController::class)->group(function () {
    Route::get('/living-in-cirebon', 'livingInCirebon')->name('pages.living-in-cirebon');
    Route::get('/downloads', 'downloads')->name('pages.downloads');
    Route::get('/downloads/file/{slug}', 'downloadFile')->name('pages.downloads.file');
    Route::get('/faq', 'faq')->name('pages.faq');
    Route::get('/poster', fn () => view('pages.poster'))->name('public.poster');
    Route::get('/infografis', fn () => view('pages.poster'))->name('public.infografis');
});

// Modul Kontak Resmi (Contact Us)
Route::controller(ContactController::class)->prefix('contact')->name('contact.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'send')->name('send');
});

/*
|--------------------------------------------------------------------------
| Guest Auth Routes (Hanya Pengunjung Belum Login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'login')->name('login.attempt');
        Route::get('/register', 'showRegisterForm')->name('register');
        Route::post('/register', 'register')->name('register.attempt');
    });

    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('/forgot-password', 'showLinkRequestForm')->name('password.request');
        Route::post('/forgot-password', 'sendResetLinkEmail')->name('password.email');
    });

    Route::controller(ResetPasswordController::class)->group(function () {
        Route::get('/reset-password/{token}', 'showResetForm')->name('password.reset');
        Route::post('/reset-password', 'reset')->name('password.update');
    });
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected Private Document Viewer (Admin or Owner only)
    Route::get('/documents/{document}/view', [\App\Http\Controllers\DocumentAccessController::class, 'viewDocument'])->name('documents.view');

    /*
    |----------------------------------------------------------------------
    | Portal Mandiri Mahasiswa (Role: mahasiswa)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:mahasiswa')->group(function () {
        // Modul 1: Portal Mandiri Mahasiswa (Student Dashboard)
        Route::controller(\App\Http\Controllers\Student\DashboardController::class)->prefix('student')->name('student.')->group(function () {
            Route::get('/dashboard', 'index')->name('dashboard');
            Route::get('/apply', [StudentApplicationController::class, 'editProfile'])->name('apply');
            Route::post('/apply', [StudentApplicationController::class, 'updateProfile'])->name('apply.submit');
            Route::get('/profile', [StudentApplicationController::class, 'editProfile'])->name('profile');
            Route::post('/profile', [StudentApplicationController::class, 'updateProfile'])->name('profile.update');
            Route::get('/documents', [StudentApplicationController::class, 'documents'])->name('documents');
            Route::post('/documents/upload', [StudentApplicationController::class, 'uploadDocument'])->name('documents.upload');
            Route::post('/documents/{document}/reupload', 'reuploadDocument')->name('documents.reupload');
            Route::get('/applications/{application}/loa', 'downloadLoa')->name('loa');
            Route::get('/applications/{application}/download-loa', 'downloadLoa')->name('loa.download_app');
            Route::get('/applications/download-loa', 'downloadLoa');
            Route::get('/download-loa', 'downloadLoa')->name('loa.download');
            Route::get('/print-card', 'printRegistrationCard')->name('card.download');

            // Student Scholarship Portal & Application
            Route::controller(\App\Http\Controllers\Student\ScholarshipController::class)->prefix('scholarships')->name('scholarships.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{slug}/apply', 'applyForm')->name('apply');
                Route::post('/{id}/apply', 'store')->name('submit');
                Route::get('/application/{id}', 'tracker')->name('tracker');
            });
        });

        // Mahasiswa Portal Compatibility
        Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
            Route::controller(StudentApplicationController::class)->group(function () {
                Route::get('/dashboard', [\App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');
                Route::get('/profile', 'editProfile')->name('profile');
                Route::post('/profile', 'updateProfile')->name('profile.update');
                Route::get('/documents', 'documents')->name('documents');
                Route::post('/documents/upload', 'uploadDocument')->name('documents.upload');
                Route::post('/submit', 'submitApplication')->name('submit');
                Route::get('/download-loa', [\App\Http\Controllers\Student\DashboardController::class, 'downloadLoa'])->name('download.loa');
            });

            Route::controller(\App\Http\Controllers\Student\ScholarshipController::class)->prefix('scholarships')->name('scholarships.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{slug}/apply', 'applyForm')->name('apply');
                Route::post('/{id}/apply', 'store')->name('submit');
                Route::get('/application/{id}', 'tracker')->name('tracker');
            });
        });
    });

    /*
    |----------------------------------------------------------------------
    | Admin Panel (Role: admin)
    |----------------------------------------------------------------------
    */
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');

        // Manajemen Periode Tahun Akademik (Academic Period / Intake Batch Management)
        Route::controller(AdminAcademicPeriodController::class)->prefix('periods')->name('periods.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
            Route::post('/{id}/set-active', 'setActive')->name('set-active');
            Route::post('/{id}/activate', 'activate')->name('activate');
            Route::get('/{id}/configure', 'configurePeriod')->name('configure');
            Route::post('/{id}/configure', 'saveConfiguration')->name('configure.save');

            // Program Studi dalam Periode
            Route::post('/{id}/configure/programs', 'updatePrograms')->name('configure.programs');
            Route::post('/{id}/configure/programs/add', 'addProgramToPeriod')->name('configure.programs.add');
            Route::put('/{id}/configure/programs/{programId}', 'updateSingleProgram')->name('configure.programs.update');
            Route::delete('/{id}/configure/programs/{programId}', 'removeProgramFromPeriod')->name('configure.programs.destroy');

            // Jadwal Seleksi dalam Periode
            Route::post('/{id}/configure/schedules', 'storeSchedule')->name('configure.schedules');
            Route::put('/{id}/configure/schedules/{scheduleId}', 'updateSchedule')->name('configure.schedules.update');
            Route::delete('/{id}/configure/schedules/{scheduleId}', 'destroySchedule')->name('configure.schedules.destroy');

            // Persyaratan Dokumen dalam Periode
            Route::post('/{id}/configure/requirements', 'updateRequirements')->name('configure.requirements');
            Route::post('/{id}/configure/requirements/create', 'storeRequirementForPeriod')->name('configure.requirements.create');
            Route::put('/{id}/configure/requirements/{requirementId}', 'updateRequirementForPeriod')->name('configure.requirements.update');
            Route::post('/{id}/configure/requirements/{requirementId}/toggle-mandatory', 'toggleRequirementMandatory')->name('configure.requirements.toggle-mandatory');
            Route::delete('/{id}/configure/requirements/{requirementId}', 'removeRequirementFromPeriod')->name('configure.requirements.destroy');

            Route::post('/{id}/copy-settings', 'copySettings')->name('copy-settings');

            // Period-Centric Applications (Pendaftar Mahasiswa Terikat Periode)
            Route::get('/{period}/applications', [AdminApplicationController::class, 'index'])->name('applications');
            Route::get('/{period}/applications/export', [AdminApplicationController::class, 'export'])->name('applications.export');
            Route::get('/{period}/applications/{application}', [AdminApplicationController::class, 'show'])->name('applications.show');
        });

        // Kelola Data Pendaftar Global / Aksi Berkas
        Route::controller(AdminApplicationController::class)->prefix('applications')->name('applications.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/export', 'export')->name('export');
            Route::get('/{id}', 'show')->name('show');
            Route::post('/{id}/status', 'updateStatus')->name('update.status');
            Route::post('/{id}/upload-loa', 'uploadLoa')->name('upload.loa');
        });

        // Modul Review Seleksi Mahasiswa, Verifikasi 10 Dokumen, Wawancara & Penerbitan LoA
        Route::controller(\App\Http\Controllers\Admin\ApplicationReviewController::class)->group(function () {
            Route::get('/applications/{id}/review', 'review')->name('applications.review');
            Route::post('/documents/{documentId}/verify', 'verifyDocument')->name('applications.documents.verify');
            Route::post('/applications/{id}/verify/{documentId}', 'verifyDocument')->name('applications.verify.document');
            Route::post('/applications/{id}/verify-all', 'verifyAllDocuments')->name('applications.verify.all');
            Route::post('/applications/{id}/interview/schedule', 'scheduleInterview')->name('applications.interview.schedule');
            Route::post('/applications/{id}/interview/evaluation', 'submitInterviewEvaluation')->name('applications.interview.evaluation');
            Route::post('/applications/{id}/decision', 'decideAdmission')->name('applications.decision');
            Route::post('/applications/{id}/decide', 'decideAdmission')->name('applications.decide');
            Route::post('/applications/{id}/scholarship-decision', 'decideScholarship')->name('applications.scholarship_decision');
            Route::post('/applications/{id}/finalize', 'finalizeAdmission')->name('applications.finalize');
            Route::post('/applications/{id}/finalize-decision', 'finalizeDecision')->name('applications.finalize_decision');
            Route::get('/applications/{id}/loa', 'downloadLoa')->name('applications.loa.download');
        });

        // CRUD Jadwal Seleksi (Schedule / Timeline)
        Route::controller(AdminScheduleController::class)->prefix('schedules')->name('schedules.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        // CRUD Persyaratan Pendaftaran (Requirements)
        Route::resource('requirements', AdminRequirementController::class);
        Route::patch('requirements/{requirement}/toggle', [AdminRequirementController::class, 'toggleStatus'])->name('requirements.toggle');
        Route::post('requirements/{requirement}/reorder/{direction}', [AdminRequirementController::class, 'reorder'])->name('requirements.reorder');

        // CRUD Program Studi
        Route::controller(AdminProgramController::class)->prefix('programs')->name('programs.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        // CRUD Beasiswa (Scholarships)
        Route::controller(AdminScholarshipController::class)->prefix('scholarships')->name('scholarships.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::post('/{id}/toggle-status', 'toggleStatus')->name('toggle-status');
            Route::post('/{id}/toggle', 'toggleStatus');
            Route::patch('/{id}/toggle', 'toggleActive')->name('toggle');
            Route::delete('/{id}', 'destroy')->name('destroy');
            Route::get('/{id}/applicants', 'applicants')->name('applicants');
            Route::post('/applicants/{id}/decision', 'decideApplicant')->name('applicants.decision');
            Route::post('/applicants/{id}/pass-desk-review', 'passDeskReview')->name('applicants.pass-desk-review');
            Route::post('/applicants/{id}/interview-score', 'submitInterviewScore')->name('applicants.interview-score');
            Route::post('/documents/{documentId}/verify', 'verifyDocument')->name('documents.verify');
            Route::get('/documents/{documentId}/view', 'viewDocument')->name('documents.view');
        });

        // CRUD Berita & Artikel (Articles & Posts)
        Route::controller(\App\Http\Controllers\Admin\ArticleController::class)->prefix('articles')->name('articles.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
        Route::controller(AdminPostController::class)->prefix('posts')->name('posts.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        // CRUD Mobility & Kemitraan Internasional (Partners & Mobility)
        Route::controller(\App\Http\Controllers\Admin\PartnerController::class)->prefix('partners')->name('partners.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
        Route::controller(AdminMobilityController::class)->prefix('mobility')->name('mobility.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/partners', 'storePartner')->name('partners.store');
            Route::put('/partners/{id}', 'updatePartner')->name('partners.update');
            Route::delete('/partners/{id}', 'destroyPartner')->name('partners.destroy');
            Route::post('/programs', 'storeProgram')->name('programs.store');
            Route::put('/programs/{id}', 'updateProgram')->name('programs.update');
            Route::delete('/programs/{id}', 'destroyProgram')->name('programs.destroy');
        });

        // CRUD Kaleidoscope (Galeri Peristiwa & Laporan Tahunan)
        Route::controller(AdminKaleidoscopeController::class)->prefix('kaleidoscopes')->name('kaleidoscopes.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        // CRUD Document Center (Template Dokumen Unduhan)
        Route::controller(AdminDocumentCenterController::class)->prefix('documents')->name('documents.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        // Kelola Pesan Masuk & Helpdesk (Contact Messages)
        Route::controller(\App\Http\Controllers\Admin\ContactMessageController::class)->prefix('messages')->name('messages.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}', 'show')->name('show');
            Route::put('/{id}', 'update')->name('update');
            Route::put('/{id}/status', 'update')->name('update.status');
            Route::post('/{id}/reply', 'reply')->name('reply');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
        Route::controller(\App\Http\Controllers\Admin\ContactMessageController::class)->prefix('contact-messages')->name('contact-messages.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}', 'show')->name('show');
            Route::put('/{id}', 'update')->name('update');
            Route::post('/{id}/reply', 'reply')->name('reply');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        // Pengaturan Website (Site Settings)
        Route::controller(AdminSettingController::class)->prefix('settings')->name('settings.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'update')->name('update');
        });
    });
});
