@extends('layouts.app')

@section('title', 'Official Document Verification - IOP UINSSC')

@section('content')
<div class="py-12 bg-slate-50 min-h-[calc(100vh-16rem)] flex items-center justify-center">
    <div class="max-w-2xl w-full mx-auto px-4 sm:px-6">
        @if($isValid && $application)
            <!-- Verified Card -->
            <div class="bg-white rounded-3xl border border-emerald-200/80 shadow-xl overflow-hidden">
                <!-- Top Trust Header Banner -->
                <div class="bg-gradient-to-r from-emerald-800 to-teal-900 text-white p-6 sm:p-8 text-center relative overflow-hidden">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md text-emerald-300 border border-white/20 mb-3 shadow-inner">
                        <svg class="w-9 h-9 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-200 border border-emerald-400/30 mb-2">
                        Official Academic Verification
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Authentic Letter of Acceptance</h1>
                    <p class="text-xs sm:text-sm text-emerald-100/90 mt-1.5 max-w-md mx-auto">
                        State Islamic University of Siber Syekh Nurjati Cirebon &bull; International Office &amp; Partnership
                    </p>
                </div>

                <!-- Verified Details Body -->
                <div class="p-6 sm:p-8 space-y-6">
                    <!-- Status Banner -->
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="text-xs text-emerald-900 leading-relaxed">
                            <strong class="font-bold text-sm block text-emerald-950">Valid &amp; Legitimate Electronic Document</strong>
                            This letter is certified by the International Office of UINSSC. The applicant below is officially admitted as an international student for the specified academic program.
                        </div>
                    </div>

                    <!-- Meta Table -->
                    <div class="divide-y divide-slate-100 border border-slate-200 rounded-2xl overflow-hidden bg-slate-50/50 text-xs sm:text-sm">
                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <span class="text-slate-500 font-medium">Document Ref. No:</span>
                            <span class="font-mono font-bold text-slate-900">{{ $application->loa_number ?? '-' }}</span>
                        </div>
                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <span class="text-slate-500 font-medium">Candidate Full Name:</span>
                            <span class="font-bold text-slate-900">{{ $application->full_name }}</span>
                        </div>
                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <span class="text-slate-500 font-medium">Application Number:</span>
                            <span class="font-mono font-bold text-emerald-700">{{ $application->application_number }}</span>
                        </div>
                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <span class="text-slate-500 font-medium">Passport / ID Number:</span>
                            <span class="font-mono text-slate-800">{{ $application->passport_number ?? '-' }}</span>
                        </div>
                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <span class="text-slate-500 font-medium">Nationality / Country:</span>
                            <span class="font-bold text-slate-800">{{ $application->country_of_origin ?? '-' }}</span>
                        </div>
                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <span class="text-slate-500 font-medium">Admitted Study Program:</span>
                            <span class="font-bold text-[#065f46]">{{ $application->studyProgram?->name ?? '-' }}</span>
                        </div>
                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <span class="text-slate-500 font-medium">Degree Level:</span>
                            <span class="font-semibold text-slate-800">{{ $application->degree_level ?? 'Bachelor' }}</span>
                        </div>
                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <span class="text-slate-500 font-medium">Scholarship Scheme:</span>
                            <span class="font-bold text-emerald-700">{{ $application->scholarship_scheme ?? 'Full International Scholarship' }}</span>
                        </div>
                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <span class="text-slate-500 font-medium">Academic Period (Intake):</span>
                            <span class="font-semibold text-slate-800">{{ $application->academicPeriod?->name ?? '-' }}</span>
                        </div>
                        <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <span class="text-slate-500 font-medium">Issued Date:</span>
                            <span class="font-semibold text-slate-800">{{ $application->loa_issued_at ? $application->loa_issued_at->translatedFormat('F d, Y') : '-' }}</span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                        <a
                            href="{{ route('public.loa.download', $application->loa_hash) }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider transition shadow-sm"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh / Download Official PDF</span>
                        </a>
                        <a
                            href="{{ route('home') }}"
                            class="w-full sm:w-auto text-center px-4 py-3 rounded-xl border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-semibold text-xs transition"
                        >
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Invalid / Not Found Card -->
            <div class="bg-white rounded-3xl border border-rose-200 shadow-xl overflow-hidden p-8 text-center space-y-4">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-rose-100 text-rose-600 mx-auto">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h1 class="text-xl font-extrabold text-slate-900">Document Verification Failed</h1>
                <p class="text-xs sm:text-sm text-slate-600 max-w-md mx-auto leading-relaxed">
                    The requested document hash could not be validated in our international admissions database. The document may have been revoked, expired, or invalid.
                </p>
                <div class="font-mono text-xs text-slate-400 bg-slate-50 p-2 rounded-lg break-all">
                    Hash: {{ $hash }}
                </div>
                <div class="pt-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs">
                        Kembali ke Situs Resmi
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
