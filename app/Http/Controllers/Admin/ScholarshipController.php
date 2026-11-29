<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\ScholarshipDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    /**
     * Display list of scholarship schemes with applicant counts and metrics.
     */
    public function index(): View
    {
        $scholarships = Scholarship::withCount([
            'applications',
            'scholarshipApplications',
            'scholarshipApplications as awarded_scholarship_count' => function ($q) {
                $q->where('status', 'awarded');
            },
            'applications as awarded_legacy_count' => function ($q) {
                $q->where('scholarship_status', 'granted');
            },
        ])->latest()->paginate(10);

        // Compute normalized counters for each scheme
        $scholarships->getCollection()->transform(function ($sch) {
            $sch->total_applicants = max($sch->scholarship_applications_count ?? 0, $sch->applications_count ?? 0);
            $sch->total_awarded = max($sch->awarded_scholarship_count ?? 0, $sch->awarded_legacy_count ?? 0);
            $sch->remaining_quota = max(0, ($sch->quota ?? 0) - ($sch->total_awarded ?? 0));
            return $sch;
        });

        return view('admin.scholarships.index', compact('scholarships'));
    }

    /**
     * Show form for creating a new scholarship scheme.
     */
    public function create(): View
    {
        return view('admin.scholarships.create');
    }

    /**
     * Store a newly created scholarship scheme with strict validation.
     */
    public function store(Request $request): RedirectResponse
    {
        // Backward compatibility: map legacy field aliases if provided
        if (! $request->filled('name') && $request->filled('title')) {
            $request->merge(['name' => $request->input('title')]);
        }
        if (! $request->filled('coverage_details')) {
            $request->merge([
                'coverage_details' => $request->input('benefits') 
                    ?? $request->input('coverage') 
                    ?? $request->input('description', 'Comprehensive coverage of tuition and academic fees.')
            ]);
        }
        if (! $request->filled('eligibility')) {
            $request->merge([
                'eligibility' => $request->input('eligibility_requirements') 
                    ?? $request->input('target_audience', 'International Students')
            ]);
        }
        if (! $request->filled('quota')) {
            $request->merge(['quota' => (int) $request->input('quota', 10)]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'coverage_type' => ['required', Rule::in(['Full', 'Partial'])],
            'coverage_details' => ['required', 'string'],
            'eligibility' => ['nullable', 'string'],
            'quota' => ['required', 'integer', 'min:0'],
            'required_documents' => ['nullable'],
            'additional_requirements' => ['nullable'],
            'selection_stages' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama skema beasiswa wajib diisi.',
            'coverage_type.required' => 'Tipe cakupan beasiswa (Full / Partial) wajib dipilih.',
            'coverage_details.required' => 'Rincian fasilitas dan cakupan beasiswa wajib diisi.',
            'quota.required' => 'Kuota beasiswa wajib diisi.',
            'quota.min' => 'Kuota beasiswa tidak boleh bernilai negatif.',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Scholarship::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $validated['slug'] = $slug;
        $validated['title'] = $validated['name'];
        $validated['coverage'] = $validated['coverage_details'];
        $validated['target_audience'] = $validated['eligibility'] ?? 'International Students';
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['status'] = $validated['is_active'] ? 'open' : 'closed';
        $validated['selection_stages'] = $validated['selection_stages'] ?? '1. Seleksi Berkas -> 2. Wawancara Komite -> 3. Penetapan Penerima';

        $parsedDocs = $this->parseAdditionalRequirements(
            $request->input('required_documents') ?? $request->input('additional_requirements')
        );
        $validated['required_documents'] = $parsedDocs;
        $validated['additional_requirements'] = $parsedDocs;

        Scholarship::create($validated);

        return redirect()->route('admin.scholarships.index')
            ->with('success', "Skema beasiswa '{$validated['name']}' berhasil ditambahkan dan dipublikasikan.");
    }

    /**
     * Show edit form for a scholarship.
     */
    public function edit(int $id): View
    {
        $scholarship = Scholarship::findOrFail($id);

        return view('admin.scholarships.edit', compact('scholarship'));
    }

    /**
     * Update an existing scholarship scheme.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $scholarship = Scholarship::findOrFail($id);

        // Backward compatibility: map legacy field aliases if provided
        if (! $request->filled('name') && $request->filled('title')) {
            $request->merge(['name' => $request->input('title')]);
        }
        if (! $request->filled('coverage_details')) {
            $request->merge([
                'coverage_details' => $request->input('benefits') 
                    ?? $request->input('coverage') 
                    ?? $scholarship->coverage_details 
                    ?? $request->input('description', 'Comprehensive coverage of tuition and academic fees.')
            ]);
        }
        if (! $request->filled('eligibility')) {
            $request->merge([
                'eligibility' => $request->input('eligibility_requirements') 
                    ?? $request->input('target_audience') 
                    ?? $scholarship->eligibility 
                    ?? 'International Students'
            ]);
        }
        if (! $request->filled('quota')) {
            $request->merge(['quota' => (int) $request->input('quota', $scholarship->quota ?? 10)]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'coverage_type' => ['required', Rule::in(['Full', 'Partial'])],
            'coverage_details' => ['required', 'string'],
            'eligibility' => ['nullable', 'string'],
            'quota' => ['required', 'integer', 'min:0'],
            'required_documents' => ['nullable'],
            'additional_requirements' => ['nullable'],
            'selection_stages' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama skema beasiswa wajib diisi.',
            'coverage_type.required' => 'Tipe cakupan beasiswa (Full / Partial) wajib dipilih.',
            'coverage_details.required' => 'Rincian fasilitas dan cakupan beasiswa wajib diisi.',
            'quota.required' => 'Kuota beasiswa wajib diisi.',
            'quota.min' => 'Kuota beasiswa tidak boleh bernilai negatif.',
        ]);

        if ($validated['name'] !== $scholarship->name && $validated['name'] !== $scholarship->title) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Scholarship::where('slug', $slug)->where('id', '!=', $scholarship->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        $validated['title'] = $validated['name'];
        $validated['coverage'] = $validated['coverage_details'];
        $validated['target_audience'] = $validated['eligibility'] ?? 'International Students';
        $validated['is_active'] = $request->boolean('is_active');
        $validated['status'] = $validated['is_active'] ? 'open' : 'closed';
        $validated['selection_stages'] = $validated['selection_stages'] ?? $scholarship->selection_stages ?? '1. Seleksi Berkas -> 2. Wawancara Komite -> 3. Penetapan Penerima';

        $parsedDocs = $this->parseAdditionalRequirements(
            $request->input('required_documents') ?? $request->input('additional_requirements')
        );
        $validated['required_documents'] = $parsedDocs;
        $validated['additional_requirements'] = $parsedDocs;

        $scholarship->update($validated);

        return redirect()->route('admin.scholarships.index')
            ->with('success', "Data skema beasiswa '{$scholarship->name}' berhasil diperbarui.");
    }

    /**
     * Toggle active status of a scholarship scheme (supports AJAX and standard POST/PATCH).
     */
    public function toggleStatus(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->update(['is_active' => ! $scholarship->is_active]);

        $statusText = $scholarship->is_active ? 'dibuka' : 'ditutup';
        $message = "Status beasiswa '{$scholarship->name}' berhasil {$statusText}.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => $scholarship->is_active,
                'status_label' => $scholarship->is_active ? 'Buka (Open)' : 'Tutup (Closed)',
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Alias for toggleStatus.
     */
    public function toggleActive(Request $request, int $id): JsonResponse|RedirectResponse
    {
        return $this->toggleStatus($request, $id);
    }

    /**
     * Dedicated Review Page: Inspect applicants for this scholarship scheme.
     */
    public function applicants(Request $request, int $id): View
    {
        $scholarship = Scholarship::withCount([
            'applications',
            'scholarshipApplications',
            'scholarshipApplications as awarded_scholarship_count' => function ($q) {
                $q->where('status', 'awarded');
            },
        ])->findOrFail($id);

        // Sync any legacy application that has scholarship_id assigned but no record in scholarship_applications
        $legacyApps = Application::where('scholarship_id', $scholarship->id)
            ->whereDoesntHave('scholarshipApplications', function ($q) use ($scholarship) {
                $q->where('scholarship_id', $scholarship->id);
            })->get();

        foreach ($legacyApps as $legApp) {
            $initialStatus = match ($legApp->scholarship_status) {
                'granted' => 'awarded',
                'rejected' => 'rejected',
                'proposed' => 'under_review',
                default => 'submitted',
            };

            ScholarshipApplication::create([
                'scholarship_id' => $scholarship->id,
                'application_id' => $legApp->id,
                'status' => $initialStatus,
            ]);
        }

        $query = ScholarshipApplication::with([
            'application.user',
            'application.studyProgram',
            'application.academicPeriod',
            'documents',
        ])->where('scholarship_id', $scholarship->id);

        if ($request->filled('status')) {
            $statusFilter = $request->string('status')->toString();
            if ($statusFilter === 'desk_review' || $statusFilter === 'submitted') {
                $query->whereIn('status', ['submitted', 'under_review']);
            } else {
                $query->where('status', $statusFilter);
            }
        }

        $applicants = $query->latest()->paginate(15)->withQueryString();

        $deskReviewCount = ScholarshipApplication::where('scholarship_id', $scholarship->id)->whereIn('status', ['submitted', 'under_review'])->count();

        $stats = [
            'total' => ScholarshipApplication::where('scholarship_id', $scholarship->id)->count(),
            'desk_review' => $deskReviewCount,
            'under_review' => $deskReviewCount,
            'interview' => ScholarshipApplication::where('scholarship_id', $scholarship->id)->where('status', 'interview')->count(),
            'awarded' => ScholarshipApplication::where('scholarship_id', $scholarship->id)->where('status', 'awarded')->count(),
            'rejected' => ScholarshipApplication::where('scholarship_id', $scholarship->id)->where('status', 'rejected')->count(),
        ];

        return view('admin.scholarships.applicants', compact('scholarship', 'applicants', 'stats'));
    }

    /**
     * Pass Desk Review Stage -> Move applicant to Interview Stage.
     */
    public function passDeskReview(Request $request, int $id): RedirectResponse
    {
        $scholarshipApp = ScholarshipApplication::with(['documents', 'application', 'scholarship'])->findOrFail($id);

        $totalDocs = $scholarshipApp->documents()->count();
        $unverifiedCount = $scholarshipApp->documents()->where('status', '!=', 'verified')->count();

        if ($totalDocs === 0) {
            return back()->with('error', 'Pelamar belum mengunggah dokumen persyaratan khusus beasiswa.');
        }

        if ($unverifiedCount > 0) {
            return back()->with('error', "Tidak dapat meloloskan ke tahap wawancara: Masih terdapat {$unverifiedCount} berkas yang belum divalidasi (Valid).");
        }

        $scholarshipApp->update([
            'status' => 'interview',
        ]);

        if ($scholarshipApp->application) {
            $scholarshipApp->application->update([
                'scholarship_id' => $scholarshipApp->scholarship_id,
                'scholarship_status' => 'proposed',
            ]);
        }

        $studentName = $scholarshipApp->application->full_name ?? 'Mahasiswa';
        return back()->with('success', "Pelamar {$studentName} berhasil diloloskan ke tahap wawancara.");
    }

    /**
     * Submit Interview Assessment & Final Decision (Awarded or Rejected).
     */
    public function submitInterviewScore(Request $request, int $id): RedirectResponse
    {
        $scholarshipApp = ScholarshipApplication::with(['documents', 'application', 'scholarship'])->findOrFail($id);

        $validated = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'decision' => ['required', Rule::in(['awarded', 'rejected'])],
            'interviewer_notes' => ['nullable', 'string', 'max:1000'],
            'admin_feedback' => ['nullable', 'string', 'max:1000'],
        ], [
            'score.required' => 'Nilai seleksi / skor wawancara wajib diisi (skala 0 - 100).',
            'score.numeric' => 'Nilai seleksi harus berupa angka numerik valid.',
            'score.min' => 'Nilai seleksi minimal adalah 0.',
            'score.max' => 'Nilai seleksi maksimal adalah 100.',
            'decision.required' => 'Keputusan akhir seleksi beasiswa wajib ditentukan.',
            'decision.in' => 'Keputusan akhir tidak valid.',
        ]);

        if ($validated['decision'] === 'awarded') {
            // Periksa kuota beasiswa
            $awardedCount = ScholarshipApplication::where('scholarship_id', $scholarshipApp->scholarship_id)
                ->where('status', 'awarded')
                ->where('id', '!=', $scholarshipApp->id)
                ->count();

            if ($scholarshipApp->scholarship && $awardedCount >= $scholarshipApp->scholarship->quota) {
                return back()->with('error', "Kuota beasiswa telah terpenuhi ({$awardedCount}/{$scholarshipApp->scholarship->quota} penerima). Tidak dapat menetapkan penerima beasiswa baru.");
            }
        }

        $scholarshipApp->update([
            'status' => $validated['decision'],
            'score' => $validated['score'],
            'interviewer_notes' => $validated['interviewer_notes'] ?? null,
            'admin_feedback' => $validated['admin_feedback'] ?? null,
        ]);

        if ($scholarshipApp->application) {
            $scholarshipApp->application->update([
                'scholarship_id' => $scholarshipApp->scholarship_id,
                'scholarship_status' => $validated['decision'] === 'awarded' ? 'granted' : 'rejected',
            ]);
        }

        $studentName = $scholarshipApp->application->full_name ?? 'Mahasiswa';
        $msg = $validated['decision'] === 'awarded'
            ? "Selamat! Pelamar {$studentName} resmi ditetapkan sebagai Penerima Beasiswa (Awarded)."
            : "Pelamar {$studentName} telah dinyatakan Tidak Lolos Beasiswa (Rejected).";

        return back()->with('success', $msg);
    }

    /**
     * Admin decision for an applicant's scholarship request.
     */
    public function decideApplicant(Request $request, int $id): RedirectResponse
    {
        $scholarshipApp = ScholarshipApplication::with(['application', 'scholarship', 'documents'])->findOrFail($id);

        if (! $request->filled('status') && $request->filled('decision')) {
            $request->merge(['status' => $request->input('decision')]);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['submitted', 'under_review', 'interview', 'awarded', 'rejected'])],
            'score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'interviewer_notes' => ['nullable', 'string', 'max:1000'],
            'admin_feedback' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['status'] === 'awarded') {
            // Validasi kelengkapan verifikasi dokumen khusus beasiswa
            $unverifiedCount = $scholarshipApp->documents()->where('status', '!=', 'verified')->count();
            if ($unverifiedCount > 0) {
                return back()->with('error', "Tidak dapat memberikan beasiswa (Awarded): Masih terdapat {$unverifiedCount} berkas khusus yang belum diverifikasi / Valid.");
            }

            // Validasi sisa kuota beasiswa
            $awardedCount = ScholarshipApplication::where('scholarship_id', $scholarshipApp->scholarship_id)
                ->where('status', 'awarded')
                ->where('id', '!=', $scholarshipApp->id)
                ->count();
            if ($scholarshipApp->scholarship && $awardedCount >= $scholarshipApp->scholarship->quota) {
                return back()->with('error', "Kuota beasiswa telah terpenuhi ({$awardedCount}/{$scholarshipApp->scholarship->quota} penerima). Tidak dapat menambah penerima baru.");
            }
        }

        $scholarshipApp->update($validated);

        // Sync status to main application record for consistency
        $mainStatus = match ($validated['status']) {
            'awarded' => 'granted',
            'rejected' => 'rejected',
            'interview', 'under_review' => 'proposed',
            default => 'none',
        };

        if ($scholarshipApp->application) {
            $scholarshipApp->application->update([
                'scholarship_id' => $scholarshipApp->scholarship_id,
                'scholarship_status' => $mainStatus,
            ]);
        }

        $statusLabels = [
            'submitted' => 'Diajukan (Submitted)',
            'under_review' => 'Desk Review',
            'interview' => 'Tahap Wawancara (Interview)',
            'awarded' => 'Diterima Beasiswa (Awarded)',
            'rejected' => 'Ditolak (Rejected)',
        ];

        return back()->with('success', 'Keputusan beasiswa untuk ' . ($scholarshipApp->application->full_name ?? 'mahasiswa') . ' berhasil disimpan: ' . ($statusLabels[$validated['status']] ?? $validated['status']));
    }

    /**
     * Alias for decideApplicant to maintain backwards compatibility.
     */
    public function updateDecision(Request $request, int $id): RedirectResponse
    {
        return $this->decideApplicant($request, $id);
    }

    /**
     * View / Preview uploaded scholarship document inline (PDF).
     */
    public function viewDocument(int $documentId): \Symfony\Component\HttpFoundation\Response
    {
        $document = ScholarshipDocument::findOrFail($documentId);

        if (! $document->file_path) {
            abort(404, 'File dokumen beasiswa tidak tercatat dalam sistem.');
        }

        $disk = null;
        if (Storage::disk('local')->exists($document->file_path)) {
            $disk = Storage::disk('local');
        } elseif (Storage::disk('public')->exists($document->file_path)) {
            $disk = Storage::disk('public');
        }

        if (! $disk) {
            abort(404, 'File dokumen beasiswa tidak ditemukan di penyimpanan server.');
        }

        $safeName = $document->original_filename ?: basename($document->file_path);
        $mimeType = $disk->mimeType($document->file_path) ?: 'application/pdf';

        return $disk->response($document->file_path, $safeName, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . addslashes($safeName) . '"',
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }

    /**
     * Verify or reject a specific uploaded scholarship document.
     */
    public function verifyDocument(Request $request, int $documentId): JsonResponse|RedirectResponse
    {
        $document = ScholarshipDocument::findOrFail($documentId);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['verified', 'rejected', 'pending'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $document->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status berkas ' . $document->document_name . ' berhasil diperbarui.',
                'status' => $document->status,
            ]);
        }

        return back()->with('success', 'Status dokumen beasiswa berhasil diperbarui.');
    }

    /**
     * Delete scholarship permanently along with its scholarship applications and documents,
     * while safely detaching any main application relations.
     */
    public function destroy(int $id): RedirectResponse
    {
        $scholarship = Scholarship::findOrFail($id);
        $name = $scholarship->name;

        \Illuminate\Support\Facades\DB::transaction(function () use ($scholarship) {
            // 1. Detach scholarship reference from main applications table
            Application::where('scholarship_id', $scholarship->id)->update([
                'scholarship_id' => null,
                'scholarship_status' => 'none',
            ]);

            // 2. Delete scholarship applications & documents (cascade files)
            foreach ($scholarship->scholarshipApplications as $schApp) {
                foreach ($schApp->documents as $doc) {
                    if ($doc->file_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($doc->file_path)) {
                        \Illuminate\Support\Facades\Storage::disk('local')->delete($doc->file_path);
                    }
                }
                $schApp->documents()->delete();
                $schApp->delete();
            }

            // 3. Delete the scholarship itself
            $scholarship->delete();
        });

        return redirect()->route('admin.scholarships.index')
            ->with('success', "Skema beasiswa '{$name}' berhasil dihapus.");
    }

    /**
     * Helper to parse additional/required requirements from textarea (newline), comma string, or array.
     */
    protected function parseAdditionalRequirements(mixed $input): array
    {
        if (is_array($input)) {
            $clean = [];
            foreach ($input as $item) {
                if (is_string($item)) {
                    $trimmed = trim($item);
                    if ($trimmed !== '') {
                        $clean[] = $trimmed;
                    }
                }
            }
            return array_values(array_unique($clean));
        }

        if (is_string($input) && ! empty(trim($input))) {
            $decoded = json_decode($input, true);
            if (is_array($decoded)) {
                return $this->parseAdditionalRequirements($decoded);
            }

            // Split by newline or comma
            $lines = preg_split('/[\r\n,]+/', $input);
            $clean = [];
            foreach ($lines as $line) {
                $trimmed = trim($line, " \t\n\r\0\x0B-•*");
                if (! empty($trimmed)) {
                    $clean[] = $trimmed;
                }
            }
            return array_values(array_unique($clean));
        }

        return [];
    }
}
