<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Display a listing of news and updates with categories & recent posts.
     */
    public function index(Request $request): View
    {
        $query = Post::published()->latest('published_at');

        // Optional filter by Category
        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        // Optional search
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $news = $query->paginate(6)->withQueryString();

        // Dynamic categories with real counts from database
        $categoryCounts = Post::published()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        // Ensure primary IOP categories exist with baseline counts
        $categories = [
            'Event' => $categoryCounts->get('Event', 0),
            'Announcement' => $categoryCounts->get('Announcement', 0),
        ];

        // Also add other existing categories if present
        foreach ($categoryCounts as $catName => $count) {
            if (! isset($categories[$catName])) {
                $categories[$catName] = $count;
            }
        }

        // 3 - 5 Recent Posts for sidebar
        $recentPosts = Post::published()
            ->latest('published_at')
            ->take(5)
            ->get();

        $selectedCategory = $request->input('category');

        return view('news.index', compact('news', 'categories', 'recentPosts', 'selectedCategory'));
    }

    /**
     * Display detail of a specific news article.
     */
    public function show(string $slug): View
    {
        $article = Post::published()
            ->where('slug', $slug)
            ->firstOrFail();

        // Dynamic categories with counts
        $categoryCounts = Post::published()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $categories = [
            'Event' => $categoryCounts->get('Event', 0),
            'Announcement' => $categoryCounts->get('Announcement', 0),
        ];

        foreach ($categoryCounts as $catName => $count) {
            if (! isset($categories[$catName])) {
                $categories[$catName] = $count;
            }
        }

        // Recent posts excluding current article
        $recentPosts = Post::published()
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('news.show', compact('article', 'categories', 'recentPosts'));
    }
}
