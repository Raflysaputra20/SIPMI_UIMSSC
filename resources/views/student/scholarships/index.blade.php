@extends('layouts.student')

@section('title', 'International Scholarships - Student Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 font-sans">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1.5">
                <a href="{{ route('student.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
                <span class="text-slate-300">/</span>
                <span class="text-emerald-700 font-bold">Scholarship Opportunities</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                International Student Scholarships
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                As an officially accepted international student at UIN Siber Syekh Nurjati Cirebon, you are eligible to apply for institutional scholarship grants.
            </p>
        </div>

        <div class="flex items-center gap-2 self-start md:self-auto">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-300">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Academic Admission: Accepted
            </span>
        </div>
    </div>

    @include('components.alert')

    <!-- Section 1: My Submitted Applications (if any) -->
    @if ($myScholarshipApplications->isNotEmpty())
        <div class="mb-10">
            <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight mb-4 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                <span>My Scholarship Applications & Status</span>
            </h2>

            <div class="space-y-4">
                @foreach ($myScholarshipApplications as $myApp)
                    @php
                        $badge = $myApp->status_badge;
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 hover:border-emerald-300 transition">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-base font-bold text-slate-900">
                                        {{ $myApp->scholarship->name }}
                                    </h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badge['bg'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500">
                                    Applied on {{ $myApp->created_at->translatedFormat('d F Y H:i') }} &bull; {{ $myApp->documents->count() }} Supporting documents submitted
                                </p>
                            </div>

                            <a
                                href="{{ route('student.scholarships.tracker', $myApp->id) }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition shadow-xs self-start sm:self-auto"
                            >
                                <span>View Selection Tracker</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Section 2: Available Scholarship Schemes -->
    <div>
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    <span>Available Scholarship Schemes</span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Select a scholarship scheme to review specific eligibility criteria and submit required supporting documents.</p>
            </div>
            <span class="text-xs font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-xl border border-emerald-200">
                {{ $scholarships->count() }} Schemes Open
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse ($scholarships as $sch)
                @php
                    $reqDocs = $sch->parsed_requirements;
                    $alreadyApplied = $myScholarshipApplications->firstWhere('scholarship_id', $sch->id);
                @endphp

                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs hover:border-emerald-400 hover:shadow-md transition duration-200 flex flex-col justify-between p-6 sm:p-8">
                    <div>
                        <!-- Top Badges -->
                        <div class="flex items-center gap-2 flex-wrap mb-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider {{ $sch->coverage_type === 'Full' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-blue-100 text-blue-800 border border-blue-200' }}">
                                {{ $sch->coverage_type === 'Full' ? 'FULL COVERAGE' : 'PARTIAL GRANT' }}
                            </span>
                            <span class="text-xs font-bold text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-md">
                                Quota: {{ $sch->quota }} Seats
                            </span>
                        </div>

                        <!-- Title -->
                        <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight mb-2">
                            {{ $sch->name }}
                        </h3>

                        <!-- Coverage details -->
                        <div class="p-3.5 rounded-2xl bg-emerald-50/60 border border-emerald-200/70 text-xs text-emerald-950 font-medium mb-4 leading-relaxed">
                            <strong class="text-emerald-900 block mb-0.5">Benefits Covered:</strong>
                            {{ $sch->coverage_details }}
                        </div>

                        <!-- Eligibility -->
                        @if ($sch->eligibility)
                            <div class="text-xs text-slate-600 mb-4">
                                <strong class="text-slate-800 block mb-0.5">Target & Eligibility:</strong>
                                <p class="line-clamp-2">{{ $sch->eligibility }}</p>
                            </div>
                        @endif

                        <!-- Specific Required Documents -->
                        <div class="pt-3 border-t border-slate-100">
                            <span class="text-[11px] font-bold text-slate-700 uppercase tracking-wider block mb-2">
                                Specific Required Documents ({{ count($reqDocs) }}):
                            </span>
                            <ul class="space-y-1.5">
                                @forelse ($reqDocs as $rDoc)
                                    <li class="flex items-center gap-2 text-xs text-slate-700">
                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span class="truncate">{{ $rDoc }}</span>
                                    </li>
                                @empty
                                    <li class="text-xs text-slate-400 italic">No additional specific documents required.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="pt-6 mt-6 border-t border-slate-100">
                        @if ($alreadyApplied)
                            <a
                                href="{{ route('student.scholarships.tracker', $alreadyApplied->id) }}"
                                class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-xs sm:text-sm font-bold text-emerald-900 bg-emerald-100 hover:bg-emerald-200 border border-emerald-300 transition text-center"
                            >
                                <span>Already Applied &bull; Track Status</span>
                                <span>&rarr;</span>
                            </a>
                        @else
                            <a
                                href="{{ route('student.scholarships.apply', $sch->slug) }}"
                                class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-xs sm:text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 transition shadow-md shadow-emerald-950/20 text-center"
                            >
                                <span>Apply for This Scholarship</span>
                                <span>&rarr;</span>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400 text-xs">
                    No active scholarship schemes are currently open for registration.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

