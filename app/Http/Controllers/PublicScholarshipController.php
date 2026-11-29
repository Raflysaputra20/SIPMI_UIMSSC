<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Scholarship;
use Illuminate\View\View;

class PublicScholarshipController extends Controller
{
    /**
     * Display the 100% Full English International Scholarships catalog.
     */
    public function index(): View
    {
        $scholarships = Scholarship::all();
        $activePeriod = AcademicPeriod::where('is_active', true)->first();

        return view('scholarships.index', compact('scholarships', 'activePeriod'));
    }

    /**
     * Display the official details page of a specific scholarship scheme (100% Full English).
     */
    public function show(string $slug): View
    {
        $scholarship = Scholarship::where('slug', $slug)
            ->orWhere('id', is_numeric($slug) ? (int) $slug : 0)
            ->firstOrFail();

        $activePeriod = AcademicPeriod::where('is_active', true)->first();

        // Core admission required documents for checklist overview
        $coreRequirements = [
            (object) [
                'title' => 'Valid International Passport',
                'description' => 'Color scanned copy of full identity page with at least 18 months remaining validity.',
            ],
            (object) [
                'title' => 'High School Diploma / Previous Degree Certificate',
                'description' => 'Official legalized graduation certificate (with certified sworn English translation).',
            ],
            (object) [
                'title' => 'Official Academic Transcripts',
                'description' => 'Complete academic records showing cumulative GPA with official institutional stamp.',
            ],
            (object) [
                'title' => 'Formal Passport-Style Color Photograph',
                'description' => 'Recent 4x6 cm formal color photo taken within the last 6 months against a plain red or blue background.',
            ],
            (object) [
                'title' => 'Official Health Fitness Examination Report',
                'description' => 'Certified medical certificate issued by licensed government hospital or clinical physician.',
            ],
            (object) [
                'title' => 'Personal Integrity & Lawful Conduct Declaration',
                'description' => 'Signed formal statement pledging non-involvement in political or illicit activities in Indonesia.',
            ],
        ];

        return view('scholarships.show', compact('scholarship', 'activePeriod', 'coreRequirements'));
    }
}

