@extends('layouts.app')

@section('title', $article->title . ' - News Update UINSSC')

@section('content')
<!-- Reusable Hero Banner -->
<x-hero-banner
    title="News Detail"
    tagline="The First Cyber Islamic University in Indonesia"
    :breadcrumbs="[
        'News Update' => route('news.index'),
        Str::limit($article->title, 25) => null
    ]"
/>

<div class="py-12 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- ==============================================
                 KOLOM KIRI: DETAIL ARTIKEL LENGKAP (8 KOLOM)
            =============================================== -->
            <main class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
                <!-- Back Link -->
                <div class="mb-6">
                    <a
                        href="{{ route('news.index') }}"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#335384] transition"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Indeks Berita</span>
                    </a>
                </div>

                <!-- Judul Artikel -->
                <h1 class="text-2xl sm:text-3xl font-black text-[#1e3a5f] leading-tight mb-4">
                    {{ $article->title }}
                </h1>

                <!-- Meta Informasi Bar -->
                <div class="flex flex-wrap items-center gap-y-2 gap-x-4 text-xs text-slate-500 font-medium pb-5 border-b border-slate-100 mb-6">
                    <!-- User / Author -->
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-[#335384]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="font-bold text-slate-700">{{ $article->author ?? 'International Office' }}</span>
                    </span>

                    <!-- Category -->
                    <a
                        href="{{ route('news.index', ['category' => $article->category]) }}"
                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md font-bold bg-[#335384] text-white hover:bg-[#1e3a5f] transition text-[11px]"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                        <span>{{ $article->category }}</span>
                    </a>

                    <!-- Published Date -->
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <time datetime="{{ ($article->published_at ?? $article->created_at)->toIso8601String() }}">
                            {{ ($article->published_at ?? $article->created_at)->format('d F Y, H:i') }} WIB
                        </time>
                    </span>
                </div>

                <!-- Featured Thumbnail -->
                <div class="rounded-2xl overflow-hidden mb-8 aspect-[16/9] bg-slate-100 shadow-xs">
                    <img
                        src="{{ $article->thumbnail_url }}"
                        alt="{{ $article->title }}"
                        class="w-full h-full object-cover"
                    />
                </div>

                <!-- Excerpt Quote / Lead paragraph -->
                @if ($article->excerpt)
                    <div class="p-4 mb-6 bg-slate-50 border-l-4 border-[#335384] rounded-r-xl text-slate-700 italic text-sm font-medium leading-relaxed">
                        {{ $article->excerpt }}
                    </div>
                @endif

                <!-- Article Content -->
                <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed space-y-4 text-sm sm:text-base">
                    {!! nl2br(e($article->content)) !!}
                </div>

                <!-- Bottom Action & Share -->
                <div class="mt-10 pt-6 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span>Bagikan artikel:</span>
                        <a
                            href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' ' . url()->current()) }}"
                            target="_blank"
                            class="p-2 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition"
                            title="Share to WhatsApp"
                        >
                            WhatsApp
                        </a>
                        <a
                            href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}"
                            target="_blank"
                            class="p-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition"
                            title="Share to X"
                        >
                            Twitter / X
                        </a>
                    </div>

                    <a
                        href="{{ route('admission') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#065f46] text-white hover:bg-[#044e3a] text-xs font-bold rounded-xl shadow-xs transition"
                    >
                        <span>Daftar Mahasiswa Asing</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </main>

            <!-- ==============================================
                 KOLOM KANAN: SIDEBAR WIDGETS (4 KOLOM)
            =============================================== -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

                <!-- Widget 1: CATEGORY (Sesuai Tampilan Screenshot) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b-2 border-[#335384]">
                        <h3 class="text-sm font-extrabold text-[#1e3a5f] uppercase tracking-wider flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#335384]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span>CATEGORY</span>
                        </h3>
                    </div>

                    <ul class="space-y-2 text-xs font-semibold text-slate-700">
                        @foreach ($categories as $catName => $count)
                            <li>
                                <a
                                    href="{{ route('news.index', ['category' => $catName]) }}"
                                    class="flex items-center justify-between py-2 px-3 rounded-xl hover:bg-slate-50 hover:text-[#335384] transition"
                                >
                                    <span class="flex items-center gap-1.5">
                                        <span class="text-[#335384] font-mono font-bold">&gt;</span>
                                        <span>{{ $catName }}</span>
                                    </span>
                                    <span class="text-[11px] font-mono text-slate-400">
                                        ({{ $count }})
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Widget 2: RECENT POSTS (Layout Flex Horizontal Sesuai Screenshot) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b-2 border-[#335384]">
                        <h3 class="text-sm font-extrabold text-[#1e3a5f] uppercase tracking-wider flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#335384]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>RECENT POSTS</span>
                        </h3>
                    </div>

                    <div class="divide-y divide-slate-100 space-y-3">
                        @forelse ($recentPosts as $recent)
                            <div class="pt-3 first:pt-0">
                                <a href="{{ route('news.show', $recent->slug) }}" class="flex items-center gap-3.5 group">
                                    <!-- Foto Thumbnail Kecil di Kiri -->
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden shrink-0 bg-slate-100 border border-slate-200 shadow-2xs">
                                        <img
                                            src="{{ $recent->thumbnail_url }}"
                                            alt="{{ $recent->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-200"
                                            loading="lazy"
                                        />
                                    </div>

                                    <!-- Judul Berita & Tanggal di Kanan -->
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-xs font-bold text-[#1e3a5f] group-hover:text-[#335384] transition line-clamp-2 leading-snug">
                                            {{ $recent->title }}
                                        </h4>
                                        <div class="flex items-center gap-1.5 text-[10px] text-slate-400 font-medium mt-1">
                                            <svg class="w-3 h-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <time datetime="{{ ($recent->published_at ?? $recent->created_at)->toIso8601String() }}">
                                                {{ ($recent->published_at ?? $recent->created_at)->format('d F Y') }}
                                            </time>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 py-3 text-center">Belum ada artikel terbaru lainnya.</p>
                        @endforelse
                    </div>
                </div>

            </aside>
        </div>
    </div>
</div>
@endsection
