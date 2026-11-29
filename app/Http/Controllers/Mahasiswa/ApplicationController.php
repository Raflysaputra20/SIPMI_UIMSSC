<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadDocumentRequest;
use App\Mail\ApplicationSubmittedMail;
use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Requirement;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    /**
     * Display the student application dashboard.
     */
    public function dashboard(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $activePeriod = AcademicPeriod::active()->first();

        // Ambil aplikasi milik user strictly read-only tanpa mutasi otomatis pada GET
        $application = Application::where('user_id', $user->id)->latest()->first();

        if (! $application) {
            return redirect()->route('mahasiswa.profile')
                ->with('info', 'Please complete your initial registration form first.');
        }

        $uploadedDocs = $application->documents->keyBy('document_type');

        if ($activePeriod && $activePeriod->activeRequirements()->exists()) {
            $requiredDocs = $activePeriod->activeRequirements->pluck('title', 'code')->toArray();
        } else {
            $requiredDocs = Application::REQUIRED_DOCUMENTS;
        }

        $totalRequired = count($requiredDocs);
        $totalUploaded = $uploadedDocs->count();
        $totalApproved = $uploadedDocs->where('verification_status', 'approved')->count();

        return view('mahasiswa.dashboard', compact(
            'user',
            'application',
            'uploadedDocs',
            'requiredDocs',
            'totalRequired',
            'totalUploaded',
            'totalApproved',
            'activePeriod'
        ));
    }

    /**
     * Show personal bio edit form.
     */
    public function editProfile(Request $request): View
    {
        $user = $request->user();
        $activePeriod = AcademicPeriod::active()->first();

        $application = Application::where('user_id', $user->id)->latest()->first();

        // Inisialisasi model di memori tanpa query INSERT ke database jika user baru pertama membuka formulir
        if (! $application) {
            $application = new Application([
                'user_id' => $user->id,
                'application_number' => 'UINSSC-'.date('Y').'-'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
                'full_name' => $user->name,
                'status' => 'draft',
                'degree_level' => 'Bachelor',
                'academic_period_id' => $activePeriod?->id,
            ]);
        }

        // Only show programs opened for this period if configured
        if ($activePeriod && $activePeriod->openStudyPrograms()->exists()) {
            $programs = $activePeriod->openStudyPrograms;
        } else {
            $programs = StudyProgram::active()->get();
        }

        // Active study programs
        if ($activePeriod && $activePeriod->openStudyPrograms()->exists()) {
            $programs = $activePeriod->openStudyPrograms()->where('is_active', true)->get();
        } else {
            $programs = StudyProgram::active()->get();
        }

        return view('mahasiswa.application.profile', compact('user', 'application', 'programs', 'activePeriod'));
    }

    /**
     * Save/update personal biodata and study program with server-side date and unique passport validation.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $activePeriod = AcademicPeriod::active()->first();

        $application = Application::where('user_id', $user->id)->latest()->first();
        $targetPeriodId = $application?->academic_period_id ?? $activePeriod?->id;

        $period = $application?->academicPeriod ?? $activePeriod;

        // Server-side registration window validation
        if ($period && ! $period->isRegistrationOpen() && (! $application || $application->status === 'draft')) {
            $msg = ($period->registration_status === 'upcoming')
                ? 'Pendaftaran belum dibuka. Periode akan dibuka pada '.($period->start_date ? $period->start_date->translatedFormat('d F Y') : '-').'.'
                : 'Mohon maaf, pendaftaran mahasiswa internasional untuk periode ini telah resmi ditutup.';

            return redirect()->route('mahasiswa.profile')->with('error', $msg);
        }

        $allowedProgramIds = ($activePeriod && $activePeriod->openStudyPrograms()->exists())
            ? $activePeriod->openStudyPrograms->pluck('id')->toArray()
            : StudyProgram::pluck('id')->toArray();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'passport_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('applications', 'passport_number')
                    ->where(fn ($query) => $targetPeriodId ? $query->where('academic_period_id', $targetPeriodId) : $query)
                    ->ignore($application?->id),
            ],
            'country_of_origin' => ['required', 'string', Rule::in(Application::COUNTRIES)],
            'phone_number' => ['required', 'string', 'max:30'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'date_of_birth' => ['required', 'date'],
            'address' => ['required', 'string', 'max:500'],
            'degree_level' => ['required', Rule::in(['Bachelor', 'Master', 'Doctorate', 'Cyber PJJ'])],
            'study_program_id' => ['required', Rule::in($allowedProgramIds)],
        ], [
            'full_name.required' => 'Nama lengkap sesuai paspor wajib diisi (Full name as in passport is required).',
            'passport_number.required' => 'Nomor paspor wajib diisi (Passport number is required).',
            'passport_number.unique' => 'Nomor paspor ini sudah terdaftar pada periode akademik yang dipilih (This passport number is already registered for this intake period).',
            'country_of_origin.required' => 'Negara asal wajib diisi.',
            'country_of_origin.in' => 'Silakan pilih negara asal yang valid dari daftar resmi.',
            'study_program_id.required' => 'Silakan pilih program studi tujuan Anda.',
            'study_program_id.in' => 'Program studi yang dipilih tidak tersedia pada periode pendaftaran ini.',
        ]);

        // Calon mahasiswa baru hanya mendaftar admisi perkuliahan umum
        if (! $application || empty($application->scholarship_status)) {
            $validated['scholarship_id'] = null;
            $validated['scholarship_scheme'] = 'Regular Admission';
            $validated['scholarship_status'] = 'none';
        }

        try {
            if (! $application) {
                $validated['user_id'] = $user->id;
                $validated['application_number'] = 'UINSSC-'.date('Y').'-'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT);
                $validated['status'] = 'draft';
                $validated['academic_period_id'] = $targetPeriodId;
                $application = Application::create($validated);
            } else {
                if ($activePeriod && ! $application->academic_period_id) {
                    $validated['academic_period_id'] = $activePeriod->id;
                }
                $application->update($validated);
            }
        } catch (\Illuminate\Database\UniqueConstraintViolationException|\Illuminate\Database\QueryException $e) {
            \Illuminate\Support\Facades\Log::error('Profile update error: ' . $e->getMessage());
            return back()->withInput()->withErrors([
                'passport_number' => 'Nomor paspor ini sudah terdaftar pada periode akademik yang dipilih (This passport number is already registered for this intake period).',
            ]);
        }

        return redirect()->route('mahasiswa.documents')
            ->with('success', 'Data profil biodata berhasil disimpan! Silakan lanjutkan mengunggah berkas persyaratan.');
    }

    /**
     * Show document upload checklist and form.
     */
    public function documents(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $activePeriod = AcademicPeriod::active()->first();

        $application = Application::where('user_id', $user->id)->latest()->first();

        // If application does not exist yet, initialize a draft application so documents can be viewed/prepared
        if (! $application) {
            $application = Application::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'application_number' => 'UINSSC-'.date('Y').'-'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
                    'full_name' => $user->name,
                    'status' => 'draft',
                    'academic_period_id' => $activePeriod?->id,
                ]
            );
        }

        if ($activePeriod && $activePeriod->activeRequirements()->exists()) {
            $requirements = $activePeriod->activeRequirements;
            $requiredDocs = $requirements->pluck('title', 'code')->toArray();
        } else {
            $requirements = Requirement::active()->get();
            $requiredDocs = Requirement::getDocMap();
        }

        $uploadedDocs = $application->documents->keyBy('document_type');

        return view('mahasiswa.application.documents', compact('application', 'requirements', 'requiredDocs', 'uploadedDocs', 'activePeriod'));
    }

    /**
     * Upload an individual document with strict MIME validation, sanitized filenames, and private storage.
     */
    public function uploadDocument(UploadDocumentRequest $request): RedirectResponse
    {
        $user = $request->user();
        $application = Application::where('user_id', $user->id)->latest()->first();

        if (! $application) {
            return redirect()->route('mahasiswa.profile')->with('error', 'Silakan lengkapi biodata pendaftaran terlebih dahulu.');
        }

        if ($application->status === 'accepted') {
            return back()->with('error', 'Application is finalized. Document changes are locked.');
        }

        $docType = $request->string('document_type')->toString();
        $isScholarshipDoc = str_starts_with($docType, 'scholarship_');
        $requirement = Requirement::where('code', $docType)->first();
        $file = $request->file('document_file');

        try {
            // Delete previous file from storage if updating
            $existingDoc = ApplicationDocument::where('application_id', $application->id)
                ->where('document_type', $docType)
                ->first();

            if ($existingDoc?->file_path) {
                if (Storage::disk('local')->exists($existingDoc->file_path)) {
                    Storage::disk('local')->delete($existingDoc->file_path);
                }
                if (Storage::disk('public')->exists($existingDoc->file_path)) {
                    Storage::disk('public')->delete($existingDoc->file_path);
                }
            }

            // Secure sanitization: unguessable randomized filename
            $sanitizedName = $request->getSanitizedFilename($docType);

            // Store into private storage root:
            // - Scholarship custom docs: storage/app/private/scholarship_documents/{app_id}
            // - Standard admission docs: storage/app/private/admission_documents/{app_id}
            $targetSubfolder = $isScholarshipDoc
                ? 'scholarship_documents/'.$application->id
                : 'admission_documents/'.$application->id;

            $path = $file->storeAs($targetSubfolder, $sanitizedName, 'local');

            ApplicationDocument::updateOrCreate(
                [
                    'application_id' => $application->id,
                    'document_type' => $docType,
                ],
                [
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'file_size' => (int) round($file->getSize() / 1024),
                    'status' => 'pending',
                    'verification_status' => 'pending',
                    'is_verified' => false,
                    'admin_note' => null,
                    'admin_feedback' => null,
                ]
            );
        } catch (\Throwable $e) {
            Log::error('Upload document error: '.$e->getMessage());
            return back()->with('error', 'Failed to store uploaded file. Please try again.');
        }

        if (str_starts_with($docType, 'scholarship_')) {
            $docTitle = ucwords(str_replace(['scholarship_', '_'], ['', ' '], $docType)) . ' (Scholarship Requirement)';
        } else {
            $docTitle = $requirement?->title ?? ($application::REQUIRED_DOCUMENTS[$docType] ?? $docType);
        }

        return back()->with('success', 'Document "'.$docTitle.'" has been uploaded successfully.');
    }

    /**
     * Final submission of the application with server-side date validation and error logging.
     */
    public function submitApplication(Request $request): RedirectResponse
    {
        $user = $request->user();
        $application = $user->application;

        if (! $application) {
            return redirect()->route('mahasiswa.profile')->with('error', 'Lengkapi biodata terlebih dahulu.');
        }

        if (empty($application->study_program_id) || empty($application->passport_number)) {
            return redirect()->route('mahasiswa.profile')->with('error', 'Biodata diri belum lengkap. Harap isi semua kolom wajib.');
        }

        // Enforce 1 submission rule per period
        if ($application->status !== 'draft') {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Anda telah mengirimkan pendaftaran untuk periode ini. Setiap pendaftar hanya diizinkan mendaftar 1 kali per periode pendaftaran.');
        }

        $activePeriod = $application->academicPeriod ?? AcademicPeriod::active()->first();

        // Server-side registration window validation
        if ($activePeriod && ! $activePeriod->isRegistrationOpen()) {
            $msg = ($activePeriod->registration_status === 'upcoming')
                ? 'Pendaftaran belum dibuka. Periode akan dibuka pada '.($activePeriod->start_date ? $activePeriod->start_date->translatedFormat('d F Y') : '-').'.'
                : 'Mohon maaf, pendaftaran mahasiswa internasional untuk periode ini telah resmi ditutup.';

            return redirect()->route('mahasiswa.dashboard')->with('error', $msg);
        }

        if ($activePeriod && $activePeriod->activeRequirements()->exists()) {
            $mandatoryCodes = $activePeriod->activeRequirements()
                ->wherePivot('is_mandatory', true)
                ->pluck('code')
                ->toArray();
        } else {
            $mandatoryCodes = Requirement::active()->where('is_mandatory', true)->pluck('code')->toArray();
        }

        // Tambahkan dokumen wajib beasiswa jika memilih skema beasiswa
        if ($application->scholarship_id && $application->scholarship) {
            foreach ($application->scholarship->parsed_requirements as $addReq) {
                $mandatoryCodes[] = 'scholarship_' . Str::slug($addReq, '_');
            }
        }

        $uploadedCodes = $application->documents()->pluck('document_type')->toArray();

        if (! empty($mandatoryCodes)) {
            $missingMandatory = array_diff($mandatoryCodes, $uploadedCodes);
            if (! empty($missingMandatory)) {
                $missingNames = Requirement::whereIn('code', $missingMandatory)->pluck('title')->implode(', ');

                return redirect()->route('mahasiswa.documents')
                    ->with('error', 'Harap lengkapi dokumen wajib berikut sebelum mengirimkan pendaftaran: '.$missingNames);
            }
        } elseif ($application->documents()->count() < 1) {
            return redirect()->route('mahasiswa.documents')
                ->with('error', 'Harap unggah minimal dokumen persyaratan sebelum mengirimkan pendaftaran.');
        }

        $application->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // Send submission confirmation email wrapped in try-catch with error logging
        if ($user->email) {
            try {
                Mail::to($user->email)->send(
                    new ApplicationSubmittedMail($application)
                );
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email konfirmasi pendaftaran mahasiswa: '.$e->getMessage(), [
                    'application_id' => $application->id,
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
            }
        }

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Pendaftaran Anda telah berhasil dikirim! Tim KUI UINSSC akan memverifikasi berkas Anda.');
    }

    /**
     * Store new application or validate intake window before submission.
     */
    public function store(Request $request): RedirectResponse
    {
        $activePeriod = AcademicPeriod::active()->first();

        if ($activePeriod && ! $activePeriod->isRegistrationOpen()) {
            $msg = ($activePeriod->registration_status === 'upcoming')
                ? 'Pendaftaran belum dibuka. Periode akan dibuka pada '.($activePeriod->start_date ? $activePeriod->start_date->translatedFormat('d F Y') : '-').'.'
                : 'Mohon maaf, pendaftaran mahasiswa internasional untuk periode ini telah resmi ditutup.';

            return redirect()->route('mahasiswa.dashboard')->with('error', $msg);
        }

        return redirect()->route('mahasiswa.profile');
    }
}
