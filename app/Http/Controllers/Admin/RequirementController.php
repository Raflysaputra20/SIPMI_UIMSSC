<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationDocument;
use App\Models\Requirement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RequirementController extends Controller
{
    /**
     * Display a listing of all admission requirements.
     */
    public function index(): View
    {
        $requirements = Requirement::orderBy('order_number', 'asc')->get();

        $stats = [
            'total' => $requirements->count(),
            'active' => $requirements->where('is_active', true)->count(),
            'mandatory' => $requirements->where('is_mandatory', true)->count(),
            'optional' => $requirements->where('is_mandatory', false)->count(),
        ];

        return view('admin.requirements.index', compact('requirements', 'stats'));
    }

    /**
     * Show the form for creating a new requirement.
     */
    public function create(): View
    {
        $nextOrder = (Requirement::max('order_number') ?? 0) + 1;

        $requirement = new Requirement([
            'order_number' => $nextOrder,
            'max_size_kb' => 2048,
            'is_mandatory' => true,
            'is_active' => true,
            'allowed_types' => ['pdf', 'jpg', 'png'],
        ]);

        return view('admin.requirements.form', [
            'requirement' => $requirement,
            'isEdit' => false,
        ]);
    }

    /**
     * Store a newly created requirement in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:100', 'unique:requirements,code'],
            'description' => ['nullable', 'string'],
            'allowed_types' => ['required', 'array', 'min:1'],
            'allowed_types.*' => ['string', 'in:pdf,jpg,png,docx,jpeg'],
            'max_size_kb' => ['required', 'integer', 'min:100', 'max:20480'],
            'order_number' => ['required', 'integer', 'min:1'],
        ], [
            'title.required' => 'Judul persyaratan wajib diisi.',
            'allowed_types.required' => 'Pilih minimal satu format file yang diizinkan.',
            'max_size_kb.required' => 'Batas maksimal ukuran file wajib ditentukan.',
            'order_number.required' => 'Nomor urut tampil wajib diisi.',
        ]);

        // Generate unique code if not provided
        $code = $request->filled('code')
            ? Str::slug($request->string('code')->toString(), '_')
            : Str::slug($request->string('title')->toString(), '_');

        if (empty($code)) {
            $code = 'doc_'.time();
        }

        // Ensure code uniqueness
        $originalCode = $code;
        $counter = 1;
        while (Requirement::withTrashed()->where('code', $code)->exists()) {
            $code = $originalCode.'_'.$counter++;
        }

        $validated['code'] = $code;
        $validated['is_mandatory'] = $request->boolean('is_mandatory');
        $validated['is_active'] = $request->boolean('is_active', true);

        Requirement::create($validated);

        return redirect()
            ->route('admin.requirements.index')
            ->with('success', 'Persyaratan pendaftaran "'.$validated['title'].'" berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified requirement.
     */
    public function edit(int $id): View
    {
        $requirement = Requirement::findOrFail($id);

        return view('admin.requirements.form', [
            'requirement' => $requirement,
            'isEdit' => true,
        ]);
    }

    /**
     * Update the specified requirement in storage.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $requirement = Requirement::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', Rule::unique('requirements', 'code')->ignore($requirement->id)],
            'description' => ['nullable', 'string'],
            'allowed_types' => ['required', 'array', 'min:1'],
            'allowed_types.*' => ['string', 'in:pdf,jpg,png,docx,jpeg'],
            'max_size_kb' => ['required', 'integer', 'min:100', 'max:20480'],
            'order_number' => ['required', 'integer', 'min:1'],
        ], [
            'title.required' => 'Judul persyaratan wajib diisi.',
            'code.required' => 'Kode identifikasi berkas wajib diisi.',
            'allowed_types.required' => 'Pilih minimal satu format file yang diizinkan.',
        ]);

        $validated['code'] = Str::slug($validated['code'], '_');
        $validated['is_mandatory'] = $request->boolean('is_mandatory');
        $validated['is_active'] = $request->boolean('is_active');

        $requirement->update($validated);

        return redirect()
            ->route('admin.requirements.index')
            ->with('success', 'Persyaratan "'.$requirement->title.'" berhasil diperbarui.');
    }

    /**
     * Remove the specified requirement from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $requirement = Requirement::findOrFail($id);

        // Check if there are uploaded student files associated with this requirement code
        $associatedUploadsCount = ApplicationDocument::where('document_type', $requirement->code)->count();

        $requirement->delete();

        if ($associatedUploadsCount > 0) {
            return redirect()
                ->route('admin.requirements.index')
                ->with('success', 'Persyaratan "'.$requirement->title.'" telah dinonaktifkan/dihapus. Berkas '.$associatedUploadsCount.' mahasiswa terkait tetap aman tersimpan.');
        }

        return redirect()
            ->route('admin.requirements.index')
            ->with('success', 'Persyaratan "'.$requirement->title.'" berhasil dihapus.');
    }

    /**
     * Quick toggle is_active status.
     */
    public function toggleStatus(int $id): RedirectResponse
    {
        $requirement = Requirement::findOrFail($id);
        $requirement->is_active = ! $requirement->is_active;
        $requirement->save();

        $statusText = $requirement->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', 'Status persyaratan "'.$requirement->title.'" berhasil '.$statusText.'.');
    }

    /**
     * Move requirement order up or down.
     */
    public function reorder(Request $request, int $id, string $direction): RedirectResponse
    {
        $requirement = Requirement::findOrFail($id);
        $currentOrder = $requirement->order_number;

        if ($direction === 'up' && $currentOrder > 1) {
            $prev = Requirement::where('order_number', '<', $currentOrder)
                ->orderBy('order_number', 'desc')
                ->first();

            if ($prev) {
                $prevOrder = $prev->order_number;
                $prev->update(['order_number' => $currentOrder]);
                $requirement->update(['order_number' => $prevOrder]);
            } else {
                $requirement->update(['order_number' => max(1, $currentOrder - 1)]);
            }
        } elseif ($direction === 'down') {
            $next = Requirement::where('order_number', '>', $currentOrder)
                ->orderBy('order_number', 'asc')
                ->first();

            if ($next) {
                $nextOrder = $next->order_number;
                $next->update(['order_number' => $currentOrder]);
                $requirement->update(['order_number' => $nextOrder]);
            } else {
                $requirement->update(['order_number' => $currentOrder + 1]);
            }
        }

        return back()->with('success', 'Urutan persyaratan berhasil diperbarui.');
    }
}
