<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DownloadDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DocumentCenterController extends Controller
{
    public function index(): View
    {
        $documents = DownloadDocument::latest()->get();

        return view('admin.documents.index', compact('documents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'file_type' => ['required', 'string', 'max:10'],
            'file' => ['nullable', 'file', 'max:20480'],
        ]);

        $validated['slug'] = Str::slug($validated['title']).'-'.time();
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['file_size'] = '1.2 MB';

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $sizeInBytes = $file->getSize();
            $validated['file_size'] = round($sizeInBytes / 1024 / 1024, 1) . ' MB';
            if ($sizeInBytes < 1024 * 1024) {
                $validated['file_size'] = round($sizeInBytes / 1024) . ' KB';
            }
            $validated['file_path'] = $file->store('downloads/documents', 'public');
            $validated['file_type'] = strtoupper($file->getClientOriginalExtension());
        }

        DownloadDocument::create($validated);

        return back()->with('success', 'Dokumen unduhan baru berhasil dipublikasikan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $document = DownloadDocument::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'file_type' => ['required', 'string', 'max:10'],
            'file' => ['nullable', 'file', 'max:20480'],
        ]);

        if ($request->hasFile('file')) {
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }
            $file = $request->file('file');
            $sizeInBytes = $file->getSize();
            $validated['file_size'] = round($sizeInBytes / 1024 / 1024, 1) . ' MB';
            if ($sizeInBytes < 1024 * 1024) {
                $validated['file_size'] = round($sizeInBytes / 1024) . ' KB';
            }
            $validated['file_path'] = $file->store('downloads/documents', 'public');
            $validated['file_type'] = strtoupper($file->getClientOriginalExtension());
        }

        $validated['is_active'] = $request->boolean('is_active');

        $document->update($validated);

        return back()->with('success', 'Dokumen "'.$document->title.'" berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $document = DownloadDocument::findOrFail($id);
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
