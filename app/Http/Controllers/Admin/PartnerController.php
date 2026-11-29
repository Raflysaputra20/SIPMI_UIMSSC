<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MobilityProgram;
use App\Models\Partner;
use App\Models\Partnership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PartnerController extends Controller
{
    /**
     * Display a listing of partners with optional country filter.
     */
    public function index(Request $request): View
    {
        $query = Partner::latest();

        if ($request->filled('country')) {
            $query->where('country', $request->string('country')->toString());
        }

        if ($request->filled('partnership_type')) {
            $query->where('partnership_type', $request->string('partnership_type')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('institution_name', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $partners = $query->paginate(12)->withQueryString();
        $countries = Partner::distinct()->pluck('country')->filter()->values();

        // Kompatibilitas dengan view mobility lama jika dipanggil
        $partnerships = $partners;
        $programs = class_exists(MobilityProgram::class) ? MobilityProgram::latest()->get() : collect();

        return view('admin.mobility.index', compact('partners', 'countries', 'partnerships', 'programs'));
    }

    /**
     * Store a newly created partner.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'institution_name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'partnership_type' => ['nullable', 'string', 'max:100'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,svg', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $validated['partnership_type'] = $validated['partnership_type'] ?? 'MoU';
        $validated['is_active'] = $request->boolean('is_active', true);

        Partner::create($validated);

        // Sinkronkan ke tabel partnerships lama jika ada
        try {
            Partnership::create([
                'partner_name' => $validated['institution_name'],
                'country' => $validated['country'],
                'logo' => $validated['logo'] ?? null,
                'mou_status' => 'Active',
                'program_type' => $validated['partnership_type'],
                'website' => $validated['website_url'] ?? null,
                'is_active' => $validated['is_active'],
            ]);
        } catch (\Throwable $e) {
            // Ignore
        }

        return redirect()->route('admin.partners.index')->with('success', 'Mitra internasional baru berhasil ditambahkan.');
    }

    /**
     * Update the specified partner.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $partner = Partner::findOrFail($id);

        $validated = $request->validate([
            'institution_name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'partnership_type' => ['nullable', 'string', 'max:100'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,svg', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($partner->logo && Storage::disk('public')->exists($partner->logo)) {
                Storage::disk('public')->delete($partner->logo);
            }
            $validated['logo'] = $request->file('logo')->store('partners', 'public');
        }

        if ($request->has('is_active')) {
            $validated['is_active'] = $request->boolean('is_active');
        }

        $partner->update($validated);

        return redirect()->route('admin.partners.index')->with('success', 'Data mitra internasional "'.$partner->institution_name.'" berhasil diperbarui.');
    }

    /**
     * Remove the specified partner.
     */
    public function destroy(int $id): RedirectResponse
    {
        $partner = Partner::findOrFail($id);

        if ($partner->logo && Storage::disk('public')->exists($partner->logo)) {
            Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return redirect()->route('admin.partners.index')->with('success', 'Data mitra internasional berhasil dihapus.');
    }
}

