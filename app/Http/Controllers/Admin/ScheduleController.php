<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = Schedule::orderBy('order_index', 'asc')->get();

        return view('admin.schedules.index', compact('schedules'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'stage_name' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'date_label' => ['required', 'string', 'max:255'],
            'status_text' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'order_index' => ['required', 'integer', 'min:0'],
            'is_highlighted' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_highlighted'] = $request->boolean('is_highlighted');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['status_text'] = $request->input('status_text', 'Open');

        Schedule::create($validated);

        return back()->with('success', 'Tahapan seleksi baru berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $schedule = Schedule::findOrFail($id);

        $validated = $request->validate([
            'stage_name' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'date_label' => ['required', 'string', 'max:255'],
            'status_text' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'order_index' => ['required', 'integer', 'min:0'],
            'is_highlighted' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_highlighted'] = $request->boolean('is_highlighted');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['status_text'] = $request->input('status_text', $schedule->status_text ?? 'Open');

        $schedule->update($validated);

        return back()->with('success', 'Jadwal tahapan "'.$schedule->stage_name.'" berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return back()->with('success', 'Tahapan seleksi berhasil dihapus.');
    }
}
