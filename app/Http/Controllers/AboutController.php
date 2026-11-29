<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Display the International Office & Partnership (IOP) profile page.
     */
    public function internationalOffice(Request $request): View
    {
        return view('about.international-office');
    }

    /**
     * Display the UIN Siber Syekh Nurjati Cirebon profile page.
     */
    public function uinssc(Request $request): View
    {
        return view('about.uinssc');
    }

    /**
     * Display the International Office Team page.
     */
    public function team(Request $request): View
    {
        return view('about.team');
    }
}
