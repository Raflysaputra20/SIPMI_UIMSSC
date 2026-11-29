<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\QuotaExceededException;
use App\Http\Controllers\Controller;
use App\Mail\AdmissionAnnouncementMail;
use App\Mail\DocumentRejectedMail;
use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Requirement;
use App\Models\StudyProgram;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications scoped by academic period with pipeline stages and filters.
     */
    public function index(Request $request, $period = null): View
    {
        $allPeriods = AcademicPeriod::orderBy('is_active', 'desc')->orderBy('start_date', 'desc')->get();

        $selectedPeriodId = $period 
            ?? $request->input('period_id') 
            ?? $request->input('academic_period_id') 
            ?? $request->input('period');

        if ($selectedPeriodId === 'all') {
            $currentPeriod = null;
        } elseif ($selectedPeriodId) {
            $currentPeriod = AcademicPeriod::find($selectedPeriodId);
        } else {
            $currentPeriod = AcademicPeriod::where('is_active', true)->first() ?? $allPeriods->first();
        }

        $query = Application::with(['user', 'studyProgram', 'documents', 'academicPeriod'])
            ->withCount(['documents as verified_documents_count' => function ($q) {
                $q->where('is_verified', true)
                  ->orWhere('verification_status', 'approved');
            }])
            ->latest();

        if ($currentPeriod) {
            $query->where('academic_period_id', $currentPeriod->id);
            $baseQuery = Application::where('academic_period_id', $currentPeriod->id);
        } else {
            $baseQuery = Application::query();
        }

        // Live Pipeline Selection Stage Counters per Periode
        $stats = [
            'total' => (clone $baseQuery)->count(),
            'submitted' => (clone $baseQuery)->where('status', 'submitted')->count(),
            'under_review' => (clone $baseQuery)->whereIn('status', ['under_review', 'action_required'])->count(),
            'action_required' => (clone $baseQuery)->where('status', 'action_required')->count(),
            'interview_scheduled' => (clone $baseQuery)->where('status', 'interview_scheduled')->count(),
            'accepted' => (clone $baseQuery)->where('status', 'accepted')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
        ];

        // Search by name, passport, application number, or user email
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('passport_number', 'like', "%{$search}%")
                    ->orWhere('application_number', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('email', 'like', "%{$search}%"));
            });
        }

        // Filter by Pipeline / Status Stage
        if ($request->filled('status')) {
            $statusVal = $request->string('status')->toString();
            if ($statusVal === 'under_review') {
                $query->whereIn('status', ['under_review', 'action_required']);
            } else {
                $query->where('status', $statusVal);
            }
        }

        // Filter by Country
        if ($request->filled('country')) {
            $query->where('country_of_origin', $request->string('country')->toString());
        }

        // Filter by Study Program
        if ($request->filled('study_program_id')) {
            $query->where('study_program_id', $request->input('study_program_id'));
        }

        $applications = $query->paginate(15)->withQueryString();

        $studyPrograms = ($currentPeriod && $currentPeriod->openStudyPrograms()->exists())
            ? $currentPeriod->openStudyPrograms
            : StudyProgram::active()->get();

        $countryQuery = Application::query();
        if ($currentPeriod) {
            $countryQuery->where('academic_period_id', $currentPeriod->id);
        }
        $countryQuery->whereNotNull('country_of_origin')
            ->where('country_of_origin', '!=', '');

        if (\Illuminate\Support\Facades\DB::connection()->getDriverName() === 'mysql') {
            $countryQuery->whereRaw("country_of_origin REGEXP '^[a-zA-Z .-]+$'");
        }

        $countries = $countryQuery->distinct()
            ->orderBy('country_of_origin')
            ->pluck('country_of_origin')
            ->filter(fn ($country) => preg_match('/^[a-zA-Z\s\.\-\'\(\)]+$/', trim($country)) && !is_numeric($country))
            ->values();

        $counts = $stats;

        return view('admin.applications.index', compact(
            'applications',
            'stats',
            'counts',
            'studyPrograms',
            'countries',
            'currentPeriod',
            'allPeriods'
        ));
    }

    /**
     * Display applicant details, uploaded documents, quota info, and review actions.
     */
    public function show(Request $request, $periodOrId, $applicationId = null): View
    {
        $id = $applicationId ? (int) $applicationId : (int) $periodOrId;
        $application = Application::with(['user', 'studyProgram', 'documents', 'academicPeriod'])->findOrFail($id);
        $period = $application->academicPeriod ?? AcademicPeriod::find($periodOrId) ?? AcademicPeriod::current();
        $requirements = Requirement::active()->get();
        $requiredDocs = Requirement::getDocMap();
        $uploadedDocs = $application->documents->keyBy('document_type');

        // Real-time Quota Calculation for this study program in this intake period
        $programQuota = 0;
        $acceptedCount = 0;
        $remainingQuota = 0;

        if ($period && $application->studyProgram) {
            $pivot = $period->studyPrograms()->where('study_programs.id', $application->study_program_id)->first();
            $programQuota = $pivot?->pivot?->quota ?? $application->studyProgram->quota ?? 0;
            $acceptedCount = Application::where('academic_period_id', $period->id)
                ->where('study_program_id', $application->study_program_id)
                ->where('status', 'accepted')
                ->count();
            $remainingQuota = max(0, $programQuota - $acceptedCount);
        }

        return view('admin.applications.show', compact(
            'application',
            'period',
            'requirements',
            'requiredDocs',
            'uploadedDocs',
            'programQuota',
            'acceptedCount',
            'remainingQuota'
        ));
    }

    /**
     * Verify / Review a specific applicant document (Approve or Reject with mandatory revision notes).
     */
    public function verifyDocument(Request $request, int $id, int $documentId): RedirectResponse
    {
        $application = Application::findOrFail($id);
        $document = ApplicationDocument::where('application_id', $application->id)->findOrFail($documentId);

        $validated = $request->validate([
            'verification_status' => ['required', Rule::in(['approved', 'rejected', 'pending'])],
            'admin_note' => [
                Rule::requiredIf($request->input('verification_status') === 'rejected'),
                'nullable',
                'string',
                'max:500'
            ],
        ], [
            'admin_note.required' => 'Catatan revisi wajib diisi agar mahasiswa mengetahui bagian yang perlu diperbaiki.',
        ]);

        $document->update([
            'verification_status' => $validated['verification_status'],
            'is_verified' => $validated['verification_status'] === 'approved',
            'admin_note' => $validated['admin_note'] ?? null,
        ]);

        // If documents are being reviewed, automatically update application status if still 'submitted'
        if ($application->status === 'submitted') {
            $application->update(['status' => 'under_review']);
        }

        // Trigger rejection email if document is rejected
        if ($validated['verification_status'] === 'rejected' && $application->user?->email) {
            try {
                Mail::to($application->user->email)->send(
                    new DocumentRejectedMail($application, $document, $validated['admin_note'] ?? 'Dokumen belum memenuhi kriteria persyaratan.')
                );
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email penolakan dokumen: '.$e->getMessage(), [
                    'application_id' => $application->id,
                    'document_id' => $document->id,
                ]);
            }
        }

        $message = $validated['verification_status'] === 'approved'
            ? 'Dokumen "'.$document->documentName().'" berhasil diverifikasi (Valid).'
            : 'Dokumen "'.$document->documentName().'" ditandai Minta Revisi. Email instruksi telah dikirim ke mahasiswa.';

        return back()->with('success', $message);
    }

    /**
     * Update overall application status with DB transaction, pessimistic locking, and safe error handling.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $application = Application::findOrFail($id);
        $previousStatus = $application->status;

        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'submitted', 'under_review', 'interview_scheduled', 'accepted', 'rejected'])],
            'scholarship_scheme' => ['nullable', 'string', 'max:150'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
            'interview_date' => ['nullable', 'date'],
            'interview_link' => ['nullable', 'string', 'max:255'],
            'override_quota' => ['nullable', 'boolean'],
        ]);

        $emailWarning = null;

        try {
            DB::transaction(function () use ($application, $validated, $previousStatus, $request) {
                // 1. Pessimistic Locking on Study Program Quota in Academic Period
                if ($validated['status'] === 'accepted') {
                    $period = $application->academicPeriod ?? AcademicPeriod::active()->first();
                    $studyProgram = $application->studyProgram;

                    if ($period && $studyProgram) {
                        // Lock the pivot row for update
                        $pivot = DB::table('academic_period_study_program')
                            ->where('academic_period_id', $period->id)
                            ->where('study_program_id', $studyProgram->id)
                            ->lockForUpdate()
                            ->first();

                        $quota = $pivot ? (int) $pivot->quota : (int) ($studyProgram->quota ?? 0);

                        if ($quota > 0) {
                            // Count current accepted applicants with pessimistic lock
                            $acceptedCount = Application::where('academic_period_id', $period->id)
                                ->where('study_program_id', $studyProgram->id)
                                ->where('status', 'accepted')
                                ->where('id', '!=', $application->id)
                                ->lockForUpdate()
                                ->count();

                            if ($acceptedCount >= $quota && ! $request->boolean('override_quota')) {
                                throw new QuotaExceededException(
                                    "Gagal menyetujui pendaftar. Alokasi kuota untuk Program Studi {$studyProgram->name} pada periode terkait telah terpenuhi."
                                );
                            }
                        }
                    }
                }

                $application->update([
                    'status' => $validated['status'],
                    'scholarship_scheme' => $validated['scholarship_scheme'] ?? $application->scholarship_scheme ?? 'Self-Funded / Regular International',
                    'admin_notes' => $validated['admin_notes'] ?? null,
                    'interview_date' => $validated['interview_date'] ?? null,
                    'interview_link' => $validated['interview_link'] ?? null,
                    'verified_at' => in_array($validated['status'], ['accepted', 'rejected']) ? now() : $application->verified_at,
                ]);

                if ($validated['status'] === 'accepted') {
                    $application->ensureLoaDetails();
                }
            });
        } catch (QuotaExceededException $e) {
            return back()
                ->with('error', $e->getMessage())
                ->with('quota_full', true)
                ->withInput();
        } catch (\Throwable $e) {
            Log::error('Gagal memperbarui status pendaftar: '.$e->getMessage(), [
                'application_id' => $application->id,
                'target_status' => $validated['status'],
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Terjadi kesalahan sistem saat memperbarui status pendaftar: '.$e->getMessage());
        }

        // 2. Integrated Error Handling & Logging for email notification
        if (in_array($validated['status'], ['accepted', 'rejected']) && $previousStatus !== $validated['status'] && $application->user?->email) {
            try {
                Mail::to($application->user->email)->send(
                    new AdmissionAnnouncementMail($application)
                );
            } catch (\Throwable $mailError) {
                Log::error('Pengiriman email pengumuman admisi gagal: '.$mailError->getMessage(), [
                    'application_id' => $application->id,
                    'recipient' => $application->user->email,
                    'status' => $validated['status'],
                ]);
                $emailWarning = 'Status berhasil diubah, namun email gagal terkirim.';
            }
        }

        $statusLabels = [
            'submitted' => 'Berkas Masuk',
            'under_review' => 'Dalam Tinjauan / Revisi',
            'interview_scheduled' => 'Lolos Administrasi (Tahap Wawancara/Ujian)',
            'accepted' => 'Diterima (Accepted - LoA Diterbitkan)',
            'rejected' => 'Belum Lolos (Ditolak)',
        ];

        $successMsg = 'Keputusan admisi berhasil disimpan: '.($statusLabels[$application->status] ?? strtoupper($application->status));

        if ($emailWarning) {
            return back()->with('success', $successMsg)->with('warning', $emailWarning);
        }

        return back()->with('success', $successMsg);
    }

    /**
     * Upload official Letter of Acceptance (LoA) for accepted student in private storage.
     */
    public function uploadLoa(Request $request, int $id): RedirectResponse
    {
        $application = Application::findOrFail($id);

        $request->validate([
            'loa_file' => ['required', 'file', 'mimes:pdf', 'max:4096'],
        ], [
            'loa_file.required' => 'File Letter of Acceptance (LoA) wajib dipilih.',
            'loa_file.mimes' => 'File LoA harus berupa PDF.',
        ]);

        $file = $request->file('loa_file');
        $filename = 'LoA_'.$application->application_number.'_'.Str::random(16).'.pdf';
        $path = $file->storeAs('admission_documents/'.$application->id, $filename, 'local');

        $application->update([
            'loa_file_path' => $path,
            'status' => 'accepted',
            'verified_at' => now(),
        ]);
        $application->ensureLoaDetails();

        return back()->with('success', 'Letter of Acceptance (LoA) resmi berhasil diunggah. Mahasiswa kini dapat mengunduhnya.');
    }

    /**
     * Download generated LoA PDF for admin review with error logging.
     */
    public function downloadLoa(int $id): Response|RedirectResponse
    {
        try {
            $application = Application::findOrFail($id);
            $application->ensureLoaDetails();
            $period = $application->academicPeriod ?? AcademicPeriod::active()->first();
            $qrCodeDataUri = QrCodeService::generateDataUri(route('public.loa.verify', $application->loa_hash));

            $pdf = Pdf::loadView('pdf.loa', compact('application', 'period', 'qrCodeDataUri'))
                ->setPaper('a4', 'portrait');

            return $pdf->download('Letter_of_Acceptance_'.$application->application_number.'.pdf');
        } catch (\Throwable $e) {
            Log::error('Gagal men-generate PDF LoA: '.$e->getMessage(), [
                'application_id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Gagal memproses pembuatan dokumen PDF LoA: '.$e->getMessage());
        }
    }

    /**
     * Streamed export of applicants filtered by academic period to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $periodId = $request->query('academic_period_id') ?? $request->query('period');
        $period = ($periodId && $periodId !== 'all') ? AcademicPeriod::find($periodId) : null;

        $fileName = 'Pendaftar_Internasional_'.($period ? Str::slug($period->name) : 'Semua_Periode').'_'.date('Ymd_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($periodId) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel

            // 13 Standardized Columns
            fputcsv($handle, [
                'No',
                'Nomor Registrasi',
                'Tanggal Daftar',
                'Nama Lengkap',
                'Email',
                'Nomor Telepon/WA',
                'Nomor Paspor',
                'Negara Asal',
                'Program Studi Pilihan',
                'Jenjang',
                'Status Admisi',
                'Total Berkas Terverifikasi',
                'Tanggal Verifikasi Terakhir',
            ]);

            $query = Application::with(['user', 'studyProgram', 'documents'])
                ->when($periodId && $periodId !== 'all', fn ($q) => $q->where('academic_period_id', $periodId))
                ->orderBy('id', 'desc');

            $rowNumber = 1;
            $query->chunk(150, function ($applications) use ($handle, &$rowNumber) {
                foreach ($applications as $app) {
                    $verifiedDocs = $app->documents->where('verification_status', 'verified')->count()
                        ?: $app->documents->where('is_verified', true)->count();
                    $totalDocs = $app->documents->count();

                    fputcsv($handle, [
                        $rowNumber++,
                        $app->application_number ?? ('UINSSC-'.date('Y').'-'.str_pad((string) $app->id, 4, '0', STR_PAD_LEFT)),
                        $app->submitted_at ? $app->submitted_at->format('d/m/Y H:i') : ($app->created_at ? $app->created_at->format('d/m/Y H:i') : '-'),
                        $app->full_name,
                        $app->user?->email ?? '-',
                        $app->phone_number ?? '-',
                        $app->passport_number ?? '-',
                        $app->country_of_origin ?? '-',
                        $app->studyProgram?->name ?? '-',
                        $app->degree_level ?? '-',
                        strtoupper($app->status ?? 'submitted'),
                        $verifiedDocs.' / '.$totalDocs.' Berkas',
                        $app->verified_at ? $app->verified_at->format('d/m/Y H:i') : '-',
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
