<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Mahasiswa\ApplicationController;
use App\Models\Application;
use App\Models\ContactMessage;
use App\Models\DownloadDocument;
use App\Models\Kaleidoscope;
use App\Models\Partnership;
use App\Models\Post;
use App\Models\Requirement;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Admin dashboard with admission and CMS statistics.
     */
    public function admin(Request $request): View
    {
        return app(\App\Http\Controllers\Admin\AdminDashboardController::class)->index($request);
    }

    /**
     * Display the Mahasiswa dashboard.
     */
    public function mahasiswa(Request $request): View
    {
        return app(ApplicationController::class)->dashboard($request);
    }
}
