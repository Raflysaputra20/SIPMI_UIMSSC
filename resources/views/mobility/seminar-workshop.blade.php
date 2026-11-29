@extends('layouts.app')

@section('title', 'International Seminars & Workshops - UINSSC')

@section('content')
<!-- ========================================================
     HERO BANNER
     ======================================================== -->
<section class="relative bg-gradient-to-br from-[#1e3a5f] via-[#102a45] to-[#065f46] text-white py-16 lg:py-20 overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-medium text-emerald-200/80 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <span class="text-white/40">/</span>
            <span class="text-white/60">Mobility</span>
            <span class="text-white/40">/</span>
            <span class="text-white font-semibold">Seminars & Workshops</span>
        </nav>

        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-semibold mb-4 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                Scholarly Academic Forums
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight mb-4">
                International Seminars & Workshops
            </h1>
            <p class="text-base sm:text-lg text-slate-200 font-light leading-relaxed mb-6">
                Empowering global discourse on cyber pedagogy, progressive Islamic thought, digital ethics, and cross-cultural science through internationally indexed symposiums.
            </p>
        </div>
    </div>
</section>

<!-- ========================================================
     FEATURED FLAGSHIP CONFERENCE SECTION
     ======================================================== -->
<section class="py-16 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100/70 px-3 py-1 rounded-full">Flagship Conference</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-2">
                Featured Global Symposium
            </h2>
        </div>

        <div class="bg-gradient-to-br from-slate-900 via-[#102a45] to-[#1e3a5f] text-white rounded-3xl p-8 sm:p-12 shadow-xl relative overflow-hidden">
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                <div class="lg:col-span-8 space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3 py-1 rounded-full bg-emerald-500 text-white font-bold text-[10px] uppercase tracking-wider">
                            Upcoming Hybrid Event
                        </span>
                        <span class="text-xs text-slate-300 flex items-center gap-1.5 font-medium">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            November 18–19, 2026
                        </span>
                        <span class="text-xs text-slate-300 flex items-center gap-1.5 font-medium">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            Cyber Auditorium & Zoom Broadcast
                        </span>
                    </div>

                    <h3 class="text-2xl sm:text-3xl font-black text-white leading-tight">
                        International Conference on Education (ICOE) & Regenerative Cyber Learning
                    </h3>

                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed max-w-3xl">
                        A world-class academic forum gathering leading educators, cognitive scientists, and Islamic scholars to discuss post-digital pedagogy, ethical AI integration in cyber universities, and educational resilience across the Global South.
                    </p>

                    <!-- Keynotes -->
                    <div class="pt-4 border-t border-white/10">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300 block mb-3">Distinguished Keynote Speakers</span>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="p-3 bg-white/5 rounded-xl border border-white/10">
                                <strong class="text-white block font-bold">Prof. Tariq Al-Mansoor, Ph.D.</strong>
                                <span class="text-[11px] text-slate-300">Al-Azhar University, Egypt</span>
                            </div>
                            <div class="p-3 bg-white/5 rounded-xl border border-white/10">
                                <strong class="text-white block font-bold">Prof. Dr. David H. Miller</strong>
                                <span class="text-[11px] text-slate-300">University of Leipzig, Germany</span>
                            </div>
                            <div class="p-3 bg-white/5 rounded-xl border border-white/10">
                                <strong class="text-white block font-bold">Prof. Dr. H. Aan Jaelani, M.Ag.</strong>
                                <span class="text-[11px] text-slate-300">Rector of UINSSC, Indonesia</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Registration CTA Card -->
                <div class="lg:col-span-4 bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/15 space-y-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-400 block">Call for Papers</span>
                    <h4 class="text-base font-bold text-white">Submit Abstract & Register</h4>
                    <p class="text-xs text-slate-200 leading-relaxed">
                        Selected papers will be considered for publication in Scopus-indexed and SINTA-accredited journals.
                    </p>
                    <div class="space-y-2 pt-2">
                        <a
                            href="mailto:icoe.conference@uinssc.ac.id?subject=ICOE%20Abstract%20Submission"
                            class="w-full block text-center py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider transition shadow-md"
                        >
                            Submit Your Abstract
                        </a>
                        <a
                            href="mailto:international@uinssc.ac.id"
                            class="w-full block text-center py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs uppercase tracking-wider transition border border-white/20"
                        >
                            Download Guidelines
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     ARCHIVE & UPCOMING SEMINARS (GRID 3 KOLOM)
     ======================================================== -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Symposia Portfolio</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">
                    Seminars, Workshops & Colloquiums
                </h2>
                <p class="text-xs text-slate-500 mt-1">Explore upcoming conferences and access past symposium documentation and proceedings.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold self-start sm:self-auto">
                Indexed Proceedings
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $seminars = [
                    [
                        'title' => 'Global Colloquium on Cyber Islamic Jurisprudence & AI Ethics',
                        'date' => 'October 12, 2026',
                        'status' => 'Upcoming',
                        'status_badge' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        'scope' => 'Fiqh & Digital Transformation',
                        'summary' => 'Examining modern algorithmic decisions, virtual financial contracts, and bioethical dilemmas through progressive classical jurisprudence.',
                    ],
                    [
                        'title' => 'International Workshop on BIPA Pedagogies for Foreign Lecturers',
                        'date' => 'August 24, 2026',
                        'status' => 'Completed',
                        'status_badge' => 'bg-slate-100 text-slate-700 border-slate-200',
                        'scope' => 'Language & Cross-Cultural Teaching',
                        'summary' => 'Hands-on pedagogy training for international instructors teaching Indonesian language and Cirebon cultural heritage in overseas universities.',
                    ],
                    [
                        'title' => 'World Halal Supply Chain & Digital Islamic Economics Summit',
                        'date' => 'May 16, 2026',
                        'status' => 'Completed',
                        'status_badge' => 'bg-slate-100 text-slate-700 border-slate-200',
                        'scope' => 'Islamic Finance & Logistics',
                        'summary' => 'Convening global halal certification auditors, fintech innovators, and economists to advance digital traceability in global food and cosmetics.',
                    ],
                    [
                        'title' => 'Cross-Cultural Dialogue: Sufism, Moderation, and Peaceful Coexistence',
                        'date' => 'March 04, 2026',
                        'status' => 'Completed',
                        'status_badge' => 'bg-slate-100 text-slate-700 border-slate-200',
                        'scope' => 'Islamic Studies & Philosophy',
                        'summary' => 'Exploring the peaceful dissemination of Islam in Nusantara and the universal spiritual legacy of Syekh Nurjati in contemporary interfaith dialogue.',
                    ],
                    [
                        'title' => 'Digital Humanities & Cyber Islamic Heritage Preservation',
                        'date' => 'January 19, 2026',
                        'status' => 'Completed',
                        'status_badge' => 'bg-slate-100 text-slate-700 border-slate-200',
                        'scope' => 'Digital Archives & History',
                        'summary' => 'Utilizing 3D scanning, semantic digital libraries, and AI manuscript transcription to safeguard ancient Cirebon sultanate manuscripts.',
                    ],
                    [
                        'title' => 'International Student Academic Forum: Voices from the Global South',
                        'date' => 'November 08, 2025',
                        'status' => 'Completed',
                        'status_badge' => 'bg-slate-100 text-slate-700 border-slate-200',
                        'scope' => 'Student Research Mobility',
                        'summary' => 'An annual peer-reviewed academic platform where foreign and domestic undergraduate and graduate students present collaborative theses.',
                    ],
                ];
            @endphp

            @foreach ($seminars as $seminar)
                <div class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-emerald-300 transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $seminar['scope'] }}</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $seminar['status_badge'] }}">
                                {{ $seminar['status'] }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug">{{ $seminar['title'] }}</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">{{ $seminar['summary'] }}</p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] font-mono text-slate-400">{{ $seminar['date'] }}</span>
                        <a
                            href="mailto:international@uinssc.ac.id?subject=Proceedings%20Request:%20{{ urlencode($seminar['title']) }}"
                            class="text-emerald-700 hover:text-emerald-900 font-bold inline-flex items-center gap-1 transition"
                        >
                            <span>Proceedings</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
