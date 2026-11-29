@extends('layouts.app')

@section('title', 'Welcome to International Office Portal (IOP) - UIN Siber Syekh Nurjati Cirebon')

@section('content')
<!-- =======================================================================
     1. WELCOME / HOME HERO SECTION (CYBER ISLAMIC UNIVERSITY)
     ======================================================================= -->
<section class="relative bg-slate-950 text-white overflow-hidden border-b border-slate-800">
    <!-- Background Image with Gradient & Cyber Pattern Overlay -->
    <div class="absolute inset-0 z-0 pointer-events-none">
        <!-- Campus Architecture Background -->
        <img
            src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80"
            alt="UIN Siber Syekh Nurjati Cirebon Campus"
            class="w-full h-full object-cover object-center filter brightness-50 contrast-105 scale-105"
        />

        <!-- Deep Emerald & Dark Navy Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-[#022c22]/95 via-[#0b1d3a]/90 to-[#044e3a]/90 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-black/60"></div>

        <!-- Cyber Grid Overlay -->
        <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#34d399_1px,transparent_1px)] [background-size:28px_28px]"></div>

        <!-- Ambient Glow Orbs -->
        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] rounded-full bg-blue-600/15 blur-3xl"></div>
    </div>

    <!-- Hero Content Container -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20 lg:pt-24 pb-14 sm:pb-16 w-full">
        <div class="max-w-4xl mx-auto text-center">

            <!-- Tagline Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-950/80 border border-emerald-500/40 text-emerald-300 text-xs sm:text-sm font-semibold tracking-wide shadow-lg shadow-emerald-950/40 mb-4 backdrop-blur-md">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="uppercase tracking-wider">{{ __('Welcome to International Office Portal (IOP)') }}</span>
            </div>

            @php
                $heroPeriod = $activePeriod ?? \App\Models\AcademicPeriod::where('is_active', true)->first();
                $heroIsOpen = $heroPeriod && $heroPeriod->isRegistrationOpen();
            @endphp

            <!-- Hero Active Intake Banner / Closed Notice (100% Full English) -->
            <div class="mb-6 flex justify-center">
                @if($heroPeriod && $heroIsOpen)
                    <div class="inline-flex flex-wrap items-center justify-center gap-2 sm:gap-3 px-4 sm:px-5 py-2.5 rounded-2xl bg-emerald-950/90 border border-emerald-400/50 text-emerald-100 text-xs sm:text-sm font-semibold tracking-wide shadow-xl shadow-emerald-950/50 backdrop-blur-md">
                        <span class="inline-flex items-center gap-2 text-white">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>Active Intake: {{ $heroPeriod->clean_intake_label }}</span>
                        </span>
                        @if($heroPeriod->end_date)
                            <span class="hidden sm:inline text-emerald-400/60">•</span>
                            <span class="inline-flex items-center gap-1.5 text-emerald-200 font-normal">
                                <svg class="w-4 h-4 text-emerald-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Open until {{ $heroPeriod->end_date->format('d F Y') }}</span>
                            </span>
                        @endif
                    </div>
                @else
                    <div class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 rounded-2xl bg-amber-950/80 border border-amber-500/40 text-amber-200 text-xs sm:text-sm font-medium tracking-wide shadow-xl backdrop-blur-md">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Admissions are currently closed. Next intake will open soon.</span>
                    </div>
                @endif
            </div>

            <!-- Main Heading -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-[1.15] sm:leading-[1.12] drop-shadow-md">
                {{ __('Start Your Global Academic Journey at') }}
                <span class="bg-gradient-to-r from-emerald-300 via-teal-200 to-cyan-300 bg-clip-text text-transparent block mt-2">
                    {{ __('UIN Siber Syekh Nurjati Cirebon') }}
                </span>
            </h1>

            <!-- Subheading / Brief Description -->
            <p class="mt-6 text-sm sm:text-base lg:text-lg text-slate-200 leading-relaxed font-normal max-w-2xl mx-auto">
                {{ __('Providing world-class cyber-based higher education with global scholarship support, dormitory facilities, and Indonesian language preparation.') }}
            </p>

            <!-- Dual CTA Action Buttons -->
            <div class="mt-8 sm:mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                @if($heroIsOpen)
                    @guest
                        <!-- Tombol Pendaftaran Utama: Start Application -->
                        <a
                            href="{{ route('register') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-3.5 rounded-xl text-sm sm:text-base font-bold text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-xl shadow-emerald-950/40 hover:shadow-emerald-600/30 transition transform hover:-translate-y-0.5 active:scale-95"
                        >
                            <span>Start Application</span>
                            <span class="text-lg leading-none">&rarr;</span>
                        </a>
                    @else
                        @if(Auth::user()->isMahasiswa())
                            <a
                                href="{{ route('mahasiswa.dashboard') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-3.5 rounded-xl text-sm sm:text-base font-bold text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-xl shadow-emerald-950/40 hover:shadow-emerald-600/30 transition transform hover:-translate-y-0.5 active:scale-95"
                            >
                                <span>Start Application</span>
                                <span class="text-lg leading-none">&rarr;</span>
                            </a>
                        @endif
                    @endguest
                @endif

                <!-- Tombol Read More: Smooth Scroll ke Bagian Informasi/Panduan di Bawah -->
                <a
                    href="#admission-section"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl text-sm sm:text-base font-bold text-white bg-white/10 hover:bg-white/20 active:bg-white/5 border border-white/20 hover:border-white/40 backdrop-blur-md transition transform hover:-translate-y-0.5 active:scale-95 shadow-lg"
                >
                    <span>Read More &darr;</span>
                </a>

                <!-- Tombol Sekunder: Pelajari Program Studi -->
                <a
                    href="{{ route('public.prodi') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl text-sm sm:text-base font-semibold text-slate-200 hover:text-white bg-transparent hover:bg-white/10 border border-white/10 hover:border-white/30 backdrop-blur-md transition transform hover:-translate-y-0.5 active:scale-95 shadow-lg"
                >
                    <span>Explore Programs</span>
                </a>
            </div>

        </div>

        <!-- Quick Stats Cards (4 Cards Grid) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mt-12 sm:mt-16 w-full">
            <!-- Stat 1: Total Program Studi -->
            <div class="bg-white/10 hover:bg-white/15 backdrop-blur-md border border-white/15 rounded-2xl p-4 sm:p-5 text-white transition hover:-translate-y-1 duration-200 shadow-lg">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    {{ $totalPrograms ?? '24' }}+
                </div>
                <div class="text-xs sm:text-sm font-semibold text-slate-200 mt-1">
                    {{ __('Program Studi Internasional') }}
                </div>
                <div class="text-[11px] text-emerald-300/80 mt-0.5">
                    {{ __('Jenjang S1 & Pascasarjana') }}
                </div>
            </div>

            <!-- Stat 2: Full Scholarship Coverage -->
            <div class="bg-white/10 hover:bg-white/15 backdrop-blur-md border border-white/15 rounded-2xl p-4 sm:p-5 text-white transition hover:-translate-y-1 duration-200 shadow-lg">
                <div class="w-10 h-10 rounded-xl bg-teal-500/20 text-teal-300 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    100%
                </div>
                <div class="text-xs sm:text-sm font-semibold text-slate-200 mt-1">
                    {{ __('Full Scholarship Coverage') }}
                </div>
                <div class="text-[11px] text-teal-300/80 mt-0.5">
                    {{ __('Tuition, Dormitory, & Language') }}
                </div>
            </div>

            <!-- Stat 3: Cyber University & Flexible Learning -->
            <div class="bg-white/10 hover:bg-white/15 backdrop-blur-md border border-white/15 rounded-2xl p-4 sm:p-5 text-white transition hover:-translate-y-1 duration-200 shadow-lg">
                <div class="w-10 h-10 rounded-xl bg-cyan-500/20 text-cyan-300 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    {{ __('Cyber Campus') }}
                </div>
                <div class="text-xs sm:text-sm font-semibold text-slate-200 mt-1">
                    {{ __('Islamic University') }}
                </div>
                <div class="text-[11px] text-cyan-300/80 mt-0.5">
                    {{ __('Kuliah Fleksibel & Terintegrasi') }}
                </div>
            </div>

            <!-- Stat 4: Mahasiswa Asing / Mitra Global -->
            <div class="bg-white/10 hover:bg-white/15 backdrop-blur-md border border-white/15 rounded-2xl p-4 sm:p-5 text-white transition hover:-translate-y-1 duration-200 shadow-lg">
                <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-300 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    15+
                </div>
                <div class="text-xs sm:text-sm font-semibold text-slate-200 mt-1">
                    {{ __('Negara & Mitra Global') }}
                </div>
                <div class="text-[11px] text-blue-300/80 mt-0.5">
                    {{ __('Kolaborasi & Jejaring Dunia') }}
                </div>
            </div>
        </div>

    </div>
</section>

<!-- =======================================================================
     2. SECTION ADMISSION (INTEGRATED UNDER HERO WITH ANCHOR ID)
     ======================================================================= -->
<div id="admission-section" class="scroll-mt-12">
    <!-- Banner Hijau Heading -->
    <div class="w-full bg-gradient-to-r from-emerald-900 via-[#065f46] to-teal-950 text-white py-8 border-b border-emerald-800/60 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-medium text-emerald-200 mb-1">
                    <span>International Office Portal (IOP)</span>
                    <span>/</span>
                    <span class="text-white font-semibold">{{ __('International Admission') }}</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight">{{ __('Portal Penerimaan Mahasiswa Asing') }}</h2>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                @if(isset($activePeriod) && $activePeriod)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-800/80 text-emerald-100 border border-emerald-600/50 whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        {{ $activePeriod->clean_intake_label }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-800/80 text-amber-100 border border-amber-600/50 whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                        {{ __('Admissions Closed') }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Main 2-Column Responsive Section -->
    <section class="py-12 lg:py-16 bg-gray-50 min-h-[calc(100vh-20rem)] overflow-x-hidden w-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start w-full">

                <!-- ================= KOLOM KIRI (7/12) ================= -->
                <div class="lg:col-span-7 w-full space-y-8">

                    <!-- Header / Logo: ID Card Document Icon + Big Title -->
                    <div class="flex items-start sm:items-center gap-4 sm:gap-5 pb-6 border-b border-slate-200/90 w-full">
                        <div class="shrink-0 w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-[#065f46] to-[#047857] text-white flex items-center justify-center shadow-lg shadow-emerald-950/20 ring-4 ring-emerald-100">
                            <!-- ID Card Document Icon -->
                            <svg class="w-9 h-9 sm:w-11 sm:h-11" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.364a4.125 4.125 0 0 0-6.338 0 .75.75 0 0 0 .544 1.261h5.25a.75.75 0 0 0 .544-1.261Z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-[#065f46] mb-1.5">
                                {{ __('Office of International Affairs') }}
                            </span>
                            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                                {{ __('International Admission') }}
                            </h2>
                            <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1.5">
                                UIN Siber Syekh Nurjati Cirebon (Cyber Islamic University)
                            </p>
                        </div>
                    </div>

                    <!-- Deskripsi Pembuka & Beasiswa Coverage Card -->
                    <div class="bg-white rounded-2xl p-6 sm:p-7 border border-emerald-100 shadow-xs relative overflow-hidden w-full">
                        <div class="absolute top-0 left-0 w-1.5 h-full bg-[#065f46]"></div>
                        <p class="text-slate-700 text-sm sm:text-base leading-relaxed font-normal">
                            {{ __($introText ?? 'International Admission is a special for foreign students. UIN Siber Syekh Nurjati Cirebon provides with scholarship for eligible applicants covering: free enrollment, training of Bahasa Indonesia, tuition fee, examination fee and dormitory.') }}
                        </p>

                        <!-- Poin-poin Benefit Beasiswa -->
                        <div class="mt-5 pt-4 border-t border-slate-100">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#065f46] block mb-3">
                                {{ __('Coverage of International Scholarship:') }}
                            </span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach ($scholarshipPerks as $perk)
                                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-800">
                                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-[#065f46] flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>{{ __($perk) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Requirements (1 sampai 10) -->
                    <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/80 shadow-xs w-full">
                        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="w-8 h-8 rounded-xl bg-emerald-100 text-[#065f46] flex items-center justify-center font-bold">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </span>
                                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                                    {{ __('Requirements') }}
                                </h3>
                            </div>
                            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full whitespace-nowrap">
                                {{ count($requirements) }} {{ __('Persyaratan Dokumen') }}
                            </span>
                        </div>

                        <!-- Dynamic Numbered List -->
                        <ol class="space-y-3.5 w-full">
                            @foreach ($requirements as $index => $req)
                                @php
                                    $title = is_object($req) ? $req->title : $req;
                                    $desc = is_object($req) ? $req->description : null;
                                    $isMandatory = is_object($req) ? $req->is_mandatory : true;
                                @endphp
                                <li class="flex items-start gap-3.5 p-3 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-200/80 w-full">
                                    <span class="shrink-0 w-7 h-7 rounded-lg bg-[#065f46] text-white flex items-center justify-center font-bold text-xs shadow-xs mt-0.5">
                                        {{ $index + 1 }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-sm font-semibold text-slate-900 leading-relaxed pt-0.5">
                                                {{ __($title) }}
                                            </span>
                                            @if (! $isMandatory)
                                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 uppercase">Optional</span>
                                            @endif
                                        </div>
                                        @if ($desc)
                                            <p class="text-xs text-slate-500 mt-0.5">{{ $desc }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                </div>

                <!-- ================= KOLOM KANAN (5/12) ================= -->
                <div class="lg:col-span-5 w-full space-y-6 lg:sticky lg:top-28">

                    <!-- Header Schedule -->
                    <div class="flex items-center justify-between w-full">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-[#065f46] text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <h3 class="text-2xl font-black text-slate-900 tracking-tight">{{ __('Schedule') }}</h3>
                        </div>
                        <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider bg-emerald-100 px-2.5 py-0.5 rounded-full whitespace-nowrap">
                            {{ __('Admission Timeline') }}
                        </span>
                    </div>

                    <!-- Kotak / Card Jadwal (Card timeline border-emerald-600 w-full) -->
                    <div class="bg-white rounded-2xl border border-emerald-600 overflow-hidden shadow-sm w-full">
                        <div class="bg-gradient-to-r from-[#065f46] to-emerald-800 px-5 py-3.5 text-white flex items-center justify-between w-full">
                            <span class="text-xs font-bold uppercase tracking-wider">{{ __('Tahapan / Stage') }}</span>
                            <span class="text-xs font-bold uppercase tracking-wider">{{ __('Jadwal / Status') }}</span>
                        </div>

                        <div class="divide-y divide-emerald-100 w-full">
                            @foreach ($schedules as $sched)
                                @php
                                    $isHighlighted = (bool) (data_get($sched, 'is_highlighted') ?? data_get($sched, 'highlight', false));
                                    $stageName = data_get($sched, 'stage_name') ?? data_get($sched, 'stage', '');
                                    $dateLabel = data_get($sched, 'date_label') ?? data_get($sched, 'date', 'TBA');
                                @endphp
                                <div class="p-3.5 sm:p-4 flex items-center justify-between gap-3 w-full {{ $isHighlighted ? 'bg-emerald-50/60' : 'bg-white hover:bg-slate-50' }} transition">
                                    <div class="flex items-start gap-2.5 min-w-0 flex-1">
                                        <span class="w-2 h-2 rounded-full {{ $isHighlighted ? 'bg-[#065f46]' : 'bg-slate-300' }} mt-1.5 shrink-0"></span>
                                        <span class="text-xs sm:text-sm font-semibold {{ $isHighlighted ? 'text-[#065f46]' : 'text-slate-800' }} leading-snug">
                                            {{ __($stageName) }}
                                        </span>
                                    </div>
                                    <div class="shrink-0">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold whitespace-nowrap {{ $isHighlighted ? 'bg-[#065f46] text-white shadow-xs' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                                            {{ $dateLabel }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tombol Aksi: Registration / Apply Now (w-full) -->
                    <div class="w-full">
                        @if(isset($activePeriod) && $activePeriod && $activePeriod->registration_status === 'upcoming')
                            <div class="p-5 rounded-2xl bg-blue-50 border border-blue-200 text-blue-900 text-center space-y-2 shadow-xs">
                                <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 text-blue-700 mx-auto">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-sm text-blue-900">{{ __('Pendaftaran Akan Segera Dibuka (Upcoming Intake)') }}</h3>
                                <p class="text-xs text-blue-700 leading-relaxed max-w-xs mx-auto">
                                    {{ __('Pendaftaran untuk periode :period dibuka pada :date. Silakan persiapkan berkas pendaftaran Anda.', [
                                        'period' => $activePeriod->name,
                                        'date' => $activePeriod->start_date ? $activePeriod->start_date->translatedFormat('d F Y') : '-'
                                    ]) }}
                                </p>
                            </div>
                        @elseif((isset($isRegistrationClosed) && $isRegistrationClosed) || (isset($activePeriod) && $activePeriod && $activePeriod->registration_status === 'closed'))
                            <div class="p-5 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 text-center space-y-2 shadow-xs">
                                <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-amber-100 text-amber-700 mx-auto">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-sm text-amber-900">{{ __('Pendaftaran Resmi Ditutup (Registration Closed)') }}</h3>
                                <p class="text-xs text-amber-700 leading-relaxed max-w-xs mx-auto">
                                    {{ __('Mohon maaf, pendaftaran mahasiswa internasional untuk periode ini telah resmi ditutup. Silakan pantau berkala situs ini untuk pembukaan gelombang berikutnya.') }}
                                </p>
                            </div>
                        @else
                            @guest
                                <a
                                    href="{{ route('register') }}"
                                    class="w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl text-base font-bold text-white bg-[#065f46] hover:bg-[#044e3a] active:bg-[#003d33] shadow-lg shadow-emerald-900/25 hover:shadow-xl hover:shadow-emerald-900/35 transition transform hover:-translate-y-0.5 active:scale-[0.99] text-center"
                                >
                                    <span>{{ __('Start Application') }}</span>
                                    <span class="text-xl leading-none">&rarr;</span>
                                </a>
                            @else
                                @if (Auth::user()->isMahasiswa())
                                    <a
                                        href="{{ route('mahasiswa.dashboard') }}"
                                        class="w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl text-base font-bold text-white bg-[#065f46] hover:bg-[#044e3a] shadow-lg shadow-emerald-900/25 transition text-center"
                                    >
                                        <span>Lanjutkan di Portal Mahasiswa</span>
                                        <span class="text-xl leading-none">&rarr;</span>
                                    </a>
                                @else
                                    <a
                                        href="{{ route('admin.dashboard') }}"
                                        class="w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl text-base font-bold text-white bg-purple-700 hover:bg-purple-800 shadow-lg transition text-center"
                                    >
                                        <span>Buka Panel Admin</span>
                                        <span class="text-xl leading-none">&rarr;</span>
                                    </a>
                                @endif
                            @endguest

                            <p class="text-center text-xs text-slate-500 mt-2.5">
                                {{ __('Akun pendaftaran Anda akan langsung aktif untuk melengkapi berkas & biodata.') }}
                            </p>
                        @endif
                    </div>

                    <!-- Info Help Desk Card -->
                    <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-2xs space-y-3 w-full">
                        <div class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#065f46]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ __('International Office Desk') }}</span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            {{ __('Butuh bantuan seputar dokumen terjemahan, visa pelajar (Study Permit), atau program beasiswa? Hubungi tim admisi kami:') }}
                        </p>
                        <div class="pt-2 border-t border-slate-100 flex flex-col gap-1.5 text-xs text-slate-700 font-medium">
                            <span class="flex items-center gap-2">
                                <span class="text-[#065f46] font-bold">Email:</span> international@uinssc.ac.id
                            </span>
                            <span class="flex items-center gap-2">
                                <span class="text-[#065f46] font-bold">Portal:</span> https://international.uinssc.ac.id
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>
@endsection
