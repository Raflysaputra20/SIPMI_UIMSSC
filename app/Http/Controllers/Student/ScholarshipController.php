<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\ScholarshipDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    /**
     * Display student scholarship portal.
     * Enforces business rule: ONLY students with status 'accepted' on their main admission
     * are eligible to apply for scholarship schemes.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $application = Application::with(['scholarship', 'studyProgram', 'academicPeriod'])
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        // Check if student has been officially accepted
        $isAccepted = $application && $application->status === 'accepted';

        $noticeMessage = 'Scholarship applications are exclusively available for accepted international students who hold an official Letter of Acceptance (LoA).';

        if (! $isAccepted) {
            return view('student.scholarships.locked', [
                'application' => $application,
                'currentStatus' => $application ? $application->status : 'unregistered',
                'message' => $noticeMessage,
            ]);
        }

        // Student is officially accepted: load available active scholarship schemes
        $scholarships = Scholarship::active()->get();

        // Load student's submitted scholarship applications
        $myScholarshipApplications = ScholarshipApplication::with(['scholarship', 'documents'])
            ->where('application_id', $application->id)
            ->latest()
            ->get();

        return view('student.scholarships.index', compact('application', 'scholarships', 'myScholarshipApplications'));
    }

    /**
     * Show scholarship application form for a specific scheme.
     */
    public function applyForm(Request $request, string $slug): View|RedirectResponse
    {
        $user = $request->user();
        $application = Application::where('user_id', $user->id)->latest()->first();

        if (! $application || $application->status !== 'accepted') {
            return redirect()->route('student.scholarships.index')
                ->with('error', 'Scholarship applications are exclusively available for accepted international students. Please complete your academic admission first.');
        }

        $scholarship = Scholarship::where('slug', $slug)->orWhere('id', $slug)->firstOrFail();

        if (! $scholarship->is_active) {
            return redirect()->route('student.scholarships.index')
                ->with('warning', 'Pendaftaran untuk skema beasiswa ini sedang ditutup.');
        }

        // Check if already applied
        $existing = ScholarshipApplication::where('scholarship_id', $scholarship->id)
            ->where('application_id', $application->id)
            ->first();

        if ($existing) {
            return redirect()->route('student.scholarships.tracker', $existing->id)
                ->with('info', 'Anda telah mengajukan beasiswa untuk skema ini. Berikut adalah status evaluasi berkas Anda.');
        }

        $requiredDocs = $scholarship->parsed_requirements;

        return view('student.scholarships.apply', compact('application', 'scholarship', 'requiredDocs'));
    }

    /**
     * Submit scholarship application and upload required specific documents (PDF, max 2MB).
     */
    public function store(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();
        $application = Application::where('user_id', $user->id)->latest()->firstOrFail();

        if ($application->status !== 'accepted') {
            return redirect()->route('student.scholarships.index')
                ->with('error', 'Scholarship applications are exclusively available for accepted international students. Please complete your academic admission first.');
        }

        $scholarship = Scholarship::findOrFail($id);

        if (! $scholarship->is_active) {
            return back()->with('error', 'Skema beasiswa ini saat ini tidak membuka pendaftaran.');
        }

        // Check if already applied
        $existing = ScholarshipApplication::where('scholarship_id', $scholarship->id)
            ->where('application_id', $application->id)
            ->first();

        if ($existing) {
            return redirect()->route('student.scholarships.tracker', $existing->id);
        }

        $requiredDocs = $scholarship->parsed_requirements;
        $rules = [];
        $messages = [];

        foreach ($requiredDocs as $docName) {
            $inputKey = 'doc_' . Str::slug($docName, '_');
            $rules[$inputKey] = ['required', 'file', 'mimes:pdf', 'max:2048'];
            $messages[$inputKey . '.required'] = "Dokumen '{$docName}' wajib diunggah.";
            $messages[$inputKey . '.mimes'] = "Dokumen '{$docName}' harus berupa file format PDF.";
            $messages[$inputKey . '.max'] = "Ukuran file '{$docName}' maksimal 2MB (2048 KB).";
        }

        $validated = $request->validate($rules, $messages);

        // Create ScholarshipApplication
        $scholarshipApp = ScholarshipApplication::create([
            'scholarship_id' => $scholarship->id,
            'application_id' => $application->id,
            'status' => 'submitted',
        ]);

        // Upload and store each specific document
        foreach ($requiredDocs as $docName) {
            $inputKey = 'doc_' . Str::slug($docName, '_');
            if ($request->hasFile($inputKey)) {
                $file = $request->file($inputKey);
                $cleanName = Str::slug($docName, '_') . '_' . time() . '_' . Str::random(8) . '.pdf';
                $storedPath = $file->storeAs('scholarship_documents/' . $scholarshipApp->id, $cleanName, 'local');

                ScholarshipDocument::create([
                    'scholarship_application_id' => $scholarshipApp->id,
                    'document_name' => $docName,
                    'file_path' => $storedPath,
                    'status' => 'pending',
                ]);
            }
        }

        // Keep main application scholarship attributes in sync
        $application->update([
            'scholarship_id' => $scholarship->id,
            'scholarship_status' => 'proposed',
        ]);

        return redirect()->route('student.scholarships.tracker', $scholarshipApp->id)
            ->with('success', "Pengajuan beasiswa '{$scholarship->name}' berhasil dikirimkan! Berkas Anda telah masuk antrean Desk Review Komite Beasiswa UINSSC.");
    }

    /**
     * Tracker stage progression for an applicant's scholarship request.
     * Stages: Draft -> Submitted -> Under Review -> Interview -> Awarded / Unsuccessful
     */
    public function tracker(Request $request, int $id): View
    {
        $user = $request->user();
        $application = Application::where('user_id', $user->id)->latest()->firstOrFail();

        $scholarshipApp = ScholarshipApplication::with(['scholarship', 'documents', 'application'])
            ->where('id', $id)
            ->where('application_id', $application->id)
            ->firstOrFail();

        return view('student.scholarships.tracker', compact('scholarshipApp', 'application'));
    }
}

