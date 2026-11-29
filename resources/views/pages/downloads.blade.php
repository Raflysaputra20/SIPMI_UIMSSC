@extends('layouts.app')

@section('title', 'Document Center & Downloads - International Office UINSSC')

@section('content')
<div class="min-h-screen bg-slate-50 text-slate-800">
    <!-- =========================================================
         1. HERO BANNER SECTION
         ========================================================= -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#102852] via-[#1e3a5f] to-[#044e3a] text-white pt-12 pb-20 lg:pt-16 lg:pb-28">
        <!-- Ambient background motifs & glowing radial orbs -->
        <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(rgba(255,255,255,0.2) 1px, transparent 1px); background-size: 28px 28px;"></div>
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 -right-24 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>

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
                <span class="text-slate-300">Other</span>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-300 font-semibold">Downloads</span>
            </nav>

            <div class="max-w-4xl space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-semibold tracking-wide uppercase">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Official Templates & Handbooks</span>
                </div>

                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                    Document Center & Downloads
                </h1>

                <p class="text-base sm:text-lg md:text-xl text-slate-200 font-normal leading-relaxed max-w-3xl">
                    Official Forms, Guidelines, and Letter Templates for Applicants & Partners.
                </p>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl">
                    Download authentic institutional documentation, admission guidelines, scholarship declarations, and partnership drafts endorsed by the International Office & Partnership (IOP) UINSSC.
                </p>
            </div>
        </div>
    </section>

    <!-- =========================================================
         2. DOWNLOADS LIST / TABLE SECTION
         ========================================================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 lg:-mt-14 relative z-20 pb-16">
        <!-- Main Documents Container -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl overflow-hidden p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6 pb-6 border-b border-slate-100">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Available Document Repository</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Please ensure you submit documents in English or Indonesian, or accompanied by a sworn translation.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200">
                    {{ count($documents) }} Official Files
                </span>
            </div>

            <!-- List of Documents -->
            <div class="space-y-4">
                @foreach($documents as $doc)
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-emerald-300 hover:shadow-md transition-all duration-200 bg-white flex flex-col md:flex-row items-start md:items-center justify-between gap-5 group">
                        <!-- Icon & Details -->
                        <div class="flex items-start gap-4 flex-1">
                            <!-- Format Icon Badge -->
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 shadow-xs {{ $doc['format'] === 'DOCX' ? 'bg-blue-50 text-blue-600 border border-blue-200' : 'bg-rose-50 text-rose-600 border border-rose-200' }}">
                                @if($doc['format'] === 'DOCX')
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm1 7V3.5L18.5 9H15zM7 13h10v1.5H7V13zm0 3h10v1.5H7V16zm0-6h4v1.5H7V10z"/>
                                    </svg>
                                @else
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9v-2h2v2zm0-4H9V7h2v5zm4 4h-2v-2h2v2zm0-4h-2V7h2v5z"/>
                                    </svg>
                                @endif
                            </div>

                            <!-- Text Details -->
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded {{ $doc['format'] === 'DOCX' ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $doc['format'] }}
                                    </span>
                                    <span class="text-xs text-slate-400">•</span>
                                    <span class="text-xs font-semibold text-slate-500">{{ $doc['category'] }}</span>
                                    <span class="text-xs text-slate-400">•</span>
                                    <span class="text-xs text-slate-400">{{ $doc['size'] }}</span>
                                </div>

                                <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-emerald-700 transition leading-snug">
                                    {{ $doc['title'] }}
                                </h3>

                                <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                                    {{ $doc['description'] }}
                                </p>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="shrink-0 w-full md:w-auto flex items-center justify-end">
                            <a
                                href="{{ route('pages.downloads.file', ['slug' => $doc['slug']]) }}"
                                class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm transition active:scale-95"
                            >
                                <svg class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                <span>Download File</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Notes on Document Verification -->
            <div class="mt-8 p-5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-2">
                <div class="flex items-center gap-2 text-slate-800 font-bold">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Guidelines for Document Preparation & Upload:</span>
                </div>
                <ul class="list-disc pl-5 space-y-1 text-slate-600">
                    <li>All template letters must be printed, personally signed, scanned in color with a minimum resolution of 300 DPI, and uploaded in PDF format via the admission portal.</li>
                    <li>Transcripts and diplomas issued in languages other than English, Arabic, or Bahasa Indonesia must be accompanied by an official sworn translation.</li>
                    <li>For university partnership or MoU inquiries, please return the signed draft along with your institution's profile to <a href="mailto:international@uinssc.ac.id" class="text-emerald-700 font-bold hover:underline">international@uinssc.ac.id</a>.</li>
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection
