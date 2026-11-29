<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Requirement;
use App\Models\Schedule;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AcademicPeriodController extends Controller
{
    /**
     * Display a listing of all academic periods.
     */
    public function index(): View
    {
        $periods = AcademicPeriod::withCount([
            'applications',
            'applications as submitted_count' => fn ($q) => $q->where('status', 'submitted'),
            'applications as under_review_count' => fn ($q) => $q->where('status', 'under_review'),
            'applications as accepted_count' => fn ($q) => $q->where('status', 'accepted'),
            'applications as rejected_count' => fn ($q) => $q->where('status', 'rejected'),
            'studyPrograms' => fn ($q) => $q->where('academic_period_study_program.is_open', true),
        ])
            ->orderBy('is_active', 'desc')
            ->orderBy('start_date', 'desc')
            ->get();

        $activePeriod = AcademicPeriod::where('is_active', true)->first();

        $stats = [
            'total_periods' => $periods->count(),
            'active_period_name' => $activePeriod?->name ?? 'Tidak Ada Periode Aktif',
            'active_applicants' => $activePeriod ? $activePeriod->applications()->count() : 0,
            'active_submitted' => $activePeriod ? $activePeriod->applications()->where('status', 'submitted')->count() : 0,
            'active_accepted' => $activePeriod ? $activePeriod->applications()->where('status', 'accepted')->count() : 0,
            'active_open_programs' => $activePeriod ? $activePeriod->openStudyPrograms()->count() : 0,
        ];

        return view('admin.periods.index', compact('periods', 'activePeriod', 'stats'));
    }

    /**
     * Show form or modal to create a new academic period.
     */
    public function create(): View
    {
        $existingPeriods = AcademicPeriod::orderBy('created_at', 'desc')->get();

        return view('admin.periods.create', compact('existingPeriods'));
    }

    /**
     * Store a newly created academic period in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('is_active');

        // Ekstrak Tahun Akademik & Semester secara cerdas & aman dari teks nama
        $academicYear = $request->input('academic_year');
        if (empty($academicYear)) {
            if (preg_match('/(\d{4}\/\d{4}|\d{4}-\d{4}|\d{4})/', $validated['name'], $matches)) {
                $academicYear = $matches[1];
            } else {
                $academicYear = date('Y') . '/' . (date('Y') + 1);
            }
        }

        $semester = $request->input('semester');
        if (empty($semester)) {
            if (preg_match('/(genap|spring)/i', $validated['name'])) {
                $semester = 'Genap';
            } else {
                $semester = 'Gasal';
            }
        }

        $period = DB::transaction(function () use ($validated, $isActive, $academicYear, $semester) {
            if ($isActive) {
                // Hanya satu periode yang aktif dalam satu waktu
                AcademicPeriod::query()->update(['is_active' => false]);
            }

            $newPeriod = AcademicPeriod::create([
                'name' => $validated['name'],
                'academic_year' => $academicYear,
                'semester' => $semester,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_active' => $isActive,
                'description' => null,
            ]);

            // Auto-populate prodi aktif default
            $studyPrograms = StudyProgram::all();
            $syncPrograms = [];
            foreach ($studyPrograms as $sp) {
                $syncPrograms[$sp->id] = [
                    'quota' => $sp->quota ?? 20,
                    'is_open' => $sp->is_active ?? true,
                ];
            }
            if (! empty($syncPrograms)) {
                $newPeriod->studyPrograms()->sync($syncPrograms);
            }

            // Auto-populate persyaratan dokumen default
            $requirements = Requirement::all();
            $syncReqs = [];
            foreach ($requirements as $req) {
                $syncReqs[$req->id] = [
                    'is_mandatory' => $req->is_mandatory,
                    'is_active' => $req->is_active,
                ];
            }
            if (! empty($syncReqs)) {
                $newPeriod->requirements()->sync($syncReqs);
            }

            // Timeline jadwal default
            $defaultSchedules = [
                ['stage_name' => 'Registration & Document Submission', 'date_label' => 'TBA', 'order_index' => 1, 'is_highlighted' => true],
                ['stage_name' => 'Administrative & Portfolio Screening', 'date_label' => 'TBA', 'order_index' => 2, 'is_highlighted' => false],
                ['stage_name' => 'Online Interview & Language Test', 'date_label' => 'TBA', 'order_index' => 3, 'is_highlighted' => false],
                ['stage_name' => 'Official Selection Announcement', 'date_label' => 'TBA', 'order_index' => 4, 'is_highlighted' => false],
                ['stage_name' => 'Issuance of Letter of Acceptance (LoA)', 'date_label' => 'TBA', 'order_index' => 5, 'is_highlighted' => false],
            ];
            foreach ($defaultSchedules as $ds) {
                $newPeriod->schedules()->create($ds);
            }

            return $newPeriod;
        });

        return redirect()->route('admin.periods.index')
            ->with('success', 'Periode "'.$period->name.'" berhasil dibuat!');
    }

    /**
     * Show edit modal/form for an academic period.
     */
    public function edit(int $id): View
    {
        $period = AcademicPeriod::findOrFail($id);

        return view('admin.periods.edit', compact('period'));
    }

    /**
     * Update basic attributes of an academic period.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('is_active');

        // Update tahun akademik jika ada perubahan pola tahun pada nama
        $academicYear = $period->academic_year;
        if (preg_match('/(\d{4}\/\d{4}|\d{4}-\d{4}|\d{4})/', $validated['name'], $matches)) {
            $academicYear = $matches[1];
        }

        DB::transaction(function () use ($period, $validated, $isActive, $academicYear) {
            if ($isActive && ! $period->is_active) {
                // Hanya satu periode yang aktif dalam satu waktu
                AcademicPeriod::where('id', '!=', $period->id)->update(['is_active' => false]);
            }

            $period->update([
                'name' => $validated['name'],
                'academic_year' => $academicYear,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()->route('admin.periods.index')
            ->with('success', 'Periode "'.$period->name.'" berhasil diperbarui!');
    }

    /**
     * Activate a specific academic period and deactivate others atomically.
     */
    public function setActive(int $id): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        DB::transaction(function () use ($period) {
            // Deactivate all others
            AcademicPeriod::where('id', '!=', $period->id)->update(['is_active' => false]);

            // Activate chosen one
            $period->update(['is_active' => true]);
        });

        return redirect()->back()
            ->with('success', 'Periode "'.$period->name.'" berhasil diatur sebagai Periode Aktif.');
    }

    /**
     * Alias for setActive to support /admin/periods/{id}/activate endpoint.
     */
    public function activate(int $id): RedirectResponse
    {
        return $this->setActive($id);
    }

    /**
     * Delete an academic period (with safeguards against deleting active or populated periods).
     */
    public function destroy(int $id): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        if ($period->is_active) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus periode yang sedang aktif. Aktifkan periode lain terlebih dahulu.');
        }

        if ($period->applications()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus periode ini karena telah memiliki data pendaftar mahasiswa.');
        }

        $name = $period->name;
        $period->delete();

        return redirect()->route('admin.periods.index')
            ->with('success', 'Periode "'.$name.'" berhasil dihapus.');
    }

    /**
     * Dedicated comprehensive configuration screen for a period.
     */
    public function configurePeriod(int $id): View
    {
        $period = AcademicPeriod::with([
            'schedules',
            'studyPrograms',
            'requirements',
            'applications.studyProgram',
            'applications.user',
            'applications.documents',
        ])->findOrFail($id);

        $allPrograms = StudyProgram::orderBy('faculty')->orderBy('name')->get();
        $allRequirements = Requirement::orderBy('order_number')->get();
        $otherPeriods = AcademicPeriod::where('id', '!=', $id)->orderBy('created_at', 'desc')->get();

        // Key configurations for easy UI lookup
        $configuredPrograms = $period->studyPrograms->keyBy('id');
        $configuredRequirements = $period->requirements->keyBy('id');
        $unattachedPrograms = $allPrograms->whereNotIn('id', $configuredPrograms->keys())->values();

        $applicantStats = [
            'total' => $period->applications->count(),
            'submitted' => $period->applications->where('status', 'submitted')->count(),
            'under_review' => $period->applications->where('status', 'under_review')->count(),
            'accepted' => $period->applications->where('status', 'accepted')->count(),
            'rejected' => $period->applications->where('status', 'rejected')->count(),
        ];

        return view('admin.periods.configure', compact(
            'period',
            'allPrograms',
            'unattachedPrograms',
            'allRequirements',
            'otherPeriods',
            'configuredPrograms',
            'configuredRequirements',
            'applicantStats'
        ));
    }

    /**
     * Alias for configurePeriod.
     */
    public function configure(int $id): View
    {
        return $this->configurePeriod($id);
    }

    /**
     * Unified handler to save period configuration (programs, requirements, and timeline).
     */
    public function saveConfiguration(Request $request, int $id): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        // 1. Simpan pengaturan prodi dan kuota jika dikirim
        if ($request->has('opened_programs') || $request->has('quotas')) {
            $this->updatePrograms($request, $id);
        }

        // 2. Simpan checklist dokumen persyaratan jika dikirim
        if ($request->has('active_requirements') || $request->has('mandatory_requirements')) {
            $this->updateRequirements($request, $id);
        }

        // 3. Simpan tahapan timeline baru jika dikirim
        if ($request->filled('stage_name') && $request->filled('date_label')) {
            $this->storeSchedule($request, $id);
        }

        return redirect()->route('admin.periods.configure', $period->id)
            ->with('success', 'Konfigurasi periode "'.$period->name.'" berhasil disimpan.');
    }

    /**
     * Update open study programs and quotas for the period.
     */
    public function updatePrograms(Request $request, int $id): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        $openedIds = $request->input('opened_programs', []);
        $quotas = $request->input('quotas', []);

        $allPrograms = StudyProgram::all();
        $syncData = [];

        foreach ($allPrograms as $prog) {
            $isOpen = in_array((string) $prog->id, array_map('strval', $openedIds), true);
            $quota = isset($quotas[$prog->id]) ? max(0, (int) $quotas[$prog->id]) : ($prog->quota ?? 20);

            $syncData[$prog->id] = [
                'quota' => $quota,
                'is_open' => $isOpen,
            ];
        }

        $period->studyPrograms()->sync($syncData);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'programs'])
            ->with('success', 'Pengaturan program studi dan kuota periode berhasil diperbarui.');
    }

    /**
     * Add a study program to the period (either selecting existing or creating brand-new).
     */
    public function addProgramToPeriod(Request $request, int $id): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        $isCreateNew = $request->input('mode') === 'new' || $request->filled('new_name');

        if ($isCreateNew) {
            $validated = $request->validate([
                'new_name' => ['required', 'string', 'max:255'],
                'new_code' => ['required', 'string', 'max:50', 'unique:study_programs,code'],
                'new_faculty' => ['required', 'string', 'max:255'],
                'new_degree_level' => ['required', 'string', 'max:50'],
                'new_degree_title' => ['nullable', 'string', 'max:50'],
                'new_language' => ['nullable', 'string', 'max:100'],
                'quota' => ['required', 'integer', 'min:0'],
                'is_open' => ['nullable', 'boolean'],
            ]);

            $program = StudyProgram::create([
                'name' => $validated['new_name'],
                'code' => strtoupper($validated['new_code']),
                'faculty' => $validated['new_faculty'],
                'degree_level' => $validated['new_degree_level'],
                'degree_title' => $validated['new_degree_title'] ?? null,
                'language' => $validated['new_language'] ?: 'English / Indonesian',
                'quota' => $validated['quota'],
                'is_active' => true,
            ]);

            $programId = $program->id;
        } else {
            $validated = $request->validate([
                'study_program_id' => ['required', 'exists:study_programs,id'],
                'quota' => ['required', 'integer', 'min:0'],
                'is_open' => ['nullable', 'boolean'],
            ]);

            $programId = $validated['study_program_id'];
        }

        $period->studyPrograms()->syncWithoutDetaching([
            $programId => [
                'quota' => $validated['quota'],
                'is_open' => $request->boolean('is_open', true),
            ],
        ]);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'programs'])
            ->with('success', 'Program studi berhasil ditambahkan ke periode ini.');
    }

    /**
     * Update single study program quota and status in period.
     */
    public function updateSingleProgram(Request $request, int $id, int $programId): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        $validated = $request->validate([
            'quota' => ['required', 'integer', 'min:0'],
            'is_open' => ['nullable', 'boolean'],
        ]);

        $period->studyPrograms()->updateExistingPivot($programId, [
            'quota' => $validated['quota'],
            'is_open' => $request->boolean('is_open', true),
        ]);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'programs'])
            ->with('success', 'Pengaturan kuota dan status prodi berhasil diperbarui.');
    }

    /**
     * Detach study program from period.
     */
    public function removeProgramFromPeriod(int $id, int $programId): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        $hasApplicants = $period->applications()->where('study_program_id', $programId)->exists();
        if ($hasApplicants) {
            return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'programs'])
                ->with('error', 'Program studi tidak dapat dihapus karena sudah memiliki data pendaftar pada periode ini.');
        }

        $period->studyPrograms()->detach($programId);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'programs'])
            ->with('success', 'Program studi berhasil dihapus dari periode ini.');
    }

    /**
     * Store a new selection schedule for this period.
     */
    public function storeSchedule(Request $request, int $id): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        $validated = $request->validate([
            'stage_name' => ['required', 'string', 'max:255'],
            'date_label' => ['required', 'string', 'max:255'],
            'order_index' => ['required', 'integer', 'min:0'],
            'is_highlighted' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $period->schedules()->create([
            'stage_name' => $validated['stage_name'],
            'date_label' => $validated['date_label'],
            'order_index' => $validated['order_index'],
            'is_highlighted' => $request->boolean('is_highlighted'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'timeline'])
            ->with('success', 'Jadwal seleksi tahapan baru berhasil ditambahkan.');
    }

    /**
     * Update an existing schedule in this period.
     */
    public function updateSchedule(Request $request, int $id, int $scheduleId): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);
        $schedule = $period->schedules()->findOrFail($scheduleId);

        $validated = $request->validate([
            'stage_name' => ['required', 'string', 'max:255'],
            'date_label' => ['required', 'string', 'max:255'],
            'order_index' => ['required', 'integer', 'min:0'],
            'is_highlighted' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $schedule->update([
            'stage_name' => $validated['stage_name'],
            'date_label' => $validated['date_label'],
            'order_index' => $validated['order_index'],
            'is_highlighted' => $request->boolean('is_highlighted'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'timeline'])
            ->with('success', 'Tahapan jadwal "'.$schedule->stage_name.'" berhasil diperbarui.');
    }

    /**
     * Destroy a schedule belonging to this period.
     */
    public function destroySchedule(int $id, int $scheduleId): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);
        $schedule = $period->schedules()->findOrFail($scheduleId);
        $schedule->delete();

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'timeline'])
            ->with('success', 'Jadwal tahapan seleksi berhasil dihapus.');
    }

    /**
     * Update requirements configuration for the period (bulk save).
     */
    public function updateRequirements(Request $request, int $id): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        $activeReqIds = $request->input('active_requirements', []);
        $mandatoryReqIds = $request->input('mandatory_requirements', []);

        $allRequirements = Requirement::all();
        $syncData = [];

        foreach ($allRequirements as $req) {
            $isActive = in_array((string) $req->id, array_map('strval', $activeReqIds), true);
            $isMandatory = in_array((string) $req->id, array_map('strval', $mandatoryReqIds), true);

            $syncData[$req->id] = [
                'is_active' => $isActive,
                'is_mandatory' => $isMandatory,
            ];
        }

        $period->requirements()->sync($syncData);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'requirements'])
            ->with('success', 'Pengaturan persyaratan berkas dokumen periode berhasil disimpan.');
    }

    /**
     * Add a new requirement document and link to this period.
     */
    public function storeRequirementForPeriod(Request $request, int $id): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'allowed_types' => ['nullable', 'string'],
            'max_size_mb' => ['required', 'numeric', 'min:0.5', 'max:50'],
            'is_mandatory' => ['nullable', 'boolean'],
        ]);

        $code = ! empty($validated['code'])
            ? \Illuminate\Support\Str::slug($validated['code'], '_')
            : \Illuminate\Support\Str::slug($validated['title'], '_');

        $rawTypes = $validated['allowed_types'] ?? 'pdf,jpg,png';
        $typesArray = array_values(array_filter(array_map('trim', explode(',', str_replace([' ', '.'], '', strtolower($rawTypes))))));
        if (empty($typesArray)) {
            $typesArray = ['pdf', 'jpg', 'png'];
        }

        $maxSizeKb = (int) ($validated['max_size_mb'] * 1024);

        $req = Requirement::firstOrCreate(
            ['code' => $code],
            [
                'title' => $validated['title'],
                'description' => $validated['description'] ?? 'Dokumen persyaratan pendaftaran mahasiswa internasional.',
                'allowed_types' => $typesArray,
                'max_size_kb' => $maxSizeKb,
                'is_mandatory' => $request->boolean('is_mandatory', true),
                'is_active' => true,
                'order_number' => Requirement::count() + 1,
            ]
        );

        $period->requirements()->syncWithoutDetaching([
            $req->id => [
                'is_mandatory' => $request->boolean('is_mandatory', true),
                'is_active' => true,
            ],
        ]);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'requirements'])
            ->with('success', 'Dokumen persyaratan "'.$req->title.'" berhasil ditambahkan ke periode.');
    }

    /**
     * Update an existing requirement document details.
     */
    public function updateRequirementForPeriod(Request $request, int $id, int $requirementId): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);
        $req = Requirement::findOrFail($requirementId);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'allowed_types' => ['nullable', 'string'],
            'max_size_mb' => ['required', 'numeric', 'min:0.5', 'max:50'],
            'is_mandatory' => ['nullable', 'boolean'],
        ]);

        $rawTypes = $validated['allowed_types'] ?? 'pdf,jpg,png';
        $typesArray = array_values(array_filter(array_map('trim', explode(',', str_replace([' ', '.'], '', strtolower($rawTypes))))));
        if (empty($typesArray)) {
            $typesArray = ['pdf', 'jpg', 'png'];
        }

        $maxSizeKb = (int) ($validated['max_size_mb'] * 1024);

        $req->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? $req->description,
            'allowed_types' => $typesArray,
            'max_size_kb' => $maxSizeKb,
            'is_mandatory' => $request->boolean('is_mandatory'),
        ]);

        $period->requirements()->updateExistingPivot($requirementId, [
            'is_mandatory' => $request->boolean('is_mandatory'),
        ]);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'requirements'])
            ->with('success', 'Persyaratan "'.$req->title.'" berhasil diperbarui.');
    }

    /**
     * Quick toggle mandatory status of a requirement in this period.
     */
    public function toggleRequirementMandatory(Request $request, int $id, int $requirementId): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);
        $currentPivot = $period->requirements()->where('requirement_id', $requirementId)->first()?->pivot;

        $newStatus = ! ($currentPivot ? (bool) $currentPivot->is_mandatory : true);

        $period->requirements()->updateExistingPivot($requirementId, [
            'is_mandatory' => $newStatus,
        ]);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'requirements'])
            ->with('success', 'Status dokumen berhasil diubah menjadi ' . ($newStatus ? 'Wajib' : 'Opsional') . '.');
    }

    /**
     * Detach requirement from period.
     */
    public function removeRequirementFromPeriod(int $id, int $requirementId): RedirectResponse
    {
        $period = AcademicPeriod::findOrFail($id);
        $period->requirements()->detach($requirementId);

        return redirect()->route('admin.periods.configure', ['id' => $id, 'tab' => 'requirements'])
            ->with('success', 'Persyaratan dokumen berhasil dilepas dari periode ini.');
    }

    /**
     * Duplicate configuration settings (schedules, study programs, requirements) from another period.
     */
    public function copySettings(Request $request, int $target_period_id): RedirectResponse
    {
        $targetPeriod = AcademicPeriod::findOrFail($target_period_id);

        $validated = $request->validate([
            'source_period_id' => ['required', 'exists:academic_periods,id', 'different:target_period_id'],
        ], [
            'source_period_id.required' => 'Pilih periode sumber yang ingin diduplikasi konfigurasinya.',
            'source_period_id.different' => 'Periode sumber tidak boleh sama dengan periode target.',
        ]);

        $sourcePeriod = AcademicPeriod::findOrFail($validated['source_period_id']);

        $targetPeriod->cloneSettingsFrom($sourcePeriod);

        return redirect()->route('admin.periods.configure', $targetPeriod->id)
            ->with('success', 'Konfigurasi berhasil diduplikasi dari "'.$sourcePeriod->name.'".');
    }
}
