@extends('layouts.app')

@section('title', 'International Student Scholarships - UIN Siber Syekh Nurjati Cirebon')

@section('content')
<!-- =======================================================================
     HEADER & BREADCRUMB BANNER (100% FULL ENGLISH)
     ======================================================================= -->
<div class="w-full bg-gradient-to-r from-emerald-950 via-[#065f46] to-teal-950 text-white py-10 sm:py-14 border-b border-emerald-800/60 relative overflow-hidden">
    <!-- Ambient Glow Background -->
    <div class="absolute inset-0 bg-[radial-gradient(#34d399_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-emerald-500/20 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl">
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-xs font-semibold text-emerald-300 mb-3 tracking-wide uppercase">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                <span>/</span>
                <span class="text-white">Scholarships</span>
            </div>

            <!-- Main Title & Subtitle -->
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-tight">
                International Student Scholarships
            </h1>
            <p class="mt-3 text-sm sm:text-base text-emerald-100/90 leading-relaxed font-normal">
                UIN Siber Syekh Nurjati Cirebon provides prestigious scholarship pathways to support global talents and foster academic excellence.
            </p>
        </div>
    </div>
</div>

<!-- =======================================================================
     SCHOLARSHIPS CARDS GRID SECTION
     ======================================================================= -->
<section class="py-12 sm:py-16 bg-slate-50 min-h-[calc(100vh-22rem)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Top Information Banner -->
        <div class="mb-10 bg-white rounded-2xl p-5 sm:p-6 border border-emerald-100 shadow-2xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 shadow-2xs">
                    <!-- Gold Medal / Award Icon -->
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm0 18a8 8 0 110-16 8 8 0 010 16zm1-13h-2v6l5.25 3.15.75-1.23-4.5-2.67V7z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-900">Merit-Based & Bilateral Partnership Funding</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Scholarships are awarded during the admission screening process based on portfolio and academic interview evaluation.</p>
                </div>
            </div>
            @if(isset($activePeriod) && $activePeriod)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    {{ $activePeriod->clean_intake_label ?? 'Active Intake' }}
                </span>
            @endif
        </div>

        <!-- Scholarship Cards Grid (3 Columns) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch">
            @forelse ($scholarships as $sch)
                @php
                    $isOpen = (bool) $sch->is_active;
                    $coverageType = $sch->coverage_type ?? 'Full';
                    $quota = $sch->quota ?? 0;
                    $addReqs = $sch->parsed_requirements;
                @endphp
                <div class="bg-white rounded-2xl border {{ $isOpen ? 'border-slate-200/90 hover:border-emerald-500 hover:shadow-xl' : 'border-slate-200 opacity-90' }} shadow-xs flex flex-col justify-between transition duration-200 overflow-hidden group">

                    <!-- Top Bar Accent -->
                    <div class="h-2 w-full {{ $isOpen ? ($coverageType === 'Full' ? 'bg-gradient-to-r from-emerald-600 to-teal-500' : 'bg-gradient-to-r from-blue-600 to-cyan-500') : 'bg-slate-300' }}"></div>

                    <!-- Card Body -->
                    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between space-y-6">
                        <div>
                            <!-- Header: Icon & Status Badge -->
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <!-- Gold Coin / Ribbon Icon -->
                                <div class="w-12 h-12 rounded-2xl {{ $isOpen ? 'bg-amber-50 text-amber-600 ring-4 ring-amber-100/60' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center shrink-0 shadow-2xs">
                                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                <!-- Status Badge -->
                                <div>
                                    @if ($isOpen)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300/80 shadow-2xs">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                            Open for Fall Intake
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Closed / Applications Filled
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Scheme Name -->
                            <h2 class="text-xl font-black text-slate-900 group-hover:text-emerald-700 transition leading-snug">
                                {{ $sch->name }}
                            </h2>

                            <!-- Coverage Tag & Quota -->
                            <div class="mt-2.5 flex items-center gap-2 flex-wrap text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold {{ $coverageType === 'Full' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                    {{ $coverageType }} Coverage
                                </span>
                                @if($quota > 0)
                                    <span class="text-slate-400">•</span>
                                    <span class="text-slate-500 font-medium">Quota: <strong class="text-slate-800">{{ $quota }} Seats</strong></span>
                                @endif
                            </div>

                            <!-- Section: Scholarship Coverage -->
                            <div class="mt-5 pt-4 border-t border-slate-100 space-y-2">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">
                                    Scholarship Coverage:
                                </span>
                                <div class="p-3 rounded-xl bg-emerald-50/50 border border-emerald-100/70 text-xs font-medium text-emerald-950 leading-relaxed">
                                    {{ $sch->coverage_details ?: 'Full tuition waiver, student dormitory, and Indonesian language preparation.' }}
                                </div>
                            </div>

                            <!-- Section: Target Recipients / Eligibility -->
                            <div class="mt-4 space-y-1.5">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">
                                    Target Recipients / Eligibility:
                                </span>
                                <p class="text-xs text-slate-600 leading-relaxed font-normal">
                                    {{ $sch->eligibility ?: 'Foreign citizens holding a valid passport with outstanding academic track record.' }}
                                </p>
                            </div>

                            <!-- Specific Additional Requirements (if configured) -->
                            @if(! empty($addReqs))
                                <div class="mt-4 pt-3 border-t border-slate-100">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block mb-1.5">
                                        Required Supporting Documents:
                                    </span>
                                    <ul class="text-xs text-slate-600 space-y-1">
                                        @foreach($addReqs as $reqItem)
                                            <li class="flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                </svg>
                                                <span>{{ $reqItem }} (PDF, max 2MB)</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <!-- Card Action Button -->
                        <div class="mt-6 pt-5 border-t border-slate-100">
                            @if ($isOpen)
                                <a
                                    href="{{ route('scholarships.show', $sch->slug) }}"
                                    class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#065f46] hover:bg-[#044e3a] active:bg-[#003d33] shadow-md shadow-emerald-950/20 hover:shadow-lg transition transform hover:-translate-y-0.5 active:scale-[0.99] text-center"
                                >
                                    <span>View Details & Apply</span>
                                    <span class="text-base leading-none">&rarr;</span>
                                </a>
                            @else
                                <a
                                    href="{{ route('scholarships.show', $sch->slug) }}"
                                    class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-xs sm:text-sm font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition text-center"
                                >
                                    <span>View Details</span>
                                    <span class="text-base leading-none">&rarr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl p-12 text-center border border-slate-200">
                    <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-4">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-800">No Scholarship Schemes Published</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Scholarship information for the next admission intake will be announced soon. Please check back regularly.</p>
                </div>
            @endforelse
        </div>

    </div>
</section>
@endsection

