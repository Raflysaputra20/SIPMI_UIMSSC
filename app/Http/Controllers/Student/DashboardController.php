<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Requirement;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * a. index():
     * Ambil aplikasi milik user login: strictly read-only tanpa mutasi data otomatis pada GET.
     * Hitung persentase kelengkapan berkas untuk progress bar.
     * Return view student.dashboard atau redirect jika belum mengisi profil pendaftaran.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $activePeriod = AcademicPeriod::active()->first();

        // Ambil aplikasi milik user login dengan eager loading relasi lengkap (strictly read-only)
        $application = Application::with(['academicPeriod', 'studyProgram', 'documents.requirement'])
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        if (! $application) {
            $applyRoute = \Illuminate\Support\Facades\Route::has('student.apply') 
                ? route('student.apply') 
                : route('mahasiswa.profile');

            return redirect($applyRoute)->with('info', 'Please complete your initial registration form first.');
        }

        $period = $application->academicPeriod ?? $activePeriod;

        // Ambil daftar persyaratan berkas wajib
        $requirementItems = Requirement::active()->get();
        if ($requirementItems->isEmpty()) {
            $requirementItems = collect(Application::REQUIRED_DOCUMENTS)->map(function ($title, $code) {
                return (object) ['code' => $code, 'title' => $title];
            });
        }

        $uploadedDocs = $application->documents->keyBy('document_type');
        $totalRequired = count(Application::REQUIRED_DOCUMENTS);
        $totalUploaded = $uploadedDocs->count();

        $totalVerified = $uploadedDocs->filter(function ($doc) {
            return in_array($doc->status, ['verified', 'approved']) 
                || in_array($doc->verification_status, ['approved', 'verified']) 
                || $doc->is_verified;
        })->count();

        $totalRejected = $uploadedDocs->filter(function ($doc) {
            return $doc->status === 'rejected' || $doc->verification_status === 'rejected';
        })->count();

        // Hitung persentase kelengkapan dan verifikasi berkas
        $verifiedPercentage = $totalRequired > 0 
            ? (int) round(($totalVerified / $totalRequired) * 100) 
            : 0;

        return view('student.dashboard', compact(
            'user',
            'application',
            'period',
            'requirementItems',
            'uploadedDocs',
            'totalRequired',
            'totalUploaded',
            'totalVerified',
            'totalRejected',
            'verifiedPercentage'
        ));
    }

    /**
     * b. reuploadDocument(Request $request, $documentId):
     * - Kunci akses: Jika pendaftar sudah 'accepted', cegah perubahan dokumen.
     * - Validasi ketat format berkas: Seluruh dokumen wajib PDF (mimes:pdf),
     *   khusus Pas Foto Resmi (photo) diizinkan PDF/JPG/PNG. Maksimal 2MB.
     * - Pesan error formal Bahasa Inggris.
     * - Simpan ke private disk (storage/app/private/documents/{app_id}/).
     * - Update status berkas menjadi 'pending', bersihkan admin_feedback.
     * - Kembalikan status pendaftar ke 'under_review' jika tidak ada berkas rejected tersisa.
     */
    public function reuploadDocument(Request $request, mixed $documentId): RedirectResponse
    {
        $user = $request->user();
        $application = Application::where('user_id', $user->id)->firstOrFail();

        // KUNCI AKSES: Jika sudah diterima (accepted), cegah modifikasi berkas
        if ($application->status === 'accepted') {
            return back()->with('error', 'Application is finalized. Document changes are locked.');
        }

        $targetDocId = $documentId instanceof ApplicationDocument ? $documentId->id : (int) $documentId;

        // Validasi kepemilikan dokumen secara ketat
        $document = ApplicationDocument::where('id', $targetDocId)
            ->where('application_id', $application->id)
            ->firstOrFail();

        // Deteksi apakah berkas adalah Pas Foto Resmi
        $docType = strtolower($document->document_type);
        $isPhoto = in_array($docType, ['photo', 'pas_foto', 'formal_photo']);

        // Dukung input name 'file' maupun 'document_file'
        $fieldName = $request->hasFile('file') ? 'file' : 'document_file';

        $rules = [
            $fieldName => [
                'required',
                'file',
                $isPhoto ? 'mimes:pdf,jpg,jpeg,png' : 'mimes:pdf',
                'max:2048',
            ],
        ];

        $messages = [
            "{$fieldName}.required" => $isPhoto 
                ? 'Please select a photo file (PDF, JPG, PNG) to upload.' 
                : 'Please select a valid PDF document to upload.',
            "{$fieldName}.file" => 'The uploaded file is invalid.',
            "{$fieldName}.mimes" => $isPhoto 
                ? 'The photograph must be a valid PDF, JPG, JPEG, or PNG file not exceeding 2MB.' 
                : 'The document must be a valid PDF file not exceeding 2MB.',
            "{$fieldName}.max" => 'The file size must not exceed 2MB (2048 KB).',
        ];

        $request->validate($rules, $messages);

        try {
            // Hapus file fisik lama di private storage jika ada
            if ($document->file_path) {
                if (Storage::disk('local')->exists($document->file_path)) {
                    Storage::disk('local')->delete($document->file_path);
                }
                if (Storage::disk('public')->exists($document->file_path)) {
                    Storage::disk('public')->delete($document->file_path);
                }
            }

            $file = $request->file($fieldName);
            $extension = strtolower($file->getClientOriginalExtension() ?: ($isPhoto ? 'jpg' : 'pdf'));
            $filename = Str::slug($document->document_type).'_rev_'.Str::random(24).'.'.$extension;

            // Simpan file baru ke private disk: storage/app/private/documents/{app_id}/
            $path = $file->storeAs('documents/'.$application->id, $filename, 'local');

            // Update baris dokumen
            $document->update([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'file_size' => (int) round($file->getSize() / 1024),
                'status' => 'pending',
                'verification_status' => 'pending',
                'is_verified' => false,
                'verified_at' => null,
                'admin_feedback' => null,
                'admin_note' => null,
            ]);

            // Jika pendaftar sebelumnya berstatus 'action_required' dan tidak ada lagi berkas yang 'rejected',
            // kembalikan status pendaftar ke 'under_review'
            $remainingRejectedDocs = $application->documents()
                ->where('id', '!=', $document->id)
                ->where('verification_status', 'rejected')
                ->exists();

            if (! $remainingRejectedDocs && in_array($application->status, ['action_required', 'submitted'])) {
                $application->update(['status' => 'under_review']);
            }
        } catch (\Throwable $e) {
            Log::error('Re-upload document error: '.$e->getMessage());
            return back()->with('error', 'Failed to store uploaded document. Please try again.');
        }

        $docTitle = $document->documentName();

        return back()->with('success', "Document \"{$docTitle}\" successfully re-uploaded and queued for re-verification.");
    }

    /**
     * c. downloadLoa($id):
     * Pastikan pendaftar milik user yang login dan berstatus 'accepted'.
     * Panggil Barryvdh\DomPDF\Facade\Pdf menggunakan view template pdf.loa dengan QR code verifikasi.
     * Return stream atau download response file PDF: LoA_UINSSC_{No_Registrasi}.pdf.
     */
    public function downloadLoa(Request|int|string|null $request = null, mixed $id = null): Response|RedirectResponse
    {
        $user = auth()->user();
        $targetId = $request instanceof Request ? $id : ($request ?? $id);

        if ($targetId instanceof Application) {
            $application = $targetId;
            abort_if((int) $application->user_id !== (int) $user->id, 403, 'Akses ditolak.');
        } elseif ($targetId && $targetId !== 'download-loa') {
            $application = Application::where('id', $targetId)
                ->where('user_id', $user->id)
                ->firstOrFail();
        } else {
            $application = Application::where('user_id', $user->id)->first();
        }

        if (! $application || ! $application->canDownloadLoa()) {
            return back()->with('error', 'Letter of Acceptance (LoA) only becomes downloadable once your admission is officially Accepted.');
        }

        $application->ensureLoaDetails();
        $period = $application->academicPeriod ?? AcademicPeriod::active()->first();

        // Generate QR Code URL Verifikasi Publik
        $verifyToken = $application->loa_token ?? $application->loa_hash;
        $qrCodeDataUri = QrCodeService::generateDataUri(route('public.loa.verify', $verifyToken));

        $pdf = Pdf::loadView('pdf.loa', compact('application', 'period', 'qrCodeDataUri'))
            ->setPaper('a4', 'portrait');

        $cleanRegNumber = str_replace('/', '_', $application->application_number);

        return $pdf->download("LoA_UINSSC_{$cleanRegNumber}.pdf");
    }

    /**
     * Unduh Tanda Bukti / Kartu Registrasi Pendaftaran.
     */
    public function printRegistrationCard(Request $request): Response
    {
        $user = $request->user();
        $application = Application::where('user_id', $user->id)->firstOrFail();

        $qrCodeDataUri = QrCodeService::generateDataUri(route('student.dashboard'));

        $pdf = Pdf::loadView('pdf.registration-card', compact('application', 'qrCodeDataUri'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Kartu_Registrasi_'.$application->application_number.'.pdf');
    }
}
