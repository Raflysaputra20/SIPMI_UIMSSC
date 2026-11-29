@extends('layouts.app')

@section('title', 'International Office & Partnership (IOP) - UINSSC')

@section('content')
<!-- ========================================================
     HERO BANNER
     ======================================================== -->
<section class="relative bg-gradient-to-br from-[#1e3a5f] via-[#102a45] to-[#065f46] text-white py-16 lg:py-24 overflow-hidden">
    <!-- Subtle Background Grid/Pattern -->
    <div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-medium text-emerald-200/80 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <span class="text-white/40">/</span>
            <span class="text-white/60">About Us</span>
            <span class="text-white/40">/</span>
            <span class="text-white font-semibold">International Office</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-semibold mb-4 backdrop-blur-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Gateway to Global Academic Excellence
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight mb-4">
                    International Office & Partnership <span class="text-emerald-400 font-black">(IOP)</span>
                </h1>
                <p class="text-base sm:text-lg text-slate-200 font-light max-w-2xl leading-relaxed mb-8">
                    Connecting UIN Siber Syekh Nurjati Cirebon to the Global Academic Community through innovative student mobility, cross-border research, and strategic international cooperation.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('admission') }}"
                        class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-emerald-950/20 inline-flex items-center gap-2"
                    >
                        <span>Explore Admission</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a
                        href="{{ route('about.team') }}"
                        class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs uppercase tracking-wider transition border border-white/20 backdrop-blur-sm inline-flex items-center gap-2"
                    >
                        <span>Meet Our Team</span>
                    </a>
                </div>
            </div>

            <!-- Hero Highlights Counter Card -->
            <div class="lg:col-span-4">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/15 p-6 text-white space-y-4 shadow-xl">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-300 border-b border-white/10 pb-3">
                        IOP At A Glance
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-3 bg-white/5 rounded-xl border border-white/5">
                            <div class="text-2xl font-black text-white">2021</div>
                            <div class="text-[11px] text-slate-300 mt-0.5">Established Year</div>
                        </div>
                        <div class="p-3 bg-white/5 rounded-xl border border-white/5">
                            <div class="text-2xl font-black text-emerald-400">25+</div>
                            <div class="text-[11px] text-slate-300 mt-0.5">Global Partners</div>
                        </div>
                        <div class="p-3 bg-white/5 rounded-xl border border-white/5">
                            <div class="text-2xl font-black text-emerald-400">15+</div>
                            <div class="text-[11px] text-slate-300 mt-0.5">Countries Represented</div>
                        </div>
                        <div class="p-3 bg-white/5 rounded-xl border border-white/5">
                            <div class="text-2xl font-black text-white">100%</div>
                            <div class="text-[11px] text-slate-300 mt-0.5">Digital Admission</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     PROFILE & HISTORICAL NARRATIVE
     ======================================================== -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200">
                    Institutional Profile
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight leading-snug">
                    Pioneering Global Higher Education from Historic Cirebon
                </h2>
                <div class="text-slate-600 text-sm leading-relaxed space-y-4">
                    <p>
                        Established in <strong class="text-slate-900 font-semibold">2021</strong>, the <strong class="text-emerald-800 font-semibold">International Office & Partnership (IOP)</strong> of UIN Siber Syekh Nurjati Cirebon operates as an essential strategic executive unit directly under the Office of the Rector. Our mandate is to drive the internationalization agenda and accelerate UINSSC’s progression toward achieving <strong class="text-slate-900 font-semibold">World Class Cyber Islamic University (WCU)</strong> status.
                    </p>
                    <p>
                        As Indonesia's flagship Cyber State Islamic University, UINSSC leverages state-of-the-art digital learning infrastructure combined with authentic Islamic moderation. The International Office serves as the frontline bridge—connecting world-class scholars, international students, and global institutional partners to our dynamic educational ecosystem.
                    </p>
                    <p>
                        We oversee international recruitment, student exchange programs, foreign study permit certifications, inter-university Memoranda of Understanding (MoU), and intercultural bridging programs that celebrate the historical cosmopolitan heritage of Cirebon.
                    </p>
                </div>
            </div>

            <!-- Vision & Mission Side Card -->
            <div class="lg:col-span-6">
                <div class="bg-gradient-to-br from-slate-50 to-emerald-50/40 rounded-3xl border border-emerald-100 p-8 shadow-sm space-y-6">
                    <!-- Vision -->
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-bold shrink-0 shadow-md shadow-emerald-900/10">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-1">Our Vision</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                To establish UINSSC as an internationally renowned hub of cyber-based Islamic scholarship, pioneering global collaboration and cultivating leaders with deep ethical values and global competitiveness.
                            </p>
                        </div>
                    </div>

                    <!-- Mission Points -->
                    <div class="flex items-start gap-4 pt-4 border-t border-emerald-100">
                        <div class="w-10 h-10 rounded-2xl bg-[#1e3a5f] text-white flex items-center justify-center font-bold shrink-0 shadow-md shadow-blue-900/10">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-2">Strategic Missions</h3>
                            <ul class="space-y-2 text-xs text-slate-600">
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-600 font-bold">•</span>
                                    <span>Expand multilateral academic partnerships, dual-degree programs, and joint research ventures worldwide.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-600 font-bold">•</span>
                                    <span>Provide high-standard international student services, immigration compliance, and holistic pastoral care.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-600 font-bold">•</span>
                                    <span>Foster global literacy, foreign language proficiency, and Indonesian cultural diplomacy through BIPA.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-600 font-bold">•</span>
                                    <span>Promote religious moderation (Wasathiyyah Islam) in international academic dialogues and symposiums.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     SERVICES & CORE RESPONSIBILITIES (4 GRID CARDS)
     ======================================================== -->
<section class="py-16 bg-slate-50 border-y border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100/70 px-3 py-1 rounded-full">Key Services</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-2">
                What We Do at International Office
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Providing comprehensive solutions and support systems for foreign students, domestic scholars, and international academic partners.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 1 -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:shadow-lg hover:border-emerald-300 transition duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold mb-4 group-hover:bg-emerald-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">
                        Student Mobility & Admission
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        End-to-end guidance for foreign degree-seeking and exchange students: online document verification, study permits (e-ITAS), airport pickup, campus orientation, and student dormitory accommodation.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100">
                    <span class="text-[11px] font-bold text-emerald-700 flex items-center gap-1 group-hover:translate-x-1 transition">
                        Full Visa Assistance &rarr;
                    </span>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:shadow-lg hover:border-emerald-300 transition duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold mb-4 group-hover:bg-[#1e3a5f] group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">
                        Global Partnerships & MoUs
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Initiating and maintaining bilateral & multilateral collaborations with prestigious international universities, research institutes, embassies, and international funding bodies.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100">
                    <span class="text-[11px] font-bold text-blue-700 flex items-center gap-1 group-hover:translate-x-1 transition">
                        Academic Cooperation &rarr;
                    </span>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:shadow-lg hover:border-emerald-300 transition duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold mb-4 group-hover:bg-amber-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">
                        Language & Culture (BIPA)
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Intensive Indonesian Language for Foreign Speakers (BIPA) courses, cultural immersion excursions, traditional arts workshops, and community engagement in the Cirebon Sultanate historical region.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100">
                    <span class="text-[11px] font-bold text-amber-700 flex items-center gap-1 group-hover:translate-x-1 transition">
                        Language Immersion &rarr;
                    </span>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs hover:shadow-lg hover:border-emerald-300 transition duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center font-bold mb-4 group-hover:bg-purple-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2">
                        Seminars & Global Events
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Curating international academic colloquiums, visiting professor series, cross-border research symposia, and global public lectures both in hybrid cyber format and in-person.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-100">
                    <span class="text-[11px] font-bold text-purple-700 flex items-center gap-1 group-hover:translate-x-1 transition">
                        Global Conferences &rarr;
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     BOTTOM CALL TO ACTION (CTA)
     ======================================================== -->
<section class="py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-[#1e3a5f] to-[#065f46] rounded-3xl p-8 sm:p-12 text-white flex flex-col md:flex-row items-center justify-between gap-8 shadow-xl">
            <div class="max-w-xl">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-300">Start Your International Journey</span>
                <h3 class="text-2xl sm:text-3xl font-black mt-1">Ready to Partner with UINSSC or Study with Us?</h3>
                <p class="text-xs sm:text-sm text-slate-200 mt-2 leading-relaxed">
                    Our team is here to assist international applicants, prospective visiting scholars, and partner university representatives.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a
                    href="{{ route('admission') }}"
                    class="px-6 py-3 bg-white text-slate-900 hover:bg-emerald-50 hover:text-emerald-800 font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-md"
                >
                    Apply for Admission
                </a>
                <a
                    href="mailto:international@uinssc.ac.id"
                    class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition border border-white/20"
                >
                    Email IOP Office
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
