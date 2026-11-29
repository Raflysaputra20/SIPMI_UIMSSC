<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\Post;
use App\Models\Requirement;
use App\Models\Schedule;
use App\Models\Scholarship;
use App\Models\StudyProgram;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Display the home landing page.
     */
    public function home(): View
    {
        $introText = 'International Admission is a special for foreign students. UIN Siber Syekh Nurjati Cirebon provides with scholarship for eligible applicants covering: free enrollment, training of Bahasa Indonesia, tuition fee, examination fee and dormitory.';

        $scholarshipPerks = [
            'Free Enrollment',
            'Training of Bahasa Indonesia',
            'Tuition Fee',
            'Examination Fee',
            'Dormitory',
        ];

        $activePeriod = AcademicPeriod::with(['schedules', 'requirements', 'studyPrograms'])
            ->where('is_active', true)
            ->first();
        $isRegistrationClosed = ! $activePeriod || ! $activePeriod->isRegistrationOpen();

        // Requirements from Active Academic Period or fallback
        if ($activePeriod && $activePeriod->activeRequirements()->exists()) {
            $requirements = $activePeriod->activeRequirements;
        } else {
            $requirements = Requirement::active()->get();
            if ($requirements->isEmpty()) {
                $requirements = collect(array_values(Application::REQUIRED_DOCUMENTS));
            }
        }

        // Selection schedules from Active Academic Period or fallback
        if ($activePeriod && $activePeriod->schedules()->exists()) {
            $schedules = $activePeriod->schedules;
        } else {
            $schedules = Schedule::active()->get();
            if ($schedules->isEmpty()) {
                $schedules = collect([
                    (object) ['stage_name' => 'Registration', 'date_label' => 'TBA', 'is_highlighted' => true],
                    (object) ['stage_name' => 'Portfolio and Interview', 'date_label' => 'TBA', 'is_highlighted' => false],
                    (object) ['stage_name' => 'Announcement', 'date_label' => 'TBA', 'is_highlighted' => false],
                    (object) ['stage_name' => 'Sending and printing Letter of Acceptance', 'date_label' => 'TBA', 'is_highlighted' => false],
                    (object) ['stage_name' => 'Fill out personal data and upload documents', 'date_label' => 'TBA', 'is_highlighted' => false],
                    (object) ['stage_name' => 'Language Courses for Foreign Students', 'date_label' => 'TBA', 'is_highlighted' => false],
                    (object) ['stage_name' => 'Introduction to Academic and Student Culture (PBAK)', 'date_label' => 'TBA', 'is_highlighted' => false],
                ]);
            }
        }

        $totalPrograms = $activePeriod && $activePeriod->openStudyPrograms()->exists()
            ? $activePeriod->openStudyPrograms()->count()
            : StudyProgram::active()->count();

        if ($totalPrograms === 0) {
            $totalPrograms = 24;
        }

        return view('home', compact(
            'introText',
            'scholarshipPerks',
            'requirements',
            'schedules',
            'totalPrograms',
            'activePeriod',
            'isRegistrationClosed'
        ));
    }

    /**
     * Display the International Admission page (inspired by iop.uinssc.ac.id).
     */
    public function admission(): View
    {
        $introText = 'International Admission is a special for foreign students. UIN Siber Syekh Nurjati Cirebon provides with scholarship for eligible applicants covering: free enrollment, training of Bahasa Indonesia, tuition fee, examination fee and dormitory.';

        $scholarshipPerks = [
            'Free Enrollment',
            'Training of Bahasa Indonesia',
            'Tuition Fee',
            'Examination Fee',
            'Dormitory',
        ];

        $activePeriod = AcademicPeriod::with(['schedules', 'requirements', 'studyPrograms'])
            ->where('is_active', true)
            ->first();
        $isRegistrationClosed = ! $activePeriod || ! $activePeriod->isRegistrationOpen();

        // Requirements from Active Academic Period or fallback
        if ($activePeriod && $activePeriod->activeRequirements()->exists()) {
            $requirements = $activePeriod->activeRequirements;
        } else {
            $requirements = Requirement::active()->get();
            if ($requirements->isEmpty()) {
                $requirements = collect(array_values(Application::REQUIRED_DOCUMENTS));
            }
        }

        // Selection schedules from Active Academic Period or fallback
        if ($activePeriod && $activePeriod->schedules()->exists()) {
            $schedules = $activePeriod->schedules;
        } else {
            $schedules = Schedule::active()->get();
            if ($schedules->isEmpty()) {
                $schedules = collect([
                    (object) ['stage_name' => 'Registration', 'date_label' => 'TBA', 'is_highlighted' => true],
                    (object) ['stage_name' => 'Portfolio and Interview', 'date_label' => 'TBA', 'is_highlighted' => false],
                    (object) ['stage_name' => 'Announcement', 'date_label' => 'TBA', 'is_highlighted' => false],
                    (object) ['stage_name' => 'Sending and printing Letter of Acceptance', 'date_label' => 'TBA', 'is_highlighted' => false],
                    (object) ['stage_name' => 'Fill out personal data and upload documents', 'date_label' => 'TBA', 'is_highlighted' => false],
                    (object) ['stage_name' => 'Language Courses for Foreign Students', 'date_label' => 'TBA', 'is_highlighted' => false],
                    (object) ['stage_name' => 'Introduction to Academic and Student Culture (PBAK)', 'date_label' => 'TBA', 'is_highlighted' => false],
                ]);
            }
        }

        return view('pages.admission', compact(
            'introText',
            'scholarshipPerks',
            'requirements',
            'schedules',
            'activePeriod',
            'isRegistrationClosed'
        ));
    }

    /**
     * Display information about study programs.
     */
    public function prodi(): View
    {
        $activePeriod = AcademicPeriod::active()->first();

        if ($activePeriod && $activePeriod->openStudyPrograms()->exists()) {
            $programs = $activePeriod->openStudyPrograms;
        } else {
            $programs = StudyProgram::active()->get();
        }

        return view('pages.prodi', compact('programs', 'activePeriod'));
    }

    /**
     * Display scholarship information.
     */
    public function beasiswa(): View
    {
        $scholarships = Scholarship::active()->get();

        return view('pages.beasiswa', compact('scholarships'));
    }

    /**
     * Display admission requirements.
     */
    public function persyaratan(): View
    {
        $activePeriod = AcademicPeriod::active()->first();

        if ($activePeriod && $activePeriod->activeRequirements()->exists()) {
            $requirements = $activePeriod->activeRequirements;
            $requiredDocs = $requirements->pluck('title', 'code')->toArray();
        } else {
            $requirements = Requirement::active()->get();
            $requiredDocs = Requirement::getDocMap();
        }

        return view('pages.persyaratan', compact('requirements', 'requiredDocs', 'activePeriod'));
    }

    /**
     * Display admission timeline.
     */
    public function timeline(): View
    {
        $activePeriod = AcademicPeriod::active()->first();

        if ($activePeriod && $activePeriod->schedules()->exists()) {
            $schedules = $activePeriod->schedules;
        } else {
            $schedules = Schedule::active()->get();
        }

        return view('pages.timeline', compact('schedules', 'activePeriod'));
    }

    /**
     * Display news and announcements.
     */
    public function berita(): View
    {
        $posts = Post::published()->latest('published_at')->get();

        return view('pages.berita', compact('posts'));
    }
}
