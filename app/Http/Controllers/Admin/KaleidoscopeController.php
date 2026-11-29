<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kaleidoscope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KaleidoscopeController extends Controller
{
    /**
     * Display a listing of kaleidoscope album items.
     */
    public function index(Request $request): View
    {
        $query = Kaleidoscope::orderBy('year', 'desc')->latest();

        if ($request->filled('year')) {
            $query->where('year', $request->input('year'));
        }

        $items = $query->paginate(12)->withQueryString();
        $years = Kaleidoscope::distinct()->orderBy('year', 'desc')->pluck('year');

        return view('admin.kaleidoscopes.index', compact('items', 'years'));
    }

    /**
     * Store a newly created kaleidoscope entry with cover and multiple gallery images.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'year' => ['required'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('kaleidoscope/covers', 'public');
            $validated['image'] = $validated['cover_image'];
        } elseif ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('kaleidoscope/covers', 'public');
            $validated['cover_image'] = $validated['image'];
        }

        // Multiple gallery images
        if ($request->hasFile('gallery_images')) {
            $gallery = [];
            foreach ($request->file('gallery_images') as $file) {
                $gallery[] = $file->store('kaleidoscope/gallery', 'public');
            }
            $validated['gallery_images'] = $gallery;
        }

        $validated['category'] = $validated['category'] ?? 'Delegations';
        $validated['is_published'] = $request->boolean('is_published', true);

        Kaleidoscope::create($validated);

        return redirect()->route('admin.kaleidoscopes.index')->with('success', 'Album kilas balik kegiatan internasional berhasil ditambahkan.');
    }

    /**
     * Update the specified kaleidoscope entry.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $item = Kaleidoscope::findOrFail($id);

        $validated = $request->validate([
            'year' => ['required'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($item->cover_image && Storage::disk('public')->exists($item->cover_image)) {
                Storage::disk('public')->delete($item->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('kaleidoscope/covers', 'public');
            $validated['image'] = $validated['cover_image'];
        } elseif ($request->hasFile('image')) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $validated['image'] = $request->file('image')->store('kaleidoscope/covers', 'public');
            $validated['cover_image'] = $validated['image'];
        }

        if ($request->hasFile('gallery_images')) {
            $gallery = $item->gallery_images ?? [];
            foreach ($request->file('gallery_images') as $file) {
                $gallery[] = $file->store('kaleidoscope/gallery', 'public');
            }
            $validated['gallery_images'] = $gallery;
        }

        $item->update($validated);

        return redirect()->route('admin.kaleidoscopes.index')->with('success', 'Dokumentasi peristiwa "'.$item->title.'" berhasil diperbarui.');
    }

    /**
     * Remove the specified kaleidoscope entry.
     */
    public function destroy(int $id): RedirectResponse
    {
        $item = Kaleidoscope::findOrFail($id);

        if ($item->cover_image && Storage::disk('public')->exists($item->cover_image)) {
            Storage::disk('public')->delete($item->cover_image);
        }
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        if (! empty($item->gallery_images)) {
            foreach ($item->gallery_images as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }

        $item->delete();

        return redirect()->route('admin.kaleidoscopes.index')->with('success', 'Kilas balik berhasil dihapus.');
    }
}
