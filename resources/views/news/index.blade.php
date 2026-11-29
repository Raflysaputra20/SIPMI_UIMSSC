@extends('layouts.app')

@section('title', 'News Update - International Office UIN Siber Cirebon')

@section('content')
<!-- Reusable Hero Banner -->
<x-hero-banner
    title="News"
    tagline="The First Cyber Islamic University in Indonesia"
    :breadcrumbs="['News Update' => null]"
/>

<!-- Main News Content Container -->
<div class="py-12 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- ==============================================
                 KOLOM KIRI: ARTIKEL UTAMA (8 KOLOM)
            =============================================== -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Category Filter Active Indicator (If filtered) -->
                @if ($selectedCategory)
                    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="text-slate-500 font-medium">Menampilkan kategori:</span>
                            <span class="px-2.5 py-1 rounded-lg font-bold bg-[#335384] text-white">
                                {{ $selectedCategory }}
                            </span>
                        </div>
                        <a
                            href="{{ route('news.index') }}"
                            class="text-xs font-bold text-rose-600 hover:text-rose-800 transition flex items-center gap-1"
                        >
                            <span>Hapus Filter</span>
                            <span>&times;</span>
                        </a>
                    </div>
                @endif

                <!-- News Grid Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @forelse ($news as $item)
                        <article class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-slate-300 transition duration-200 overflow-hidden flex flex-col group">
                            <!-- Thumbnail Foto Kegiatan -->
                            <a href="{{ route('news.show', $item->slug) }}" class="relative block overflow-hidden aspect-[16/10] bg-slate-100">
                                <img
                                    src="{{ $item->thumbnail_url }}"
                                    alt="{{ $item->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                    loading="lazy"
                                />
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-[#335384] text-white shadow-xs">
                                    {{ $item->category }}
                                </span>
                            </a>

                            <!-- Card Body -->
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <!-- Judul Tebal Biru (#1e3a5f / #335384) -->
                                    <h2 class="text-base font-bold text-[#1e3a5f] group-hover:text-[#335384] transition line-clamp-2 leading-snug">
                                        <a href="{{ route('news.show', $item->slug) }}">
                                            {{ $item->title }}
                                        </a>
                                    </h2>

                                    <!-- Meta Baris: Ikon User + Nama, Ikon Folder + Kategori, Ikon Kalender + Tanggal -->
                                    <div class="flex flex-wrap items-center gap-y-1.5 gap-x-3 text-[11px] text-slate-500 font-medium mt-3 pb-3 border-b border-slate-100">
                                        <!-- User / Pembuat -->
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            <span class="truncate max-w-[100px]">{{ $item->author ?? 'International Office' }}</span>
                                        </span>

                                        <!-- Kategori -->
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                            </svg>
                                            <span>{{ $item->category }}</span>
                                        </span>

                                        <!-- Tanggal Format d F Y -->
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <time datetime="{{ ($item->published_at ?? $item->created_at)->toIso8601String() }}">
                                                {{ ($item->published_at ?? $item->created_at)->format('d F Y') }}
                                            </time>
                                        </span>
                                    </div>

                                    <!-- Excerpt / Ringkasan -->
                                    <p class="text-xs text-slate-600 line-clamp-3 mt-3 leading-relaxed">
                                        {{ $item->excerpt ?? Str::limit(strip_tags($item->content), 120) }}
                                    </p>
                                </div>

                                <!-- Tombol Abu-abu "SELENGKAPNYA" -->
                                <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                                    <a
                                        href="{{ route('news.show', $item->slug) }}"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 hover:text-slate-900 rounded-lg transition uppercase tracking-wider shadow-2xs"
                                    >
                                        <span>SELENGKAPNYA</span>
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="sm:col-span-2 bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500">
                            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            <h3 class="text-sm font-bold text-slate-700">Belum Ada Artikel Berita</h3>
                            <p class="text-xs text-slate-400 mt-1">Silakan kunjungi kembali nanti untuk pengumuman dan liputan kegiatan terbaru.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination Links -->
                @if ($news->hasPages())
                    <div class="pt-6">
                        {{ $news->links() }}
                    </div>
                @endif
            </div>

            <!-- ==============================================
                 KOLOM KANAN: SIDEBAR WIDGETS (4 KOLOM)
            =============================================== -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

                <!-- Widget Search Bar -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
                    <form method="GET" action="{{ route('news.index') }}">
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Cari Artikel</label>
                        <div class="relative">
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Ketik kata kunci berita..."
                                class="w-full pl-3.5 pr-10 py-2.5 text-xs border border-slate-200 rounded-xl focus:ring-2 focus:ring-[#335384] focus:border-[#335384] outline-hidden text-slate-800"
                            />
                            <button
                                type="submit"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-[#335384]"
                                title="Cari"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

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
                            @php
                                $isActive = request('category') === $catName;
                            @endphp
                            <li>
                                <a
                                    href="{{ route('news.index', ['category' => $catName]) }}"
                                    class="flex items-center justify-between py-2 px-3 rounded-xl transition {{ $isActive ? 'bg-[#335384] text-white shadow-xs font-bold' : 'hover:bg-slate-50 hover:text-[#335384] text-slate-700' }}"
                                >
                                    <span class="flex items-center gap-1.5">
                                        <span class="{{ $isActive ? 'text-white' : 'text-[#335384]' }} font-mono font-bold">&gt;</span>
                                        <span>{{ $catName }}</span>
                                    </span>
                                    <span class="text-[11px] font-mono {{ $isActive ? 'text-white/90' : 'text-slate-400' }}">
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
                            <p class="text-xs text-slate-400 py-3 text-center">Belum ada artikel terbaru.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Widget Banner Informasi International Admission -->
                <div class="bg-gradient-to-br from-[#1E427B] to-[#065f46] rounded-2xl p-6 text-white text-center shadow-md shadow-blue-950/10">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-emerald-100 uppercase tracking-wider mb-2">
                        Admission 2026/2027
                    </span>
                    <h4 class="text-sm font-extrabold text-white leading-tight mb-2">
                        Tertarik Kuliah di Kampus Siber Islam Pertama di Indonesia?
                    </h4>
                    <p class="text-xs text-emerald-100/90 mb-4 leading-relaxed">
                        Tersedia beasiswa penuh (Global Excellence Scholarship) dan 10 pilihan program studi sarjana.
                    </p>
                    <a
                        href="{{ route('admission') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white text-[#065f46] hover:bg-emerald-50 text-xs font-bold rounded-xl shadow-md transition uppercase tracking-wider"
                    >
                        <span>Daftar Sekarang</span>
                        <span>&rarr;</span>
                    </a>
                </div>

            </aside>
        </div>
    </div>
</div>
@endsection
