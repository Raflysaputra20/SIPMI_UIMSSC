<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\DownloadDocument;
use App\Models\Kaleidoscope;
use App\Models\Partner;
use App\Models\Partnership;
use App\Models\Post;
use App\Models\Scholarship;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display real-time admin operational dashboard.
     */
    public function index(Request $request): View
    {
        // 1. Metrik Admisi Pendaftar
        $totalApplicants = Application::count();
        $submittedApplicants = Application::where('status', 'submitted')->count();
        $underReviewApplicants = Application::whereIn('status', ['under_review', 'action_required'])->count();
        $acceptedApplicants = Application::where('status', 'accepted')->count();
        $rejectedApplicants = Application::where('status', 'rejected')->count();

        // 2. Agregat Counter Data Akademik & CMS (dengan proteksi fallback jika migrasi baru belum dijalankan di MySQL lokal)
        $activeProdiCount = \Illuminate\Support\Facades\Schema::hasTable('study_programs') 
            ? StudyProgram::where('is_active', true)->count() 
            : 0;

        $activeScholarshipsCount = \Illuminate\Support\Facades\Schema::hasTable('scholarships') 
            ? Scholarship::where('is_active', true)->count() 
            : 0;

        $partnersCount = 0;
        if (\Illuminate\Support\Facades\Schema::hasTable('partners')) {
            $partnersCount = Partner::count();
        } elseif (\Illuminate\Support\Facades\Schema::hasTable('partnerships')) {
            $partnersCount = Partnership::count();
        }

        $kaleidoscopesCount = \Illuminate\Support\Facades\Schema::hasTable('kaleidoscopes') 
            ? Kaleidoscope::count() 
            : 0;

        $unreadMessagesCount = \Illuminate\Support\Facades\Schema::hasTable('contact_messages') 
            ? ContactMessage::where('is_read', false)->count() 
            : 0;

        $totalDocuments = \Illuminate\Support\Facades\Schema::hasTable('download_documents') 
            ? DownloadDocument::count() 
            : 0;

        $totalPosts = \Illuminate\Support\Facades\Schema::hasTable('articles') 
            ? Article::count() 
            : (\Illuminate\Support\Facades\Schema::hasTable('posts') ? Post::count() : 0);

        $stats = [
            'total' => $totalApplicants,
            'submitted' => $submittedApplicants,
            'under_review' => $underReviewApplicants,
            'accepted' => $acceptedApplicants,
            'rejected' => $rejectedApplicants,
            'total_prodi' => $activeProdiCount,
            'total_scholarships' => $activeScholarshipsCount,
            'total_partners' => $partnersCount,
            'total_kaleidoscopes' => $kaleidoscopesCount,
            'unread_messages' => $unreadMessagesCount,
            'total_documents' => $totalDocuments,
            'total_posts' => $totalPosts,
        ];

        // 3. Tabel Pendaftar Terbaru (5 data terakhir dengan relasi lengkap)
        $recentApplicants = \Illuminate\Support\Facades\Schema::hasTable('applications')
            ? Application::with(['user', 'studyProgram', 'academicPeriod', 'documents'])->latest()->take(5)->get()
            : collect();

        // 4. Tabel Pesan Tamu Terbaru (5 pesan belum dibaca)
        $recentMessages = \Illuminate\Support\Facades\Schema::hasTable('contact_messages')
            ? ContactMessage::where('is_read', false)->latest()->take(5)->get()
            : collect();

        // Jika pesan belum dibaca kurang dari 5, lengkapi dengan pesan terbaru lainnya
        if (\Illuminate\Support\Facades\Schema::hasTable('contact_messages') && $recentMessages->count() < 5) {
            $recentMessages = ContactMessage::latest()->take(5)->get();
        }

        $activePeriod = \Illuminate\Support\Facades\Schema::hasTable('academic_periods')
            ? AcademicPeriod::active()->first()
            : null;

        return view('admin.dashboard', compact(
            'stats',
            'recentApplicants',
            'recentMessages',
            'activePeriod',
            'totalApplicants',
            'submittedApplicants',
            'underReviewApplicants',
            'acceptedApplicants',
            'rejectedApplicants',
            'activeProdiCount',
            'activeScholarshipsCount',
            'partnersCount',
            'kaleidoscopesCount',
            'unreadMessagesCount'
        ));
    }
}

