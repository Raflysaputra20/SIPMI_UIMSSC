<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::latest()->get();

        return view('admin.posts.index', compact('posts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(['news', 'announcement', 'Event', 'Announcement', 'kaleidoscope', 'mobility'])],
            'author' => ['nullable', 'string', 'max:150'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:3072'],
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('posts/thumbnails', 'public');
        }

        $validated['author'] = $validated['author'] ?? 'International Office';
        $validated['slug'] = Str::slug($validated['title']).'-'.time();
        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        Post::create($validated);

        return back()->with('success', 'Berita/Pengumuman baru berhasil diterbitkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(['news', 'announcement', 'Event', 'Announcement', 'kaleidoscope', 'mobility'])],
            'author' => ['nullable', 'string', 'max:150'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:3072'],
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail && ! str_starts_with($post->thumbnail, 'http') && Storage::disk('public')->exists($post->thumbnail)) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('posts/thumbnails', 'public');
        }

        $validated['is_published'] = $request->boolean('is_published');
        if ($validated['is_published'] && ! $post->published_at) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        return back()->with('success', 'Berita "'.$post->title.'" berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        if ($post->thumbnail && ! str_starts_with($post->thumbnail, 'http') && Storage::disk('public')->exists($post->thumbnail)) {
            Storage::disk('public')->delete($post->thumbnail);
        }
        $post->delete();

        return back()->with('success', 'Berita/Pengumuman berhasil dihapus.');
    }
}
