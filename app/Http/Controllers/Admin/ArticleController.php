<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Display listing of articles.
     */
    public function index(): View
    {
        $articles = Article::with('author')->latest()->paginate(10);
        $posts = $articles; // Kompatibilitas view

        return view('admin.posts.index', compact('articles', 'posts'));
    }

    /**
     * Show form to create new article.
     */
    public function create(): View
    {
        return view('admin.posts.create');
    }

    /**
     * Store newly created article with thumbnail upload and auto slug.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:3072'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']).'-'.time();
        $validated['category'] = $validated['category'] ?? 'News';
        $validated['author_id'] = auth()->id();
        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        $article = Article::create($validated);

        // Sinkronkan juga ke tabel posts agar landing page publik tetap membaca
        try {
            Post::create([
                'title' => $article->title,
                'slug' => $article->slug,
                'category' => $article->category,
                'author' => auth()->user()?->name ?? 'International Office',
                'thumbnail' => $article->thumbnail,
                'content' => $article->content,
                'is_published' => $article->is_published,
                'published_at' => $article->published_at,
            ]);
        } catch (\Throwable $e) {
            // Ignore if duplicate or schema diff
        }

        return redirect()->route('admin.articles.index')->with('success', 'Berita & Artikel baru berhasil diterbitkan.');
    }

    /**
     * Show form to edit article.
     */
    public function edit(int $id): View
    {
        $article = Article::findOrFail($id);

        return view('admin.posts.edit', compact('article'));
    }

    /**
     * Update existing article.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:3072'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        if ($request->has('is_published')) {
            $validated['is_published'] = $request->boolean('is_published');
            $validated['published_at'] = $validated['is_published'] ? ($article->published_at ?? now()) : null;
        }

        $article->update($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Berita & Artikel berhasil diperbarui.');
    }

    /**
     * Remove article from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $article = Article::findOrFail($id);

        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Berita & Artikel berhasil dihapus.');
    }
}

