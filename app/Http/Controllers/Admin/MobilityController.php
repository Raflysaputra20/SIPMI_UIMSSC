<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MobilityProgram;
use App\Models\Partnership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MobilityController extends Controller
{
    public function index(): View
    {
        $partnerships = Partnership::latest()->get();
        $programs = MobilityProgram::latest()->get();

        return view('admin.mobility.index', compact('partnerships', 'programs'));
    }

    public function storePartner(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'partner_name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'mou_status' => ['required', 'string', 'max:100'],
            'program_type' => ['required', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('partnerships', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        Partnership::create($validated);

        return back()->with('success', 'Mitra internasional baru berhasil ditambahkan.');
    }

    public function updatePartner(Request $request, int $id): RedirectResponse
    {
        $partner = Partnership::findOrFail($id);

        $validated = $request->validate([
            'partner_name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'mou_status' => ['required', 'string', 'max:100'],
            'program_type' => ['required', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($partner->logo && Storage::disk('public')->exists($partner->logo)) {
                Storage::disk('public')->delete($partner->logo);
            }
            $validated['logo'] = $request->file('logo')->store('partnerships', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $partner->update($validated);

        return back()->with('success', 'Data mitra "'.$partner->partner_name.'" berhasil diperbarui.');
    }

    public function destroyPartner(int $id): RedirectResponse
    {
        $partner = Partnership::findOrFail($id);
        if ($partner->logo && Storage::disk('public')->exists($partner->logo)) {
            Storage::disk('public')->delete($partner->logo);
        }
        $partner->delete();

        return back()->with('success', 'Mitra internasional berhasil dihapus.');
    }

    public function storeProgram(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'string', 'max:100'],
            'target_quota' => ['required', 'integer', 'min:1'],
            'deadline' => ['nullable', 'date'],
            'requirements' => ['nullable', 'string'],
            'benefits' => ['nullable', 'string'],
        ]);

        $validated['is_open'] = $request->boolean('is_open', true);

        MobilityProgram::create($validated);

        return back()->with('success', 'Program mobilitas baru berhasil ditambahkan.');
    }

    public function updateProgram(Request $request, int $id): RedirectResponse
    {
        $program = MobilityProgram::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'string', 'max:100'],
            'target_quota' => ['required', 'integer', 'min:1'],
            'deadline' => ['nullable', 'date'],
            'requirements' => ['nullable', 'string'],
            'benefits' => ['nullable', 'string'],
        ]);

        $validated['is_open'] = $request->boolean('is_open');

        $program->update($validated);

        return back()->with('success', 'Program mobilitas "'.$program->title.'" berhasil diperbarui.');
    }

    public function destroyProgram(int $id): RedirectResponse
    {
        $program = MobilityProgram::findOrFail($id);
        $program->delete();

        return back()->with('success', 'Program mobilitas berhasil dihapus.');
    }
}
