@extends('layouts.app')

@section('title', 'Kaleidoscope - Retrospective of International Milestones & Highlights')

@section('content')
<div
    x-data="{
        activeFilter: '{{ $initialFilter ?? 'all' }}',
        lightboxOpen: false,
        activeItem: null,
        currentIndex: 0,
        items: {{ Js::from($items) }},

        get filteredItems() {
            if (this.activeFilter === 'all') {
                return this.items;
            }
            if (this.activeFilter === '2025' || this.activeFilter === '2024') {
                return this.items.filter(item => String(item.year) === String(this.activeFilter));
            }
            return this.items.filter(item => item.category.toLowerCase() === this.activeFilter.toLowerCase());
        },

        countFor(filterKey) {
            if (filterKey === 'all') return this.items.length;
            if (filterKey === '2025' || filterKey === '2024') {
                return this.items.filter(item => String(item.year) === String(filterKey)).length;
            }
            return this.items.filter(item => item.category.toLowerCase() === filterKey.toLowerCase()).length;
        },

        openLightbox(item) {
            this.activeItem = item;
            this.currentIndex = this.filteredItems.findIndex(i => i.id === item.id);
            this.lightboxOpen = true;
            document.body.classList.add('overflow-hidden');
        },

        closeLightbox() {
            this.lightboxOpen = false;
            this.activeItem = null;
            document.body.classList.remove('overflow-hidden');
        },

        nextItem() {
            if (this.filteredItems.length === 0) return;
            this.currentIndex = (this.currentIndex + 1) % this.filteredItems.length;
            this.activeItem = this.filteredItems[this.currentIndex];
        },

        prevItem() {
            if (this.filteredItems.length === 0) return;
            this.currentIndex = (this.currentIndex - 1 + this.filteredItems.length) % this.filteredItems.length;
            this.activeItem = this.filteredItems[this.currentIndex];
        }
    }"
    @keydown.escape.window="closeLightbox()"
    @keydown.arrow-right.window="lightboxOpen ? nextItem() : null"
    @keydown.arrow-left.window="lightboxOpen ? prevItem() : null"
    class="min-h-screen bg-slate-50 text-slate-800"
>
    <!-- =========================================================
         1. HERO BANNER SECTION
         ========================================================= -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#102852] via-[#1e3a5f] to-[#044e3a] text-white pt-12 pb-20 lg:pt-16 lg:pb-28">
        <!-- Ambient background motifs & glowing radial orbs -->
        <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(rgba(255,255,255,0.2) 1px, transparent 1px); background-size: 28px 28px;"></div>
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 -right-32 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-300 mb-6">
                <a href="{{ route('home') }}" class="hover:text-white transition flex items-center gap-1">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Home</span>
                </a>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-300 font-semibold">Kaleidoscope</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Left: Hero Headline & Subtitle -->
                <div class="lg:col-span-8 space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-semibold tracking-wide uppercase">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Year in Review & Global Milestones</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                        Kaleidoscope
                    </h1>

                    <p class="text-base sm:text-lg md:text-xl text-slate-200 font-normal leading-relaxed max-w-3xl">
                        A Visual Journey and Retrospective of UINSSC's International Milestones & Highlights.
                    </p>

                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl">
                        Discover memorable moments of cross-border diplomacy, student mobility, international academic MoUs, and rich cultural collaborations orchestrated by the International Office of Universitas Islam Negeri Siber Syekh Nurjati Cirebon.
                    </p>

                    <!-- Quick Action Anchor -->
                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        <a href="#gallery-section" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm shadow-lg shadow-emerald-950/30 transition hover:-translate-y-0.5 active:translate-y-0">
                            <span>Explore Gallery</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                            </svg>
                        </a>
                        <a href="#download-report-section" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-semibold text-sm backdrop-blur-xs transition">
                            <svg class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Annual Report (PDF)</span>
                        </a>
                    </div>
                </div>

                <!-- Right: Stat Metric Cards -->
                <div class="lg:col-span-4 grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 shadow-xl">
                        <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400">
                            {{ $stats['total_milestones'] }}+
                        </div>
                        <div class="text-xs sm:text-sm font-semibold text-white mt-1">Documented Highlights</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">Key international events</div>
                    </div>

                    <div class="p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 shadow-xl">
                        <div class="text-2xl sm:text-3xl font-extrabold text-teal-300">
                            {{ $stats['partner_countries'] }}+
                        </div>
                        <div class="text-xs sm:text-sm font-semibold text-white mt-1">Partner Countries</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">Across 4 continents</div>
                    </div>

                    <div class="p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 shadow-xl">
                        <div class="text-2xl sm:text-3xl font-extrabold text-amber-300">
                            {{ $stats['international_mous'] }}+
                        </div>
                        <div class="text-xs sm:text-sm font-semibold text-white mt-1">Strategic MoUs</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">Academic & research</div>
                    </div>

                    <div class="p-4 sm:p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 shadow-xl">
                        <div class="text-2xl sm:text-3xl font-extrabold text-blue-300">
                            {{ $stats['global_delegations'] }}+
                        </div>
                        <div class="text-xs sm:text-sm font-semibold text-white mt-1">Global Delegations</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">Inbound & outbound</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         2. FILTER TAHUN & KATEGORI (Sticky Header Under Top Nav)
         ========================================================= -->
    <section id="gallery-section" class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <!-- Section Subtitle & Count -->
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    <h2 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Filter Collection</h2>
                    <span class="text-xs text-slate-500 font-medium">
                        Showing <span class="font-bold text-emerald-700" x-text="filteredItems.length"></span> of <span x-text="items.length"></span> moments
                    </span>
                </div>

                <!-- Tab Filter Horizontal (All, 2025, 2024, Delegations, Cultural Events, MoUs) -->
                @php
                    $filters = [
                        ['key' => 'all', 'label' => 'All Moments'],
                        ['key' => '2025', 'label' => '2025'],
                        ['key' => '2024', 'label' => '2024'],
                        ['key' => 'delegations', 'label' => 'Delegations'],
                        ['key' => 'cultural events', 'label' => 'Cultural Events'],
                        ['key' => 'mous', 'label' => 'MoUs'],
                    ];
                @endphp
                <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto no-scrollbar py-1 w-full sm:w-auto -mx-4 px-4 sm:mx-0 sm:px-0">
                    @foreach($filters as $filter)
                        <button
                            type="button"
                            @click="activeFilter = '{{ $filter['key'] }}'"
                            :class="activeFilter === '{{ $filter['key'] }}'
                                ? 'bg-emerald-700 text-white shadow-sm ring-1 ring-emerald-700'
                                : 'bg-slate-100 hover:bg-slate-200/80 text-slate-700'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition-all duration-150 inline-flex items-center gap-1.5 shrink-0 active:scale-95 cursor-pointer"
                        >
                            <span>{{ $filter['label'] }}</span>
                            <span
                                :class="activeFilter === '{{ $filter['key'] }}' ? 'bg-white/20 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                                class="px-1.5 py-0.2 rounded-full text-[10px] font-bold"
                                x-text="countFor('{{ $filter['key'] }}')"
                            >
                                0
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         3. GRID GALERI KALEIDOSKOP (Masonry / 3 Kolom)
         ========================================================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
        <!-- 3-Column Responsive Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <template x-for="(item, idx) in filteredItems" :key="item.id">
                <article
                    class="group bg-white rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden hover:-translate-y-1"
                >
                    <!-- Card Media / Photo with Zoom Effect on Hover -->
                    <div class="relative w-full aspect-16/10 bg-slate-100 overflow-hidden cursor-pointer" @click="openLightbox(item)">
                        <img
                            :src="item.thumbnail"
                            :alt="item.title"
                            loading="lazy"
                            class="w-full h-full object-cover object-center group-hover:scale-108 transition-transform duration-700 ease-out"
                        />

                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>

                        <!-- Top Badges: Year & Category -->
                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2 pointer-events-none">
                            <!-- Category Badge -->
                            <span
                                :class="{
                                    'bg-blue-600/90 text-white': item.category === 'Delegations',
                                    'bg-purple-600/90 text-white': item.category === 'Cultural Events',
                                    'bg-emerald-600/90 text-white': item.category === 'MoUs',
                                }"
                                class="px-2.5 py-1 rounded-lg text-[11px] font-bold tracking-wide uppercase shadow-sm backdrop-blur-xs"
                                x-text="item.category"
                            ></span>

                            <!-- Year Pill Badge -->
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold bg-slate-900/80 text-amber-300 shadow-sm backdrop-blur-xs flex items-center gap-1">
                                <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                </svg>
                                <span x-text="item.year"></span>
                            </span>
                        </div>

                        <!-- Hover Lightbox Trigger Overlay -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-slate-950/30 backdrop-blur-[2px]">
                            <button
                                type="button"
                                class="px-4 py-2 rounded-xl bg-white/95 text-slate-900 text-xs font-bold shadow-lg flex items-center gap-2 transform translate-y-2 group-hover:translate-y-0 transition-all duration-300"
                            >
                                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                </svg>
                                <span>Preview Photo</span>
                            </button>
                        </div>

                        <!-- Date Badge on Bottom Left of Image -->
                        <div class="absolute bottom-3 left-3 text-white text-xs font-medium drop-shadow-sm flex items-center gap-1.5 pointer-events-none">
                            <svg class="w-3.5 h-3.5 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span x-text="item.date"></span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Location / Venue Tag -->
                            <div class="flex items-center gap-1.5 text-[11px] text-slate-400 font-medium mb-2">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="truncate" x-text="item.location"></span>
                            </div>

                            <!-- Milestone Title -->
                            <h3
                                class="text-base sm:text-lg font-bold text-slate-900 leading-snug group-hover:text-emerald-700 transition cursor-pointer mb-2.5"
                                @click="openLightbox(item)"
                                x-text="item.title"
                            ></h3>

                            <!-- Short Description (1-2 sentences) -->
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3 mb-4" x-text="item.description"></p>
                        </div>

                        <!-- Card Footer: Lightbox Button -->
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                                UINSSC IOP
                            </span>

                            <button
                                type="button"
                                @click="openLightbox(item)"
                                class="text-xs font-bold text-emerald-700 hover:text-emerald-900 inline-flex items-center gap-1 transition group/btn"
                            >
                                <span>Inspect Visual</span>
                                <svg class="w-4 h-4 transform group-hover/btn:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>
            </template>
        </div>

        <!-- Empty State (When no items match the active filter) -->
        <div x-show="filteredItems.length === 0" x-cloak class="text-center py-16 bg-white rounded-2xl border border-slate-200 p-8 max-w-lg mx-auto shadow-xs">
            <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center mb-4">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-1">No moments found</h3>
            <p class="text-xs sm:text-sm text-slate-500 mb-5">There are no milestone photos currently listed under this filter.</p>
            <button
                type="button"
                @click="activeFilter = 'all'"
                class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 transition"
            >
                Reset to All Moments
            </button>
        </div>
    </section>

    <!-- =========================================================
         4. SECTION DOWNLOAD REPORT
         ========================================================= -->
    <section id="download-report-section" class="bg-gradient-to-b from-white to-slate-100 border-t border-slate-200 py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider mb-3">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span>Publications & Archives</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Download Annual Kaleidoscope Report
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed">
                    Gain in-depth institutional insight with comprehensive statistical data, full delegation records, MoU catalogs, and photo archives published by the International Office.
                </p>
            </div>

            <!-- Report Booklet Showcase Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
                @foreach($reports as $report)
                    <div class="relative bg-white rounded-3xl border border-slate-200/90 shadow-lg hover:shadow-xl transition-all duration-300 p-6 sm:p-8 flex flex-col md:flex-row gap-6 items-center">
                        @if($report['is_latest'])
                            <div class="absolute -top-3.5 right-6 px-3 py-1 rounded-full bg-emerald-600 text-white text-[11px] font-extrabold tracking-wider uppercase shadow-md flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-300 animate-ping"></span>
                                <span>Latest Edition</span>
                            </div>
                        @endif

                        <!-- Booklet 3D-Like Thumbnail Cover -->
                        <div class="relative w-44 sm:w-52 shrink-0 aspect-3/4 rounded-2xl overflow-hidden shadow-2xl border-4 border-white bg-slate-900 group">
                            <img
                                src="{{ $report['cover_image'] }}"
                                alt="{{ $report['title'] }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <!-- Overlay Booklet Header -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-slate-950/70 p-4 flex flex-col justify-between text-white">
                                <div class="flex items-center justify-between">
                                    <span class="text-[9px] font-extrabold tracking-widest uppercase bg-emerald-600/90 px-2 py-0.5 rounded">UINSSC</span>
                                    <span class="text-xs font-bold text-amber-300">{{ $report['year'] }}</span>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase font-semibold text-emerald-400 tracking-wider">Annual Report</div>
                                    <div class="text-xs font-extrabold leading-tight text-white line-clamp-2">{{ $report['title'] }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Report Information & Download Button -->
                        <div class="flex-1 flex flex-col justify-between h-full space-y-4 text-left w-full">
                            <div>
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[11px] font-bold">PDF Format</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="text-[11px] text-slate-500 font-medium">{{ $report['pages'] }} Pages</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="text-[11px] text-slate-500 font-medium">{{ $report['file_size'] }}</span>
                                </div>

                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 leading-snug">
                                    {{ $report['title'] }}
                                </h3>

                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    {{ $report['subtitle'] }}
                                </p>

                                <!-- Key Highlights Included -->
                                <div class="mt-3.5 pt-3.5 border-t border-slate-100">
                                    <div class="text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-2">Key Highlights:</div>
                                    <ul class="space-y-1.5 text-xs text-slate-600">
                                        @foreach($report['highlights'] as $highlight)
                                            <li class="flex items-start gap-2">
                                                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                <span>{{ $highlight }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <!-- Action Button: Download Annual Kaleidoscope Report (PDF) -->
                            <div class="pt-2">
                                <a
                                    href="{{ $report['download_url'] }}"
                                    class="w-full inline-flex items-center justify-center gap-2.5 px-5 py-3 rounded-xl bg-gradient-to-r from-[#1e3a5f] to-[#065f46] hover:from-[#184180] hover:to-[#044e3a] text-white font-semibold text-sm shadow-md hover:shadow-lg transition active:scale-98"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    <span>Download Annual Kaleidoscope Report (PDF)</span>
                                </a>
                                <p class="text-[10px] text-slate-400 text-center mt-1.5">Free digital booklet download • Direct PDF stream</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =========================================================
         5. INTERACTIVE LIGHTBOX MODAL (Alpine.js)
         ========================================================= -->
    <div
        x-show="lightboxOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-950/90 backdrop-blur-md"
        @click.self="closeLightbox()"
        role="dialog"
        aria-modal="true"
    >
        <!-- Lightbox Content Container -->
        <div
            x-show="lightboxOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative max-w-5xl w-full bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-800 flex flex-col max-h-[92vh]"
        >
            <!-- Modal Header Bar -->
            <div class="px-5 py-3.5 bg-slate-950/80 border-b border-slate-800/80 flex items-center justify-between text-white">
                <div class="flex items-center gap-3">
                    <span
                        class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider"
                        :class="{
                            'bg-blue-600/90 text-white': activeItem?.category === 'Delegations',
                            'bg-purple-600/90 text-white': activeItem?.category === 'Cultural Events',
                            'bg-emerald-600/90 text-white': activeItem?.category === 'MoUs',
                        }"
                        x-text="activeItem?.category"
                    ></span>
                    <span class="text-xs text-slate-400 font-medium">
                        Photo <span x-text="currentIndex + 1"></span> of <span x-text="filteredItems.length"></span>
                    </span>
                </div>

                <!-- Close Button -->
                <button
                    type="button"
                    @click="closeLightbox()"
                    class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition"
                    aria-label="Close lightbox"
                >
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Image Stage with Next/Prev Arrows -->
            <div class="relative flex-1 bg-black/60 flex items-center justify-center min-h-[300px] sm:min-h-[460px] max-h-[60vh] overflow-hidden">
                <template x-if="activeItem">
                    <img
                        :src="activeItem.image"
                        :alt="activeItem.title"
                        class="max-w-full max-h-[60vh] object-contain transition-all duration-300"
                    />
                </template>

                <!-- Previous Arrow -->
                <button
                    type="button"
                    @click="prevItem()"
                    class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-slate-900/80 hover:bg-slate-900 text-white flex items-center justify-center shadow-lg border border-slate-700 transition hover:scale-105"
                    aria-label="Previous photo"
                >
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <!-- Next Arrow -->
                <button
                    type="button"
                    @click="nextItem()"
                    class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-slate-900/80 hover:bg-slate-900 text-white flex items-center justify-center shadow-lg border border-slate-700 transition hover:scale-105"
                    aria-label="Next photo"
                >
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Information Caption Bar -->
            <div class="p-5 sm:p-6 bg-slate-900 text-white border-t border-slate-800 space-y-2 overflow-y-auto max-h-[28vh]">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center gap-1 text-emerald-400 font-semibold">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span x-text="activeItem?.date"></span>
                        </span>
                        <span>•</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span x-text="activeItem?.location"></span>
                        </span>
                    </div>

                    <!-- Open Full Size in New Tab Button -->
                    <template x-if="activeItem">
                        <a
                            :href="activeItem.image"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-medium transition"
                        >
                            <span>Open Full Size</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </template>
                </div>

                <h3 class="text-base sm:text-xl font-bold text-white" x-text="activeItem?.title"></h3>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed" x-text="activeItem?.description"></p>
                <template x-if="activeItem?.highlights">
                    <p class="text-xs text-emerald-400 font-medium">
                        <span class="font-bold">Key highlights:</span> <span x-text="activeItem.highlights"></span>
                    </p>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
