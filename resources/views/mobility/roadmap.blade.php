@extends('layouts.app')

@section('title', 'Internationalization Roadmap 2025 - UINSSC')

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
            <span class="text-white font-semibold">Roadmap 2025</span>
        </nav>

        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-semibold mb-4 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                Strategic Long-Term Blueprint
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight mb-4">
                Internationalization Roadmap 2025
            </h1>
            <p class="text-base sm:text-lg text-slate-200 font-light leading-relaxed mb-6">
                Strategic milestones toward global recognition, cross-border research excellence, and sustainable academic mobility at Indonesia’s premier Cyber Islamic University.
            </p>
        </div>
    </div>
</section>

<!-- ========================================================
     TARGET KEY INDICATORS CARDS
     ======================================================== -->
<section class="py-12 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Metric 1 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Global Partners</span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-3xl font-black text-slate-900">50+</div>
                <span class="text-xs text-emerald-700 font-semibold mt-1 inline-block">MoUs by End of 2025</span>
                <p class="text-[11px] text-slate-500 mt-2">Active bilateral & multilateral partnerships across ASEAN, Middle East, and Europe.</p>
            </div>

            <!-- Metric 2 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Inbound Students</span>
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                </div>
                <div class="text-3xl font-black text-blue-700">150+</div>
                <span class="text-xs text-blue-700 font-semibold mt-1 inline-block">International Enrollees</span>
                <p class="text-[11px] text-slate-500 mt-2">Degree-seeking and exchange students enrolled across undergraduate & postgraduate programs.</p>
            </div>

            <!-- Metric 3 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Conferences</span>
                    <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                </div>
                <div class="text-3xl font-black text-purple-700">12+</div>
                <span class="text-xs text-purple-700 font-semibold mt-1 inline-block">Annual Global Symposia</span>
                <p class="text-[11px] text-slate-500 mt-2">Indexed proceedings, Scopus-collaborative workshops, and international keynote forums.</p>
            </div>

            <!-- Metric 4 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 shadow-2xs">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Faculty Mobility</span>
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                </div>
                <div class="text-3xl font-black text-amber-700">30+</div>
                <span class="text-xs text-amber-700 font-semibold mt-1 inline-block">Overseas Exchanges</span>
                <p class="text-[11px] text-slate-500 mt-2">Visiting professors, postdoctoral research fellowships, and international guest lectures.</p>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     VERTICAL INTERACTIVE ROADMAP TIMELINE
     ======================================================== -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100/70 px-3 py-1 rounded-full">Phase-by-Phase Execution</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-2">
                Three Strategic Horizons of Transformation
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                A systematic progression from institutional foundation to world-class academic prestige.
            </p>
        </div>

        <div class="relative max-w-4xl mx-auto">
            <!-- Center Vertical Line -->
            <div class="absolute left-4 sm:left-1/2 top-4 bottom-4 w-0.5 bg-gradient-to-b from-emerald-600 via-[#1e3a5f] to-purple-600 transform -translate-x-1/2 hidden sm:block"></div>

            <!-- Timeline Item 1: Phase 1 -->
            <div class="relative mb-12 sm:mb-16">
                <div class="flex flex-col sm:flex-row items-center">
                    <!-- Left Column: Content -->
                    <div class="w-full sm:w-1/2 sm:pr-10 text-left sm:text-right">
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:border-emerald-300 hover:shadow-md transition">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 uppercase tracking-wider mb-2">
                                Phase 1 • 2021 - 2022
                            </span>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">
                                Foundational & Regional Network Expansion
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Establishment of the International Office & Partnership (IOP), full digitalization of foreign student admission portals, regulatory compliance for immigration/visa workflows, and bilateral networking across Southeast Asia (Malaysia, Brunei Darussalam, and Thailand).
                            </p>
                            <ul class="mt-3 space-y-1 text-xs text-slate-500 sm:text-right">
                                <li>✓ Institutional IOP Decree & Standard Operating Procedures</li>
                                <li>✓ Dedicated Online Admission System for Foreigners</li>
                                <li>✓ First Regional MoUs with ASEAN Universities</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Center Dot Marker -->
                    <div class="hidden sm:flex absolute left-1/2 transform -translate-x-1/2 w-10 h-10 rounded-full bg-emerald-600 text-white font-black text-xs items-center justify-center ring-4 ring-white shadow-md z-10">
                        1
                    </div>

                    <!-- Right Empty Column for alternating layout -->
                    <div class="w-full sm:w-1/2 sm:pl-10 mt-4 sm:mt-0 hidden sm:block">
                        <span class="text-xs font-mono font-bold text-slate-400 uppercase tracking-wider">Foundation & Digital Readiness</span>
                    </div>
                </div>
            </div>

            <!-- Timeline Item 2: Phase 2 -->
            <div class="relative mb-12 sm:mb-16">
                <div class="flex flex-col sm:flex-row items-center">
                    <!-- Left Column: Label for alternating layout -->
                    <div class="w-full sm:w-1/2 sm:pr-10 text-right hidden sm:block">
                        <span class="text-xs font-mono font-bold text-slate-400 uppercase tracking-wider">Academic Mobility & Inclusivity</span>
                    </div>

                    <!-- Center Dot Marker -->
                    <div class="hidden sm:flex absolute left-1/2 transform -translate-x-1/2 w-10 h-10 rounded-full bg-[#1e3a5f] text-white font-black text-xs items-center justify-center ring-4 ring-white shadow-md z-10">
                        2
                    </div>

                    <!-- Right Column: Content -->
                    <div class="w-full sm:w-1/2 sm:pl-10 text-left">
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:border-blue-300 hover:shadow-md transition">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 uppercase tracking-wider mb-2">
                                Phase 2 • 2023 - 2024
                            </span>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">
                                Academic Mobility & Joint Curricula
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Launch of the UINSSC International Student Scholarship Scheme, Indonesian Language for Foreigners (BIPA) immersion courses, credit-earning mobility programs, and reciprocal overseas student exchange with partner institutions in the Middle East and Europe.
                            </p>
                            <ul class="mt-3 space-y-1 text-xs text-slate-500">
                                <li>✓ UINSSC Global Scholarship Allocation (Full & Partial Aid)</li>
                                <li>✓ Cultural Immersion Trips to Cirebon Sultanate Palaces</li>
                                <li>✓ Visiting Scholar Programs and Credit Transfer Agreements</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline Item 3: Phase 3 -->
            <div class="relative">
                <div class="flex flex-col sm:flex-row items-center">
                    <!-- Left Column: Content -->
                    <div class="w-full sm:w-1/2 sm:pr-10 text-left sm:text-right">
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:border-purple-300 hover:shadow-md transition">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 uppercase tracking-wider mb-2">
                                Phase 3 • 2025 & Beyond
                            </span>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">
                                World-Class Cyber Islamic University
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Accelerating international programmatic accreditation (ASIIN / FIBAA / AUN-QA), establishing dual-degree curricula with global top 500 universities, spearheading high-impact Scopus/WoS joint research publications, and hosting global regenerative cyber conferences.
                            </p>
                            <ul class="mt-3 space-y-1 text-xs text-slate-500 sm:text-right">
                                <li>✓ International Programmatic Accreditations (ASIIN/FIBAA)</li>
                                <li>✓ Double Degree Partnerships with World-Ranked Universities</li>
                                <li>✓ Global Research Consortium for Cyber Islamic Studies</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Center Dot Marker -->
                    <div class="hidden sm:flex absolute left-1/2 transform -translate-x-1/2 w-10 h-10 rounded-full bg-purple-600 text-white font-black text-xs items-center justify-center ring-4 ring-white shadow-md z-10">
                        3
                    </div>

                    <!-- Right Empty Column for alternating layout -->
                    <div class="w-full sm:w-1/2 sm:pl-10 mt-4 sm:mt-0 hidden sm:block">
                        <span class="text-xs font-mono font-bold text-slate-400 uppercase tracking-wider">Global Recognition & WCU</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     CALL TO ACTION (CTA)
     ======================================================== -->
<section class="py-14 bg-white border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-[#1e3a5f] to-[#065f46] rounded-3xl p-8 sm:p-12 text-white flex flex-col md:flex-row items-center justify-between gap-8 shadow-xl">
            <div class="max-w-xl">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-300">Join Our Global Roadmap</span>
                <h3 class="text-2xl sm:text-3xl font-black mt-1">Be Part of UINSSC’s Global Community</h3>
                <p class="text-xs sm:text-sm text-slate-200 mt-2 leading-relaxed">
                    Explore our international student admissions, scholarship opportunities, and institutional partnership frameworks.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a
                    href="{{ route('admission') }}"
                    class="px-6 py-3 bg-white text-slate-900 hover:bg-emerald-50 hover:text-emerald-800 font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-md"
                >
                    Apply Now
                </a>
                <a
                    href="{{ route('mobility.partnership') }}"
                    class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition border border-white/20"
                >
                    Explore Partnerships
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
