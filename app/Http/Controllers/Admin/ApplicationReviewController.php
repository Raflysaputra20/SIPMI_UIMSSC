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
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationReviewController extends Controller
{
    /**
     * a. review($id):
     * Ambil data pendaftar (Application) beserta relasi: user, academicPeriod, studyProgram, dan documents.requirement.
     * Hitung statistik berkas: total dokumen, jumlah verified, jumlah rejected, jumlah pending.
     * Return view admin.applications.review.
     */
    public function review(int $id): View
    {
        $application = Application::with([
            'user',
            'academicPeriod',
            'studyProgram',
            'scholarship',
            'documents.requirement'
        ])->findOrFail($id);

        $period = $application->academicPeriod ?? AcademicPeriod::active()->first();

        // Peta Persyaratan Dokumen
        $requiredDocs = Requirement::getDocMap();
        $requirements = Requirement::active()->get();

        // Tambahkan berkas persyaratan khusus beasiswa jika mahasiswa mendaftar beasiswa
        if ($application->scholarship_id && $application->scholarship) {
            $extraSchDocs = ! empty($application->scholarship->required_documents)
                ? $application->scholarship->required_documents
                : $application->scholarship->parsed_requirements;

            foreach ($extraSchDocs as $addReq) {
                $code = 'scholarship_' . Str::slug($addReq, '_');
                $requiredDocs[$code] = $addReq;
            }
        }

        $uploadedDocs = $application->documents->keyBy('document_type');

        // Statistik Dokumen Real-Time
        $totalRequirements = count($requiredDocs);
        $verifiedCount = $application->documents->filter(function ($doc) {
            return in_array($doc->status, ['verified', 'approved']) 
                || in_array($doc->verification_status, ['approved', 'verified']) 
                || $doc->is_verified;
        })->count();

        $rejectedCount = $application->documents->filter(function ($doc) {
            return $doc->status === 'rejected' || $doc->verification_status === 'rejected';
        })->count();

        $pendingCount = max(0, $totalRequirements - $verifiedCount - $rejectedCount);

        // Kalkulasi Kuota Prodi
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

        // Tentukan tahapan seleksi aktif (1: Verifikasi Berkas, 2: Penjadwalan Wawancara, 3: Penilaian Wawancara, 4: Keputusan Akhir)
        $hasInterviewSchedule = ! empty($application->interview_date);
        $hasInterviewEvaluation = ! is_null($application->interview_academic_score) || ! is_null($application->interview_language_score);

        $currentStage = 1;
        if (in_array($application->status, ['accepted', 'rejected'])) {
            $currentStage = 4;
        } elseif ($application->status === 'interview_scheduled') {
            $currentStage = $hasInterviewEvaluation ? 4 : 3;
        } elseif ($application->status === 'passed_document_screening' || ($verifiedCount >= $totalRequirements && ! in_array($application->status, ['action_required']))) {
            $currentStage = $hasInterviewSchedule ? ($hasInterviewEvaluation ? 4 : 3) : 2;
        }

        $scholarships = \App\Models\Scholarship::all();

        return view('admin.applications.review', compact(
            'application',
            'period',
            'scholarships',
            'requiredDocs',
            'requirements',
            'uploadedDocs',
            'programQuota',
            'acceptedCount',
            'remainingQuota',
            'totalRequirements',
            'verifiedCount',
            'rejectedCount',
            'pendingCount',
            'currentStage',
            'hasInterviewSchedule',
            'hasInterviewEvaluation'
        ));
    }

    /**
     * Keputusan Kelulusan Beasiswa secara Independen dari Penerimaan Akademik.
     * Status kelulusan beasiswa (granted) hanya dapat diputuskan jika seluruh berkas admisi dan berkas beasiswa telah berstatus Valid.
     */
    public function decideScholarship(Request $request, int $id): RedirectResponse
    {
        $application = Application::with(['documents', 'scholarship'])->findOrFail($id);

        $validated = $request->validate([
            'scholarship_status' => ['required', Rule::in(['none', 'proposed', 'granted', 'rejected'])],
            'scholarship_id' => ['nullable', 'exists:scholarships,id'],
        ]);

        $sch = null;
        $targetSchId = $validated['scholarship_id'] ?? $application->scholarship_id;
        if (! empty($targetSchId)) {
            $sch = \App\Models\Scholarship::find($targetSchId);
        }

        // Validasi: Status 'granted' hanya diizinkan jika seluruh dokumen admisi & berkas khusus beasiswa telah diverifikasi (Valid)
        if ($validated['scholarship_status'] === 'granted') {
            $requiredDocs = Requirement::getDocMap();
            if ($sch) {
                $extraSchDocs = ! empty($sch->required_documents) ? $sch->required_documents : $sch->parsed_requirements;
                foreach ($extraSchDocs as $addReq) {
                    $code = 'scholarship_' . Str::slug($addReq, '_');
                    $requiredDocs[$code] = $addReq;
                }
            }

            $uploadedDocs = $application->documents->keyBy('document_type');
            $unverified = [];
            foreach ($requiredDocs as $docCode => $docTitle) {
                $doc = $uploadedDocs->get($docCode);
                $isValid = $doc && ($doc->is_verified || in_array($doc->verification_status, ['approved', 'verified']));
                if (! $isValid) {
                    $unverified[] = $docTitle;
                }
            }

            if (! empty($unverified)) {
                $countUnverified = count($unverified);
                return back()->with('error', "Keputusan beasiswa tidak dapat disetujui (Granted): Masih terdapat {$countUnverified} dokumen (termasuk berkas khusus beasiswa) yang belum berstatus Valid/Terverifikasi. Mohon verifikasi seluruh berkas terlebih dahulu.");
            }
        }

        $application->update([
            'scholarship_id' => $validated['scholarship_id'] ?? $application->scholarship_id,
            'scholarship_status' => $validated['scholarship_status'],
            'scholarship_scheme' => $sch ? $sch->name : $application->scholarship_scheme,
        ]);

        $statusLabels = [
            'granted' => 'Disetujui (Granted)',
            'rejected' => 'Ditolak (Rejected)',
            'proposed' => 'Diajukan (Proposed)',
            'none' => 'Tanpa Beasiswa (None / Self-Funded)',
        ];

        return back()->with('success', 'Keputusan beasiswa mahasiswa berhasil diperbarui menjadi: ' . ($statusLabels[$validated['scholarship_status']] ?? $validated['scholarship_status']));
    }

    /**
     * b. verifyDocument(Request $request, $documentId):
     * Validasi input: status ('verified' atau 'rejected'), feedback (wajib jika rejected).
     * Update baris dokumen terkait:
     * - Jika 'verified': simpan status, set verified_at = now(), kosongkan admin_feedback.
     * - Jika 'rejected': simpan status, isi admin_feedback = $request->feedback.
     * Update status pendaftar: jika ada minimal 1 dokumen 'rejected', set status = 'action_required'.
     */
    public function verifyDocument(Request $request, int $documentId): JsonResponse|RedirectResponse
    {
        $document = ApplicationDocument::with('application.user')->findOrFail($documentId);
        $application = $document->application;

        $validated = $request->validate([
            'status' => ['nullable', Rule::in(['verified', 'approved', 'rejected', 'pending'])],
            'verification_status' => ['nullable', Rule::in(['verified', 'approved', 'rejected', 'pending'])],
            'feedback' => ['nullable', 'string', 'max:1000'],
            'admin_feedback' => ['nullable', 'string', 'max:1000'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $statusInput = strtolower($validated['status'] ?? $validated['verification_status'] ?? 'verified');
        $isVerified = in_array($statusInput, ['verified', 'approved']);
        $normalizedStatus = $isVerified ? 'verified' : ($statusInput === 'rejected' ? 'rejected' : 'pending');

        $feedback = $validated['feedback'] ?? $validated['admin_feedback'] ?? $validated['admin_note'] ?? null;

        // Feedback wajib jika ditolak/minta revisi
        if ($normalizedStatus === 'rejected' && empty($feedback)) {
            $errorMessage = 'Catatan alasan penolakan atau instruksi revisi wajib diisi.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errorMessage], 422);
            }
            return back()->with('error', $errorMessage);
        }

        // Simpan pembaruan status dokumen
        if ($isVerified) {
            $document->update([
                'status' => 'verified',
                'verification_status' => 'approved',
                'is_verified' => true,
                'verified_at' => now(),
                'admin_feedback' => null,
                'admin_note' => null,
            ]);
        } elseif ($normalizedStatus === 'rejected') {
            $document->update([
                'status' => 'rejected',
                'verification_status' => 'rejected',
                'is_verified' => false,
                'verified_at' => null,
                'admin_feedback' => $feedback,
                'admin_note' => $feedback,
            ]);
        } else {
            $document->update([
                'status' => 'pending',
                'verification_status' => 'pending',
                'is_verified' => false,
                'verified_at' => null,
            ]);
        }

        // Cek apakah ada minimal 1 dokumen yang 'rejected'
        $hasRejectedDocs = $application->documents()
            ->where('verification_status', 'rejected')
            ->exists();

        $freshDocs = $application->documents()->get();
        $totalRequirements = count(Requirement::getDocMap());
        $verifiedCount = $freshDocs->filter(function ($doc) {
            return in_array($doc->status, ['verified', 'approved']) 
                || in_array($doc->verification_status, ['approved', 'verified']) 
                || $doc->is_verified;
        })->count();

        if ($hasRejectedDocs) {
            try {
                $application->update(['status' => 'action_required']);
            } catch (\Throwable $e) {
                $application->update(['status' => 'under_review']);
            }
        } elseif ($verifiedCount >= $totalRequirements && in_array($application->status, ['submitted', 'under_review', 'action_required', 'draft'])) {
            try {
                $application->update(['status' => 'passed_document_screening']);
            } catch (\Throwable $e) {
                $application->update(['status' => 'under_review']);
            }
        } elseif ($application->status === 'submitted' || $application->status === 'action_required') {
            $application->update(['status' => 'under_review']);
        }

        // Kirim email pemberitahuan ke pendaftar jika ada berkas yang ditolak
        if ($normalizedStatus === 'rejected' && $application->user?->email) {
            try {
                Mail::to($application->user->email)->send(
                    new DocumentRejectedMail($application, $document, $feedback ?? 'Dokumen belum memenuhi kriteria persyaratan admisi.')
                );
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email penolakan dokumen: '.$e->getMessage());
            }
        }

        $docName = $document->documentName();
        $message = $isVerified
            ? "Dokumen \"{$docName}\" berhasil diverifikasi (Valid)."
            : "Dokumen \"{$docName}\" ditandai Minta Revisi. Status pendaftar diperbarui menjadi Action Required.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $normalizedStatus,
                'is_verified' => $isVerified,
                'application_status' => $application->fresh()->status,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Setujui / Verifikasi seluruh dokumen yang telah diunggah sekaligus (Accept All).
     */
    public function verifyAllDocuments(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $application = Application::with('documents')->findOrFail($id);

        $uploadedDocs = $application->documents;

        if ($uploadedDocs->isEmpty()) {
            $msg = 'Belum ada dokumen yang diunggah oleh pendaftar ini untuk diverifikasi.';
            return $request->wantsJson() ? response()->json(['success' => false, 'message' => $msg], 400) : back()->with('error', $msg);
        }

        foreach ($uploadedDocs as $doc) {
            $doc->update([
                'status' => 'verified',
                'verification_status' => 'approved',
                'is_verified' => true,
                'verified_at' => now(),
                'admin_feedback' => null,
                'admin_note' => null,
            ]);
        }

        $count = $uploadedDocs->count();
        $totalRequirements = count(Requirement::getDocMap());

        // Jika ke-10 berkas telah lengkap dan disetujui, pendaftar resmi lolos screening administrasi
        if ($count >= $totalRequirements && in_array($application->status, ['submitted', 'action_required', 'under_review', 'draft'])) {
            try {
                $application->update(['status' => 'passed_document_screening']);
            } catch (\Throwable $e) {
                $application->update(['status' => 'under_review']);
            }
        } elseif (in_array($application->status, ['submitted', 'action_required', 'draft'])) {
            $application->update(['status' => 'under_review']);
        }

        $message = "Berhasil menyetujui seluruh berkas ({$count} dokumen) sekaligus. Dokumen kini berstatus Terverifikasi (Valid).";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'verified_count' => $count,
                'application_status' => $application->fresh()->status,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Tahap 2: Jadwalkan wawancara daring untuk pendaftar yang lolos administrasi.
     */
    public function scheduleInterview(Request $request, int $id): RedirectResponse
    {
        $application = Application::with('user')->findOrFail($id);

        $validated = $request->validate([
            'interview_date' => ['required', 'date'],
            'interview_platform' => ['required', 'string', 'max:50'],
            'interview_link' => ['required', 'string', 'max:500'],
            'interview_interviewer' => ['required', 'string', 'max:255'],
            'interview_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'interview_date.required' => 'Tanggal dan jam wawancara wajib ditentukan.',
            'interview_platform.required' => 'Platform media wawancara (Zoom/Meet/dll) wajib dipilih.',
            'interview_link.required' => 'Tautan / URL meeting wawancara wajib diisi.',
            'interview_interviewer.required' => 'Nama pewawancara / dosen penguji wajib diisi.',
        ]);

        $validated['status'] = 'interview_scheduled';

        // Filter atribut secara aman agar hanya kolom yang benar-benar ada di tabel yang dimasukkan ke query UPDATE
        $updatableData = [];
        foreach ($validated as $key => $val) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('applications', $key)) {
                $updatableData[$key] = $val;
            } elseif ($key === 'interview_notes' && \Illuminate\Support\Facades\Schema::hasColumn('applications', 'admin_notes')) {
                $updatableData['admin_notes'] = $val;
            }
        }

        try {
            $application->update($updatableData);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('scheduleInterview fallback: ' . $e->getMessage());
            // Fallback dengan kolom bawaan standar
            $safeData = [
                'status' => 'interview_scheduled',
            ];
            if (\Illuminate\Support\Facades\Schema::hasColumn('applications', 'interview_date')) {
                $safeData['interview_date'] = $validated['interview_date'];
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('applications', 'interview_link')) {
                $safeData['interview_link'] = $validated['interview_link'];
            }
            $application->update($safeData);
        }

        return back()->with('success', 'Jadwal wawancara berhasil ditetapkan! Status pendaftar diperbarui menjadi Interview Scheduled dan undangan telah tampil di portal mahasiswa.');
    }

    /**
     * Tahap 3: Simpan evaluasi dan penilaian hasil wawancara pendaftar.
     */
    public function submitInterviewEvaluation(Request $request, int $id): RedirectResponse
    {
        $application = Application::findOrFail($id);

        $validated = $request->validate([
            'interview_language_score' => ['required', 'integer', 'min:0', 'max:100'],
            'interview_academic_score' => ['required', 'integer', 'min:0', 'max:100'],
            'interview_recommendation' => ['required', 'string', 'max:50'],
            'interview_notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'interview_language_score.required' => 'Nilai kemampuan bahasa wajib diisi (skala 0-100).',
            'interview_academic_score.required' => 'Nilai kesiapan akademik & motivasi wajib diisi (skala 0-100).',
            'interview_recommendation.required' => 'Rekomendasi penguji wajib dipilih.',
        ]);

        $updatableData = [];
        foreach ($validated as $key => $val) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('applications', $key)) {
                $updatableData[$key] = $val;
            } elseif ($key === 'interview_notes' && \Illuminate\Support\Facades\Schema::hasColumn('applications', 'admin_notes')) {
                $updatableData['admin_notes'] = $val;
            }
        }

        try {
            if (! empty($updatableData)) {
                $application->update($updatableData);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('submitInterviewEvaluation fallback: ' . $e->getMessage());
        }

        return back()->with('success', 'Hasil penilaian wawancara berhasil disimpan! Silakan lanjutkan ke Tahap 4 (Keputusan Final & Penerbitan LoA).');
    }

    /**
     * Tahap 4: Alias method untuk finalizeDecision.
     */
    public function finalizeDecision(Request $request, int $id): RedirectResponse
    {
        return $this->decideAdmission($request, $id);
    }

    /**
     * c. decideAdmission(Request $request, $id):
     * Validasi input: decision ('accepted' atau 'rejected'), notes (opsional/alasan).
     * Jika 'accepted':
     * - Pastikan seluruh dokumen wajib sudah berstatus 'verified'.
     * - DB::transaction() dengan pessimistic locking kuota prodi periode terkait.
     * - Jika kuota cukup, set status = 'accepted' dan generate loa_token = Str::random(40).
     * Jika 'rejected': set status = 'rejected' dan simpan alasan penolakan.
     */
    public function decideAdmission(Request $request, int $id): RedirectResponse
    {
        $application = Application::with(['documents', 'studyProgram', 'academicPeriod', 'user'])->findOrFail($id);
        $previousStatus = $application->status;

        $validated = $request->validate([
            'decision' => ['nullable', Rule::in(['accepted', 'rejected', 'under_review'])],
            'status' => ['nullable', Rule::in(['accepted', 'rejected', 'under_review'])],
            'notes' => ['nullable', 'string', 'max:2000'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'rejection_reason' => ['nullable', 'string', 'max:2000'],
            'scholarship_scheme' => ['nullable', 'string', 'max:150'],
            'override_quota' => ['nullable', 'boolean'],
        ]);

        $decision = $validated['decision'] ?? $validated['status'] ?? 'accepted';
        $notes = $validated['notes'] ?? $validated['rejection_reason'] ?? $validated['admin_notes'] ?? null;

        // 1. Validasi: Seluruh dokumen wajib harus berstatus 'verified' sebelum accepted
        if ($decision === 'accepted') {
            $totalRequired = count(Application::REQUIRED_DOCUMENTS);
            $verifiedCount = $application->documents->filter(function ($doc) {
                return in_array($doc->status, ['verified', 'approved']) 
                    || in_array($doc->verification_status, ['approved', 'verified']) 
                    || $doc->is_verified;
            })->count();

            if ($verifiedCount < $totalRequired) {
                return back()->with(
                    'error',
                    "Seluruh berkas persyaratan harus diverifikasi terlebih dahulu. (Saat ini baru {$verifiedCount} dari {$totalRequired} berkas yang terverifikasi)."
                );
            }
        }

        try {
            DB::transaction(function () use ($application, $decision, $validated, $notes, $request) {
                // 2. Pessimistic Locking kuota prodi pada periode terkait
                if ($decision === 'accepted') {
                    $period = $application->academicPeriod ?? AcademicPeriod::active()->first();
                    $studyProgram = $application->studyProgram;

                    if ($period && $studyProgram) {
                        $pivot = DB::table('academic_period_study_program')
                            ->where('academic_period_id', $period->id)
                            ->where('study_program_id', $studyProgram->id)
                            ->lockForUpdate()
                            ->first();

                        $quota = $pivot ? (int) $pivot->quota : (int) ($studyProgram->quota ?? 0);

                        if ($quota > 0) {
                            $acceptedCount = Application::where('academic_period_id', $period->id)
                                ->where('study_program_id', $studyProgram->id)
                                ->where('status', 'accepted')
                                ->where('id', '!=', $application->id)
                                ->lockForUpdate()
                                ->count();

                            if ($acceptedCount >= $quota && ! $request->boolean('override_quota')) {
                                throw new QuotaExceededException(
                                    "Gagal menyetujui pendaftar. Alokasi kuota untuk Program Studi {$studyProgram->name} pada periode terkait ({$quota} kursi) telah terpenuhi."
                                );
                            }
                        }
                    }

                    // Generate token unik LoA (40 karakter acak)
                    if (empty($application->loa_token)) {
                        $application->loa_token = Str::random(40);
                    }
                    if (empty($application->loa_hash)) {
                        $application->loa_hash = $application->loa_token;
                    }
                }

                $updateData = [
                    'status' => $decision,
                    'scholarship_scheme' => $validated['scholarship_scheme'] ?? $application->scholarship_scheme ?? 'Full International Scholarship',
                    'verified_at' => now(),
                ];

                if ($decision === 'rejected') {
                    $updateData['rejection_reason'] = $notes;
                    $updateData['admin_notes'] = $notes;
                } else {
                    $updateData['admin_notes'] = $notes;
                }

                $application->update($updateData);

                if ($decision === 'accepted') {
                    $application->ensureLoaDetails();
                }
            });
        } catch (QuotaExceededException $e) {
            return back()->with('error', $e->getMessage())->with('quota_full', true);
        }

        // Kirim email pengumuman resmi ke mahasiswa
        if (in_array($decision, ['accepted', 'rejected']) && $previousStatus !== $decision && $application->user?->email) {
            try {
                Mail::to($application->user->email)->send(new AdmissionAnnouncementMail($application));
            } catch (\Throwable $mailError) {
                Log::error('Gagal mengirimkan email pengumuman keputusan admisi: '.$mailError->getMessage());
            }
        }

        $successMsg = $decision === 'accepted'
            ? "Selamat! Pendaftar #{$application->application_number} resmi DITERIMA (Accepted) dan Letter of Acceptance (LoA) telah diterbitkan."
            : "Keputusan penolakan pendaftar #{$application->application_number} telah disimpan.";

        return back()->with('success', $successMsg);
    }

    /**
     * Alias method untuk finalizeAdmission.
     */
    public function finalizeAdmission(Request $request, int $id): RedirectResponse
    {
        return $this->decideAdmission($request, $id);
    }

    /**
     * Unduh file LoA PDF dari sisi admin.
     */
    public function downloadLoa(int $id): Response|RedirectResponse
    {
        $application = Application::with(['studyProgram', 'academicPeriod'])->findOrFail($id);

        if (! $application->isAccepted()) {
            return back()->with('error', 'LoA hanya dapat diunduh jika status pendaftaran telah resmi Diterima (Accepted).');
        }

        $application->ensureLoaDetails();
        $period = $application->academicPeriod ?? AcademicPeriod::active()->first();
        $verifyToken = $application->loa_token ?? $application->loa_hash;
        $qrCodeDataUri = QrCodeService::generateDataUri(route('public.loa.verify', $verifyToken));

        $pdf = Pdf::loadView('pdf.loa', compact('application', 'period', 'qrCodeDataUri'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Letter_of_Acceptance_'.$application->application_number.'.pdf');
    }
}
