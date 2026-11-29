@extends('layouts.app')

@section('title', 'Executive Summary IOP - UINSSC')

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
            <span class="text-white font-semibold">Executive Summary</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-semibold mb-4 backdrop-blur-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Annual Institutional Progress Report
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight mb-4">
                    Executive Summary IOP
                </h1>
                <p class="text-base sm:text-lg text-slate-200 font-light leading-relaxed">
                    An authoritative overview of strategic achievements, global admissions, scholarship disbursements, and institutional internationalization milestones under the Cyber University framework.
                </p>
            </div>

            <!-- Download PDF Button -->
            <div class="shrink-0">
                <a
                    href="mailto:international@uinssc.ac.id?subject=Request%20Executive%20Summary%20Annual%20Report%20PDF"
                    class="inline-flex items-center gap-2.5 px-6 py-3.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider rounded-2xl transition shadow-xl shadow-emerald-950/20 group"
                >
                    <svg class="w-4 h-4 text-emerald-200 group-hover:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Download Report (PDF)</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     PERFORMANCE DASHBOARD SUMMARY
     ======================================================== -->
<section class="py-16 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Performance Metrics</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">
                Key Strategic Achievements
            </h2>
            <p class="text-xs text-slate-500 mt-1">Data-driven outcomes reflecting international enrollment, student services, and global visibility.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <!-- Metric 1: Foreign Applications -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 shadow-2xs hover:bg-white hover:border-emerald-300 hover:shadow-md transition">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold mb-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div class="text-3xl font-black text-slate-900">350+</div>
                <div class="text-xs font-bold text-slate-700 mt-1">Global Applicants</div>
                <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">Prospective international applicants from over 20 countries registered through our online portal.</p>
            </div>

            <!-- Metric 2: Scholarships Awarded -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 shadow-2xs hover:bg-white hover:border-blue-300 hover:shadow-md transition">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center font-bold mb-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="text-3xl font-black text-blue-700">75+</div>
                <div class="text-xs font-bold text-slate-700 mt-1">Scholarships Disbursed</div>
                <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">Full tuition waivers and living stipends allocated to outstanding candidates from developing nations.</p>
            </div>

            <!-- Metric 3: BIPA Language Learners -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 shadow-2xs hover:bg-white hover:border-purple-300 hover:shadow-md transition">
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center font-bold mb-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                </div>
                <div class="text-3xl font-black text-purple-700">120+</div>
                <div class="text-xs font-bold text-slate-700 mt-1">BIPA Participants</div>
                <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">International learners successfully completed Bahasa Indonesia for Foreign Speakers modules.</p>
            </div>

            <!-- Metric 4: Visa Compliance -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 shadow-2xs hover:bg-white hover:border-amber-300 hover:shadow-md transition">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold mb-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="text-3xl font-black text-amber-700">100%</div>
                <div class="text-xs font-bold text-slate-700 mt-1">Immigration Compliance</div>
                <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">Seamless Ministry Study Permit endorsements and Directorate of Immigration e-ITAS clearance.</p>
            </div>
        </div>

        <!-- Narrative Synthesis Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center bg-slate-50 rounded-3xl p-8 border border-slate-200/80">
            <div class="lg:col-span-8 space-y-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
                <h3 class="text-lg font-bold text-slate-900">
                    Strategic Internationalization in the Cyber Era
                </h3>
                <p>
                    UIN Siber Syekh Nurjati Cirebon’s internationalization paradigm departs from conventional models by embedding digital borderlessness into every initiative. By integrating cloud-hosted learning environments with rigorous academic moderation, IOP has expanded educational accessibility to international learners who seek authentic Islamic scholarship without geographical constraints.
                </p>
                <p>
                    Our administrative milestones over the past cycle emphasize three core deliverables: (1) eliminating bureaucratic friction via our paperless admission infrastructure, (2) formalizing strategic dual-degree arrangements with partner universities in Southeast Asia and the Middle East, and (3) pioneering student welfare protocols that ensure incoming students feel warmly embraced in the vibrant cultural setting of Cirebon.
                </p>
            </div>

            <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/90 shadow-2xs space-y-3">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Institutional Documentation</div>
                <h4 class="text-sm font-bold text-slate-900">Official Annual Report</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Complete audited report containing detailed demographic distribution, financial aid statements, and bilateral MoU evaluations.
                </p>
                <a
                    href="mailto:international@uinssc.ac.id?subject=Annual%20Report%20Request"
                    class="block text-center py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider transition"
                >
                    Request Full Dossier
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
