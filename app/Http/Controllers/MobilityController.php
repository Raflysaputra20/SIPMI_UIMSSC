<?php

namespace App\Http\Controllers;

use App\Models\MobilityProgram;
use App\Models\Partnership;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MobilityController extends Controller
{
    /**
     * Display the Internationalization Roadmap 2025 page.
     */
    public function roadmap(Request $request): View
    {
        return view('mobility.roadmap');
    }

    /**
     * Display the International Partnerships & Global Networks page.
     */
    public function partnership(Request $request): View
    {
        $partnerships = Partnership::where('is_active', true)->latest()->get();

        return view('mobility.partnership', compact('partnerships'));
    }

    /**
     * Display the Executive Summary IOP page.
     */
    public function executiveSummary(Request $request): View
    {
        return view('mobility.executive-summary');
    }

    /**
     * Display the International Seminars & Workshops page.
     */
    public function seminarWorkshop(Request $request): View
    {
        $programs = MobilityProgram::where('is_open', true)->latest()->get();

        return view('mobility.seminar-workshop', compact('programs'));
    }
}
