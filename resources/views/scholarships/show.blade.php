@extends('layouts.app')

@section('title', $scholarship->name . ' - International Scholarship Portal | UINSSC')

@section('content')
<!-- =======================================================================
     A. HEADER SECTION: BREADCRUMB, SCHEME TITLE, BADGES & QUOTA
     ======================================================================= -->
<div class="w-full bg-gradient-to-r from-emerald-950 via-[#065f46] to-slate-950 text-white py-12 sm:py-16 border-b border-emerald-800/60 relative overflow-hidden">
    <!-- Ambient Glow Background -->
    <div class="absolute inset-0 bg-[radial-gradient(#34d399_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-emerald-500/20 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 -left-20 w-80 h-80 rounded-full bg-teal-500/15 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-semibold text-emerald-300 mb-4 tracking-wide uppercase">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <span>/</span>
            <a href="{{ route('public.scholarship') }}" class="hover:text-white transition">Scholarships</a>
            <span>/</span>
            <span class="text-white truncate max-w-xs sm:max-w-md">{{ $scholarship->name }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="max-w-3xl space-y-3">
                <!-- Badges Row -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    @php
                        $isFull = $scholarship->coverage_type === 'Full';
                    @endphp
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider {{ $isFull ? 'bg-emerald-400 text-emerald-950 shadow-xs' : 'bg-cyan-400 text-cyan-950 shadow-xs' }}">
                        {{ $isFull ? 'Full Coverage Scholarship' : 'Partial Grant / Tuition Waiver' }}
                    </span>

                    @if ($scholarship->is_active)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-900/90 text-emerald-200 border border-emerald-400/60 backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Open for {{ $activePeriod ? $activePeriod->clean_intake_label : 'Fall Intake' }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-950/80 text-rose-200 border border-rose-400/60 backdrop-blur-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                            Intake Closed
                        </span>
                    @endif
                </div>

                <!-- Main Scheme Title -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.15]">
                    {{ $scholarship->name }}
                </h1>

                <!-- Subtitle / Meta -->
                <p class="text-sm sm:text-base text-emerald-100/90 leading-relaxed font-normal">
                    International Office Portal (IOP) &bull; UIN Siber Syekh Nurjati Cirebon (Cyber Islamic University)
                </p>
            </div>

            <!-- Total Quota Card -->
            <div class="shrink-0 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-5 text-center min-w-[200px] shadow-lg">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-200 block">Total Intake Quota</span>
                <div class="text-3xl sm:text-4xl font-black text-white mt-1">
                    {{ $scholarship->quota > 0 ? $scholarship->quota : '10+' }}
                </div>
                <span class="text-xs text-emerald-100/80 block mt-0.5">Awarded Seats Available</span>
            </div>
        </div>
    </div>
</div>

<!-- =======================================================================
     MAIN DETAILS CONTAINER
     ======================================================================= -->
<div class="py-12 sm:py-16 bg-slate-50 min-h-[calc(100vh-24rem)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

            <!-- LEFT & CENTER CONTENT (8 COLS) -->
            <div class="lg:col-span-8 space-y-10">

                <!-- =======================================================
                     B. BENEFITS & COVERAGE (RINGKASAN MANFAAT)
                     ======================================================= -->
                <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 shadow-xs space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-[#065f46] flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-slate-900 tracking-tight">Benefits & Financial Coverage</h2>
                            <p class="text-xs text-slate-500">Official components funded by UIN Siber Syekh Nurjati Cirebon</p>
                        </div>
                    </div>

                    <!-- Database Coverage Description -->
                    <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200/80 text-sm font-medium text-emerald-950 leading-relaxed">
                        {{ $scholarship->coverage_details ?: '100% Tuition fee waiver, student dormitory accommodation, examination fees, and intensive Bahasa Indonesia language course.' }}
                    </div>

                    <!-- 4 Highlight Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <!-- Benefit 1: Tuition Waiver -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-1">
                            <span class="text-xs font-bold text-[#065f46] uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Academic Tuition Fee
                            </span>
                            <p class="text-xs text-slate-700 font-medium">100% Waived tuition fees for standard degree completion duration (8 semesters for Bachelor).</p>
                        </div>

                        <!-- Benefit 2: Living & Dormitory -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-1">
                            <span class="text-xs font-bold text-[#065f46] uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Dormitory & Housing
                            </span>
                            <p class="text-xs text-slate-700 font-medium">Fully furnished international student dormitory rooms with high-speed internet & campus shuttle.</p>
                        </div>

                        <!-- Benefit 3: Language & Culture Training -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-1">
                            <span class="text-xs font-bold text-[#065f46] uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Language & Culture Course
                            </span>
                            <p class="text-xs text-slate-700 font-medium">Complimentary BIPA (Bahasa Indonesia bagi Penutur Asing) language training & cultural immersion.</p>
                        </div>

                        <!-- Benefit 4: Student Support -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-1">
                            <span class="text-xs font-bold text-[#065f46] uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Visa & Study Permit Desk
                            </span>
                            <p class="text-xs text-slate-700 font-medium">Direct sponsorship support for Indonesian student visas, Telex e-Visa, and legal residence permits.</p>
                        </div>
                    </div>
                </section>

                <!-- =======================================================
                     C. REGULATIONS & ELIGIBILITY (KRITERIA KELAYAKAN)
                     ======================================================= -->
                <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 shadow-xs space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-slate-900 tracking-tight">Regulations & Eligibility Criteria</h2>
                            <p class="text-xs text-slate-500">Academic merit and legal qualifications required for applicants</p>
                        </div>
                    </div>

                    <!-- Database Stored Eligibility -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 leading-relaxed">
                        <strong class="text-slate-900 block mb-1">Target Audience & Scope:</strong>
                        {{ $scholarship->eligibility ?: 'Non-Indonesian citizens holding a valid national passport with strong academic achievements, leadership integrity, and willingness to study full-time at UIN Siber Syekh Nurjati Cirebon.' }}
                    </div>

                    <!-- Explicit Regulations List -->
                    <div class="space-y-3 pt-2">
                        <div class="flex items-start gap-3 text-xs sm:text-sm text-slate-700">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">&check;</span>
                            <div>
                                <strong class="text-slate-900">Citizenship:</strong> Must be an international citizen (holding a foreign passport) and not holding Indonesian citizenship or permanent residency.
                            </div>
                        </div>

                        <div class="flex items-start gap-3 text-xs sm:text-sm text-slate-700">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">&check;</span>
                            <div>
                                <strong class="text-slate-900">Academic Standing:</strong> Cumulative Grade Point Average (GPA) of at least 3.00 out of 4.00 (or equivalent scale 80/100) on senior high school or previous academic degree records.
                            </div>
                        </div>

                        <div class="flex items-start gap-3 text-xs sm:text-sm text-slate-700">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">&check;</span>
                            <div>
                                <strong class="text-slate-900">Language Proficiency:</strong> Good communication skills in English or Arabic. Applicants are evaluated during the virtual interview session.
                            </div>
                        </div>

                        <div class="flex items-start gap-3 text-xs sm:text-sm text-slate-700">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">&check;</span>
                            <div>
                                <strong class="text-slate-900">Academic Commitment:</strong> Willingness to complete the entire study program on schedule and follow academic integrity regulations.
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =======================================================
                     D. CONFIGURABLE DOCUMENT CHECKLIST
                     ======================================================= -->
                <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 shadow-xs space-y-6">
                    <!-- =======================================================
                         D. REQUIRED APPLICATION CREDENTIALS
                         ======================================================= -->
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 flex-wrap gap-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-black text-slate-900 tracking-tight">Required Application Credentials</h2>
                                <p class="text-xs text-slate-500 font-medium">Required Dossier Documents &bull; Official checklist of admission & scholarship documents to prepare</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300">
                            Mandatory &bull; PDF Only &bull; Max 2MB
                        </span>
                    </div>

                    <!-- 1. Core / Standard Admission Documents -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                1. Standard Admission Documents (Passport, Degree Certificate, Academic Transcripts, etc.)
                            </h3>
                            <span class="text-[11px] font-bold text-slate-400">10 Documents</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($coreRequirements as $coreReq)
                                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 flex items-start gap-3">
                                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-[#065f46] flex items-center justify-center text-xs font-black shrink-0 mt-0.5">&check;</span>
                                    <div class="min-w-0 flex-1">
                                        <span class="text-xs font-bold text-slate-900 block">{{ $coreReq->title }}</span>
                                        <p class="text-[11px] text-slate-500 leading-relaxed mt-0.5">{{ $coreReq->description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- 2. Specific Additional Scholarship Documents from Database -->
                    @php
                        $specificDocs = !empty($scholarship->required_documents) ? $scholarship->required_documents : $scholarship->parsed_requirements;
                    @endphp

                    @if(! empty($specificDocs))
                        <div class="p-5 rounded-2xl bg-amber-50/70 border border-amber-200 space-y-3 pt-4">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    <h3 class="text-xs font-black uppercase tracking-wider text-amber-950">
                                        2. Scholarship-Specific Documents (Specific to {{ $scholarship->name }})
                                    </h3>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-900 border border-amber-300">
                                    {{ count($specificDocs) }} Custom Documents
                                </span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                @foreach($specificDocs as $docName)
                                    <div class="p-3 bg-white rounded-xl border border-amber-200/90 shadow-2xs flex items-start gap-2.5">
                                        <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                                            PDF
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <span class="text-xs font-bold text-slate-900 block leading-snug">{{ $docName }}</span>
                                            <span class="text-[10px] text-amber-800 font-semibold uppercase tracking-wider block mt-0.5">PDF Only &bull; Max 2MB</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>

                <!-- =======================================================
                     E. SELECTION PROCESS STAGES (TIMELINE)
                     ======================================================= -->
                <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 shadow-xs space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-slate-900 tracking-tight">Selection Process Stages</h2>
                            <p class="text-xs text-slate-500">Step-by-step admission review from application to final award</p>
                        </div>
                    </div>

                    <!-- 4 Progressive Steps Timeline -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- Step 1 -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2 relative">
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase">Step 01</span>
                            <h4 class="text-xs font-bold text-slate-900 leading-snug">Online Dossier Submission & Registration</h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">Submit personal biodata, passport identity, and upload all required documents.</p>
                        </div>

                        <!-- Step 2 -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2 relative">
                            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-black uppercase">Step 02</span>
                            <h4 class="text-xs font-bold text-slate-900 leading-snug">Administrative & Eligibility Screening</h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">International Office (KUI) validates document authenticity and scholarship eligibility.</p>
                        </div>

                        <!-- Step 3 -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2 relative">
                            <span class="px-2 py-0.5 rounded-full bg-purple-100 text-purple-800 text-[10px] font-black uppercase">Step 03</span>
                            <h4 class="text-xs font-bold text-slate-900 leading-snug">Virtual Interview Assessment</h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">Online interview evaluating academic motivation, language skills, and study commitment.</p>
                        </div>

                        <!-- Step 4 -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2 relative">
                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-black uppercase">Step 04</span>
                            <h4 class="text-xs font-bold text-slate-900 leading-snug">Final Award & LoA Issuance</h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">Official publication of results and cryptographic digital Letter of Acceptance issuance.</p>
                        </div>
                    </div>
                </section>

            </div>

            <!-- =======================================================
                 RIGHT SIDEBAR (4 COLS): FAST SUMMARY & ACTION CTA
                 ======================================================= -->
            <div class="lg:col-span-4 space-y-6 sticky top-24">

                <!-- Application Action Card -->
                <div class="bg-white rounded-2xl border border-emerald-200/90 shadow-md p-6 sm:p-7 space-y-5">
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Admission Pathway</span>
                        <h3 class="text-lg font-black text-slate-900 mt-0.5">{{ $scholarship->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1">Ready to apply for this scholarship scheme? Start your global registration now.</p>
                    </div>

                    <!-- Status Info -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Coverage Type:</span>
                            <span class="font-bold text-slate-800">{{ $scholarship->coverage_type }} Coverage</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Available Quota:</span>
                            <span class="font-bold text-slate-800">{{ $scholarship->quota }} Seats</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Status:</span>
                            <span class="font-bold {{ $scholarship->is_active ? 'text-emerald-700' : 'text-rose-600' }}">
                                {{ $scholarship->is_active ? 'Open for Admission' : 'Closed' }}
                            </span>
                        </div>
                    </div>

                    <!-- F. TOMBOL AKSI UTAMA -->
                    @if ($scholarship->is_active)
                        <a
                            href="{{ route('student.apply', ['scholarship' => $scholarship->id]) }}"
                            class="w-full inline-flex items-center justify-center gap-2 py-4 px-6 rounded-xl text-sm font-black text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-xl shadow-emerald-950/30 hover:shadow-emerald-600/30 transition transform hover:-translate-y-0.5 active:scale-98 text-center"
                        >
                            <span>Proceed to Application for This Scholarship</span>
                            <span class="text-lg leading-none">&rarr;</span>
                        </a>
                    @else
                        <!-- Warning Banner If Inactive -->
                        <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-950 text-xs text-center space-y-1">
                            <span class="font-bold text-amber-900 block text-sm">Intake Currently Closed</span>
                            <p class="text-[11px] text-amber-800">
                                This scholarship intake is currently closed. Please check back regularly for the next intake cycle.
                            </p>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                        <a href="{{ route('public.scholarship') }}" class="hover:text-emerald-700 transition">
                            &larr; View all scholarship schemes
                        </a>
                        <span>Official IOP Portal</span>
                    </div>
                </div>

                <!-- Help Desk Card -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/90 shadow-2xs space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#065f46] flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Need Consultation?</span>
                    </span>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        For questions regarding translation legalization, visa requirements, or eligibility verification, contact our International Office Desk:
                    </p>
                    <div class="pt-2 border-t border-slate-100 text-xs text-slate-700 font-medium space-y-1">
                        <div>Email: <a href="mailto:international@uinssc.ac.id" class="text-emerald-700 font-bold hover:underline">international@uinssc.ac.id</a></div>
                        <div>Website: <a href="https://international.uinssc.ac.id" target="_blank" class="text-emerald-700 font-bold hover:underline">international.uinssc.ac.id</a></div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection

