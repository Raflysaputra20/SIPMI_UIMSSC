<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::withCount('applications')->latest()->get();

        return view('admin.programs.index', compact('programs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:study_programs,code'],
            'name' => ['required', 'string', 'max:255'],
            'faculty' => ['required', 'string', 'max:255'],
            'degree_level' => ['required', Rule::in(['Bachelor', 'Master', 'Doctorate', 'Cyber PJJ'])],
            'degree_title' => ['required', 'string', 'max:100'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'duration' => ['required', 'string', 'max:100'],
            'language' => ['required', 'string', 'max:100'],
            'quota' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['accreditation'] = $validated['accreditation'] ?? 'Unggul / A';

        StudyProgram::create($validated);

        return back()->with('success', 'Program studi baru berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $program = StudyProgram::findOrFail($id);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('study_programs', 'code')->ignore($program->id)],
            'name' => ['required', 'string', 'max:255'],
            'faculty' => ['required', 'string', 'max:255'],
            'degree_level' => ['required', Rule::in(['Bachelor', 'Master', 'Doctorate', 'Cyber PJJ'])],
            'degree_title' => ['required', 'string', 'max:100'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'duration' => ['required', 'string', 'max:100'],
            'language' => ['required', 'string', 'max:100'],
            'quota' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['accreditation'] = $validated['accreditation'] ?? $program->accreditation;

        $program->update($validated);

        return back()->with('success', 'Program studi "'.$program->name.'" berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $program = StudyProgram::findOrFail($id);
        $program->delete();

        return back()->with('success', 'Program studi berhasil dihapus.');
    }
}
