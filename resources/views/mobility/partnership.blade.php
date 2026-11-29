@extends('layouts.app')

@section('title', 'International Partnerships & Global Networks - UINSSC')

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
            <span class="text-white font-semibold">International Partnership</span>
        </nav>

        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-semibold mb-4 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                Global Academic Synergy
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight mb-4">
                International Partnerships & Networks
            </h1>
            <p class="text-base sm:text-lg text-slate-200 font-light leading-relaxed mb-6">
                Fostering cross-border collaboration in higher education, scientific research, faculty development, and community impact through strategic global Memoranda of Understanding (MoU).
            </p>
        </div>
    </div>
</section>

<!-- ========================================================
     COLLABORATION SCHEMES (GRID 4 KOLOM)
     ======================================================== -->
<section class="py-16 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100/70 px-3 py-1 rounded-full">Engagement Schemes</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-2">
                Four Pillars of International Cooperation
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Tailored collaborative avenues available for prospective foreign universities, research centers, and international agencies.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Scheme 1 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-emerald-300 hover:shadow-lg transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Scheme 1</span>
                    <h3 class="text-base font-bold text-slate-900 mt-1 mb-2">Student Exchange & Credit Transfer</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Reciprocal semester-long study abroad programs, cross-institutional enrollment via our cyber campus, and recognized credit transfers across undergraduate and graduate departments.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-200/60 text-[11px] font-semibold text-emerald-700">
                    Inbound & Outbound Mobility
                </div>
            </div>

            <!-- Scheme 2 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-blue-300 hover:shadow-lg transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-800 flex items-center justify-center font-bold mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700">Scheme 2</span>
                    <h3 class="text-base font-bold text-slate-900 mt-1 mb-2">Visiting Scholar & Guest Lectures</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Academic sabbatical attachments, co-teaching models, foreign keynote professorships, and international research consultations delivered both in-person and via cyber classrooms.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-200/60 text-[11px] font-semibold text-blue-700">
                    Scholarly Exchange
                </div>
            </div>

            <!-- Scheme 3 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-purple-300 hover:shadow-lg transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-800 flex items-center justify-center font-bold mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700">Scheme 3</span>
                    <h3 class="text-base font-bold text-slate-900 mt-1 mb-2">Joint Research & Dual Degree</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Cross-border scientific inquiries in cyber Islamic studies, co-authorship in Scopus/WoS indexed journals, joint grant acquisition, and dual master/doctoral degree pathways.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-200/60 text-[11px] font-semibold text-purple-700">
                    Collaborative Research
                </div>
            </div>

            <!-- Scheme 4 -->
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-amber-300 hover:shadow-lg transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Scheme 4</span>
                    <h3 class="text-base font-bold text-slate-900 mt-1 mb-2">Short Courses & Cultural BIPA</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Intensive Indonesian language instruction (BIPA), summer schools, traditional Megamendung batik art workshops, and cultural immersion in the historic Cirebon Sultanates.
                    </p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-200/60 text-[11px] font-semibold text-amber-700">
                    Cultural Diplomacy
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     GLOBAL PARTNERS GRID
     ======================================================== -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Partner Institutions</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">
                    Selected International University Partners
                </h2>
                <p class="text-xs text-slate-500 mt-1">UINSSC maintains active academic MoUs and collaboration charters across multiple continents.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Active Bilateral Charters
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $partners = [
                    [
                        'name' => 'Universiti Sains Islam Malaysia (USIM)',
                        'country' => 'Malaysia',
                        'scope' => 'Joint Seminars & Student Exchange',
                        'status' => 'Active MoU',
                        'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    ],
                    [
                        'name' => 'Universiti Malaya (UM)',
                        'country' => 'Malaysia',
                        'scope' => 'Comparative Islamic Law & Cyber Education',
                        'status' => 'Active MoU',
                        'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    ],
                    [
                        'name' => 'Al-Azhar University, Cairo',
                        'country' => 'Egypt',
                        'scope' => 'Islamic Jurisprudence & Classical Arabic',
                        'status' => 'Active MoU',
                        'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    ],
                    [
                        'name' => 'Marmara University, Istanbul',
                        'country' => 'Turkey',
                        'scope' => 'Theology, Islamic Philosophy & History',
                        'status' => 'Active MoU',
                        'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    ],
                    [
                        'name' => 'Leipzig University',
                        'country' => 'Germany',
                        'scope' => 'Intercultural Studies & Digital Humanities',
                        'status' => 'Active MoU',
                        'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    ],
                    [
                        'name' => 'Universiti Islam Sultan Sharif Ali (UNISSA)',
                        'country' => 'Brunei Darussalam',
                        'scope' => 'Halal Science, Islamic Banking & Finance',
                        'status' => 'Active MoU',
                        'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                    ],
                ];
            @endphp

            @foreach ($partners as $partner)
                <div class="p-6 rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-emerald-300 transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                {{ $partner['country'] }}
                            </span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $partner['badge'] }}">
                                {{ $partner['status'] }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug">{{ $partner['name'] }}</h3>
                        <p class="text-xs text-slate-500">Scope: {{ $partner['scope'] }}</p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400">Institutional Charter</span>
                        <span class="text-emerald-700 font-bold">Verified &check;</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================================================
     CTA SECTION: INITIATE PARTNERSHIP
     ======================================================== -->
<section class="py-16 bg-white border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-[#102a45] via-[#1e3a5f] to-[#065f46] rounded-3xl p-8 sm:p-12 text-white shadow-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-300">Cooperation Desk</span>
                    <h3 class="text-2xl sm:text-3xl font-black tracking-tight">
                        Initiate an International Partnership with UINSSC
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed max-w-2xl">
                        We welcome proposals from accredited higher education institutions, governmental bodies, and international research organizations. Download our standard Memorandum of Understanding (MoU) template or get in touch with our partnerships coordinator.
                    </p>
                </div>

                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3 justify-center">
                    <a
                        href="mailto:international@uinssc.ac.id?subject=MoU%20Partnership%20Proposal%20-%20UINSSC"
                        class="w-full py-3 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider text-center transition shadow-md flex items-center justify-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Submit Partnership Proposal</span>
                    </a>

                    <a
                        href="mailto:international@uinssc.ac.id?subject=Request%20MoU%20Template"
                        class="w-full py-3 px-5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs uppercase tracking-wider text-center transition border border-white/20 flex items-center justify-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Download MoU Template</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
