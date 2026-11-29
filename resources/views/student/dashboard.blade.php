@extends('layouts.student')

@section('title', 'Student Admission Portal - UINSSC')

@section('content')
<div
    class="py-8 sm:py-10 bg-slate-100 min-h-[calc(100vh-16rem)] font-sans"
    x-data="{
        reuploadModalOpen: false,
        selectedDoc: {
            id: null,
            title: '',
            code: '',
            admin_feedback: '',
            isPhoto: false,
            action: ''
        },
        openReupload(id, title, code, feedback) {
            const isPhotoDoc = (code === 'photo' || code === 'pas_foto' || code === 'formal_photo');
            this.selectedDoc = {
                id: id,
                title: title,
                code: code,
                admin_feedback: feedback || 'Please re-upload a clear and valid replacement document in PDF format.',
                isPhoto: isPhotoDoc,
                action: '{{ url('/student/documents') }}/' + id + '/reupload'
            };
            this.reuploadModalOpen = true;
        }
    }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- ============================================================ -->
        <!-- 0. FLASH MESSAGES & SYSTEM ALERTS                           -->
        <!-- ============================================================ -->
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm flex items-center justify-between gap-3 shadow-xs">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 font-bold text-xs">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm flex items-center justify-between gap-3 shadow-xs">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-rose-500 hover:text-rose-800 font-bold text-xs">✕</button>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-1">
                <div class="font-bold flex items-center gap-2 text-rose-800">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Please correct the following errors:</span>
                </div>
                <ul class="list-disc list-inside pl-1 space-y-0.5 text-rose-700">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ============================================================ -->
        <!-- SECTION 1: HEADER PROFIL MAHASISWA (FULL ENGLISH)           -->
        <!-- ============================================================ -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm relative overflow-hidden">
            <div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-emerald-50/70 pointer-events-none blur-2xl"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <!-- User Profile Details -->
                <div class="space-y-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            International Student Self-Service Portal
                        </span>
                        <span class="text-xs text-slate-400">&bull;</span>
                        <span class="text-xs font-medium text-slate-600">
                            Intake Session: <strong class="text-slate-900">{{ $period?->name ?? 'Fall Intake 2027/2028' }}</strong>
                        </span>
                    </div>

                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Welcome, {{ $application->full_name }}
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Track your admission application progress, verification status, and official Letter of Acceptance.
                        </p>
                    </div>

                    <!-- Metadata Chips -->
                    <div class="flex items-center gap-3 sm:gap-4 text-xs sm:text-sm text-slate-600 flex-wrap pt-2">
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-400 text-xs">Registration No:</span>
                            <span class="font-mono font-bold text-slate-900 bg-slate-100 px-2.5 py-0.5 rounded-lg border border-slate-200 shadow-2xs">
                                {{ $application->application_number }}
                            </span>
                        </div>
                        <span class="text-slate-300 hidden sm:inline">&bull;</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-400 text-xs">Country of Origin:</span>
                            <span class="font-semibold text-slate-800">{{ $application->country_of_origin ?? 'Not Specified' }}</span>
                        </div>
                        <span class="text-slate-300 hidden sm:inline">&bull;</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-400 text-xs">Chosen Program:</span>
                            <span class="font-bold text-[#065f46]">
                                {{ $application->studyProgram?->name ?? 'Program Pending Selection' }}
                                <span class="text-xs font-semibold text-slate-500">({{ $application->degree_level ?? 'Bachelor' }})</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0 pt-2 lg:pt-0">
                    <!-- Print Registration Card PDF -->
                    <a
                        href="{{ route('student.card.download') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-sm"
                        title="Download official registration confirmation card (PDF)"
                    >
                        <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span class="sr-only">Cetak Kartu Registrasi (PDF)</span>
                        <span>Print Registration Card (PDF)</span>
                    </a>

                    <!-- Letter of Acceptance (LoA) Button -->
                    @if($application->isAccepted())
                        <a
                            href="{{ route('student.loa', $application->id) }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black transition shadow-lg shadow-emerald-500/20 ring-4 ring-emerald-400/20"
                            title="Download Official Letter of Acceptance (PDF)"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Download Official LoA (PDF)</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- SECTION 2: ADMISSION STATUS BANNER (DYNAMIC STATUS CARD)     -->
        <!-- ============================================================ -->
        @if($totalRejected > 0 || $application->status === 'action_required')
            <!-- STATUS: ACTION REQUIRED / DOCUMENT REVISION NEEDED -->
            <div class="p-6 sm:p-7 rounded-3xl bg-gradient-to-r from-amber-50 via-rose-50/50 to-amber-50 border-2 border-rose-300/80 shadow-md shadow-rose-500/5 relative overflow-hidden">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-rose-600 text-white flex items-center justify-center shrink-0 shadow-sm mt-0.5 sm:mt-0">
                            <svg class="w-6 h-6 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-black uppercase tracking-wider bg-rose-100 text-rose-800 border border-rose-300">
                                    Action Required &bull; Document Revision Needed
                                </span>
                                <span class="text-xs text-rose-600 font-bold">({{ $totalRejected }} Document(s) Flagged)</span>
                            </div>
                            <h2 class="text-lg font-bold text-slate-900">
                                Attention: Document revisions are required
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-600 max-w-3xl leading-relaxed">
                                Please review the feedback remarks provided by the International Office admissions committee below, and re-upload the marked documents in <strong>valid PDF format (max 2MB)</strong>.
                            </p>
                        </div>
                    </div>
                    <a
                        href="#documents-tracker"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs shrink-0 self-end sm:self-center"
                    >
                        <span>Review Flagged Documents</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>
                </div>
            </div>

        @elseif($application->isAccepted())
            <!-- STATUS: CONGRATULATIONS! ACCEPTED -->
            <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-emerald-50 via-teal-50/70 to-emerald-50 border-2 border-emerald-400 shadow-xl shadow-emerald-500/10 ring-4 ring-emerald-500/10 relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-44 h-44 rounded-full bg-emerald-200/50 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shrink-0 shadow-md ring-4 ring-emerald-100">
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                                    Congratulations! Accepted
                                </span>
                                @if($application->loa_number)
                                    <span class="text-xs font-mono font-semibold text-emerald-800 bg-white/80 px-2 py-0.5 rounded-md border border-emerald-200">
                                        Decree No: {{ $application->loa_number }}
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                                Official Admission Granted &bull; Universitas Islam Negeri Siber Syekh Nurjati Cirebon
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-700 max-w-3xl leading-relaxed">
                                We are pleased to notify you that your international application for <strong>{{ $application->studyProgram?->name }}</strong> has been officially approved. Your digital Letter of Acceptance (LoA) with verifiable authentication QR Code is ready to download.
                            </p>
                        </div>
                    </div>

                    <!-- Prominent LoA Download & Scholarship Action Buttons -->
                    <div class="shrink-0 w-full lg:w-auto pt-2 lg:pt-0 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <a
                            href="{{ route('student.loa', $application->id) }}"
                            class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-sm tracking-wide transition transform hover:-translate-y-0.5 shadow-xl shadow-emerald-600/30 ring-4 ring-emerald-400/30 text-center"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Download Official LoA</span>
                        </a>

                        <a
                            href="{{ route('student.scholarships.index') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-white hover:bg-emerald-50 text-emerald-800 border-2 border-emerald-400 font-black text-sm tracking-wide transition shadow-sm text-center"
                        >
                            <span>Apply for Internal Scholarship &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

        @elseif($application->status === 'interview_scheduled' || !empty($application->interview_date))
            <!-- STATUS: INTERVIEW INVITATION (ONLINE ASSESSMENT SCHEDULED) -->
            <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-purple-50 via-indigo-50/70 to-purple-50 border-2 border-indigo-300 shadow-lg shadow-indigo-500/5 relative overflow-hidden">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shrink-0 shadow-md ring-4 ring-indigo-100">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-purple-100 text-purple-800 border border-purple-300 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-purple-600 animate-ping"></span>
                                    Interview Invitation &bull; Online Assessment Scheduled
                                </span>
                                @if($application->interview_platform)
                                    <span class="text-xs font-semibold text-indigo-700 bg-white/80 px-2.5 py-0.5 rounded-md border border-indigo-200">
                                        {{ $application->interview_platform }}
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                                Online Admission Interview Invitation
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-700 max-w-3xl leading-relaxed">
                                You have passed the document screening! Your online interview is scheduled on <strong>{{ $application->interview_date ? $application->interview_date->format('l, d F Y - H:i') . ' WIB' : 'TBA' }}</strong>. Please join the meeting room on time.
                            </p>

                            <!-- Interview Details Box -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-xs text-slate-800 bg-white/80 p-3.5 rounded-2xl border border-indigo-100 max-w-2xl">
                                <div>
                                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Scheduled Date &amp; Time</span>
                                    <span class="font-bold text-indigo-950 text-sm">
                                        {{ $application->interview_date ? $application->interview_date->format('l, d F Y - H:i') . ' WIB' : 'TBA' }}
                                    </span>
                                    <span class="text-[10px] text-slate-500 block">Western Indonesia Time (UTC+7)</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Interviewer / Examiner</span>
                                    <span class="font-semibold text-slate-800">
                                        {{ $application->interview_interviewer ?? 'Admissions Committee' }}
                                    </span>
                                </div>
                                @if($application->interview_notes)
                                    <div class="sm:col-span-2 pt-1 border-t border-slate-100">
                                        <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Candidate Instructions</span>
                                        <p class="text-slate-600 text-[11px] mt-0.5">{{ $application->interview_notes }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Meeting Link Button -->
                    @if($application->interview_link)
                        <div class="shrink-0 w-full lg:w-auto pt-2 lg:pt-0">
                            <a
                                href="{{ $application->interview_link }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="w-full lg:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-sm tracking-wide transition transform hover:-translate-y-0.5 shadow-xl shadow-indigo-600/25 ring-4 ring-indigo-400/20"
                            >
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <span>Join Online Interview</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        @elseif($application->status === 'passed_document_screening')
            <!-- STATUS: DOCUMENT SCREENING PASSED -->
            <div class="p-6 sm:p-7 rounded-3xl bg-gradient-to-r from-cyan-50 via-teal-50/50 to-cyan-50 border-2 border-cyan-300 shadow-md shadow-cyan-500/5 relative overflow-hidden">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-cyan-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-cyan-100 text-cyan-800 border border-cyan-300">
                                Document Screening Passed &bull; Eligible for Interview
                            </span>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">
                            All 10 required credentials have been verified and approved
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 max-w-3xl leading-relaxed">
                            Your application dossier has met all academic and administrative criteria. The International Office admissions committee will schedule your online interview session shortly. Please check this portal regularly.
                        </p>
                    </div>
                </div>
            </div>

        @elseif($application->status === 'rejected')
            <!-- STATUS: APPLICATION UNSUCCESSFUL -->
            <div class="p-6 sm:p-7 rounded-3xl bg-slate-50 border border-slate-300 shadow-sm relative overflow-hidden">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-slate-200 text-slate-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-100 text-rose-800 border border-rose-200">
                            Admission Decision &bull; Application Unsuccessful
                        </span>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">
                            Admission Outcome Notice
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 max-w-3xl leading-relaxed">
                            Thank you for your interest in pursuing your higher education at UIN Siber Syekh Nurjati Cirebon. Following rigorous evaluation by the international admissions committee, we regret to inform you that we are unable to offer you admission for this intake session. We wish you success in your future academic endeavors.
                        </p>
                    </div>
                </div>
            </div>

        @else
            <!-- STATUS: APPLICATION SUBMITTED (UNDER INITIAL REVIEW) -->
            <div class="p-6 sm:p-7 rounded-3xl bg-gradient-to-r from-blue-50/80 via-indigo-50/40 to-blue-50/80 border border-blue-200 shadow-sm relative overflow-hidden">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-6 h-6 animate-spin" style="animation-duration: 4s;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-300">
                            Application Submitted &bull; Under Initial Review
                        </span>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">
                            Your dossier is currently queued for evaluation
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 max-w-3xl leading-relaxed">
                            Your documents have been safely received and are being examined by the International Office and Partnership (IOP) verification team. Please check back regularly for updates.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- ============================================================ -->
        <!-- PIPELINE STEPS (ADMISSION PROGRESS TRACKER)                  -->
        <!-- ============================================================ -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Step 1: Dossier Submission -->
            <div class="p-4 rounded-2xl border transition {{ in_array($application->status, ['submitted', 'under_review', 'action_required', 'passed_document_screening', 'interview_scheduled', 'accepted', 'rejected']) ? 'bg-white border-emerald-200 shadow-2xs' : 'bg-slate-50 border-slate-200 opacity-60' }}">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Step 1</span>
                    <span class="text-xs text-emerald-600 font-bold flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Completed
                    </span>
                </div>
                <div class="font-bold text-slate-900 text-sm">Dossier Submission</div>
                <p class="text-[11px] text-slate-500 mt-0.5">10 required credentials uploaded.</p>
            </div>

            <!-- Step 2: Verification & Review -->
            <div class="p-4 rounded-2xl border transition {{ in_array($application->status, ['passed_document_screening', 'interview_scheduled', 'accepted', 'rejected']) ? 'bg-white border-emerald-200 shadow-2xs' : 'bg-white border-amber-300 ring-2 ring-amber-500/10 shadow-2xs' }}">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Step 2</span>
                    @if(in_array($application->status, ['passed_document_screening', 'interview_scheduled', 'accepted', 'rejected']))
                        <span class="text-xs text-emerald-600 font-bold flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Verified
                        </span>
                    @elseif($application->status === 'action_required')
                        <span class="text-xs text-rose-600 font-bold flex items-center gap-1">
                            Revision Needed
                        </span>
                    @else
                        <span class="text-xs text-amber-600 font-bold flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                            In Progress
                        </span>
                    @endif
                </div>
                <div class="font-bold text-slate-900 text-sm">Credential Screening</div>
                <p class="text-[11px] text-slate-500 mt-0.5">Document authenticity verification.</p>
            </div>

            <!-- Step 3: Online Interview -->
            <div class="p-4 rounded-2xl border transition {{ in_array($application->status, ['accepted', 'rejected']) ? 'bg-white border-emerald-200 shadow-2xs' : ($application->status === 'interview_scheduled' ? 'bg-white border-indigo-300 ring-2 ring-indigo-500/10 shadow-2xs' : 'bg-slate-50 border-slate-200 opacity-60') }}">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Step 3</span>
                    @if(in_array($application->status, ['accepted', 'rejected']))
                        <span class="text-xs text-emerald-600 font-bold flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Evaluated
                        </span>
                    @elseif($application->status === 'interview_scheduled')
                        <span class="text-xs text-indigo-600 font-bold flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                            Scheduled
                        </span>
                    @else
                        <span class="text-xs text-slate-400">Pending</span>
                    @endif
                </div>
                <div class="font-bold text-slate-900 text-sm">Online Interview</div>
                <p class="text-[11px] text-slate-500 mt-0.5">Faculty assessment &amp; oral examination.</p>
            </div>

            <!-- Step 4: Final Decision & LoA -->
            <div class="p-4 rounded-2xl border transition {{ $application->isAccepted() ? 'bg-emerald-50 border-emerald-300 ring-2 ring-emerald-500/20 shadow-2xs' : ($application->status === 'rejected' ? 'bg-rose-50 border-rose-300' : 'bg-slate-50 border-slate-200 opacity-60') }}">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Step 4</span>
                    @if($application->isAccepted())
                        <span class="text-xs text-emerald-700 font-black">🎉 Accepted</span>
                    @elseif($application->status === 'rejected')
                        <span class="text-xs text-rose-700 font-bold">Unsuccessful</span>
                    @else
                        <span class="text-xs text-slate-400">Pending</span>
                    @endif
                </div>
                <div class="font-bold text-slate-900 text-sm">Final Decision &amp; LoA</div>
                <p class="text-[11px] text-slate-500 mt-0.5">Official decree &amp; verifiable LoA PDF.</p>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- SECTION 3: 10 DOCUMENTS VERIFICATION TRACKER (FULL ENGLISH)  -->
        <!-- ============================================================ -->
        <div id="documents-tracker" class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            <!-- Header & Progress Bar -->
            <div class="p-6 sm:p-7 border-b border-slate-100 bg-slate-50/50">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#065f46]"></span>
                            <h2 class="text-base sm:text-lg font-bold text-slate-900">
                                Required Documents Verification Tracker
                            </h2>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Status of mandatory admission credentials evaluated by the International Office. All documents must be in PDF format (max 2MB), with formal photograph also accepting JPG/PNG.
                        </p>
                    </div>
                    <div class="text-left sm:text-right shrink-0">
                        <span class="text-xs font-semibold text-slate-500 block">Verification Progress:</span>
                        <span class="text-sm font-black text-[#065f46]">
                            {{ $totalVerified }} of {{ $totalRequired }} Documents Verified ({{ $verifiedPercentage }}%)
                        </span>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="w-full bg-slate-200/80 rounded-full h-3 overflow-hidden shadow-inner">
                    <div
                        class="h-full bg-gradient-to-r from-[#065f46] via-emerald-500 to-teal-400 rounded-full transition-all duration-500"
                        style="width: {{ $verifiedPercentage }}%"
                    ></div>
                </div>

                @if($totalRejected > 0)
                    <div class="mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>
                                <strong>Action Required:</strong> You have <strong>{{ $totalRejected }} document(s) requiring revision</strong>. Please check the reviewer remarks below and click <em>Re-Upload</em>.
                            </span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Documents Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-100/70 text-slate-600 font-bold uppercase tracking-wider text-[10px] border-b border-slate-200">
                        <tr>
                            <th class="py-3.5 px-4 w-12 text-center">No</th>
                            <th class="py-3.5 px-4">Required Document</th>
                            <th class="py-3.5 px-4">Uploaded File</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-4">Admin Remarks / Revision Notes</th>
                            <th class="py-3.5 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($requirementItems as $index => $req)
                            @php
                                $doc = $uploadedDocs->get($req->code);
                                $isVerified = $doc && ($doc->status === 'verified' || $doc->verification_status === 'approved' || $doc->is_verified);
                                $isRejected = $doc && ($doc->status === 'rejected' || $doc->verification_status === 'rejected');
                                $isPending = $doc && ! $isVerified && ! $isRejected;
                                $isPhoto = in_array(strtolower($req->code), ['photo', 'pas_foto', 'formal_photo']);
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition {{ $isRejected ? 'bg-rose-50/30' : '' }}">
                                <!-- No -->
                                <td class="py-4 px-4 text-center font-bold text-slate-400">
                                    {{ $index + 1 }}
                                </td>

                                <!-- Required Document -->
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-900 text-xs sm:text-sm">
                                        {{ $req->title }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5 flex items-center gap-1.5">
                                        <span>Code: <span class="font-mono text-slate-600 font-semibold">{{ $req->code }}</span></span>
                                        <span>&bull;</span>
                                        <span class="text-slate-500 font-medium">Format: {{ $isPhoto ? 'PDF, JPG, PNG' : 'PDF Only' }}</span>
                                    </div>
                                </td>

                                <!-- Uploaded File Link -->
                                <td class="py-4 px-4">
                                    @if($doc && $doc->file_path)
                                        <a
                                            href="{{ route('documents.view', $doc->id) }}"
                                            target="_blank"
                                            class="inline-flex items-center gap-1.5 font-medium text-emerald-700 hover:text-emerald-900 hover:underline max-w-[200px] truncate"
                                            title="Click to preview file: {{ $doc->original_name }}"
                                        >
                                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                            </svg>
                                            <span class="truncate">{{ $doc->original_name ?? 'View Document' }}</span>
                                        </a>
                                        <div class="text-[10px] text-slate-400 mt-0.5 flex items-center gap-1.5">
                                            <span>Size: {{ $doc->file_size ? $doc->file_size . ' KB' : '-' }}</span>
                                            <span>&bull;</span>
                                            <span class="text-emerald-600 font-semibold">Securely Stored</span>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-slate-400 italic text-xs">
                                            <svg class="w-3.5 h-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            Not yet uploaded
                                        </span>
                                    @endif
                                </td>

                                <!-- Status Badge -->
                                <td class="py-4 px-4 text-center">
                                    @if(! $doc)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                            Missing File
                                        </span>
                                    @elseif($isVerified)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-300 shadow-2xs">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Verified / Approved
                                        </span>
                                    @elseif($isRejected)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-300 shadow-2xs">
                                            <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Revision Required
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-300 shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Pending Review
                                        </span>
                                    @endif
                                </td>

                                <!-- Admin Remarks / Revision Notes -->
                                <td class="py-4 px-4 text-xs text-slate-600 max-w-xs">
                                    @if($doc && ($doc->admin_feedback || $doc->admin_note))
                                        <div class="p-2.5 rounded-xl {{ $isRejected ? 'bg-rose-50 border border-rose-200 text-rose-900' : 'bg-slate-50 border border-slate-200 text-slate-700' }} text-[11px] leading-relaxed shadow-2xs">
                                            <div class="font-bold text-[10px] uppercase tracking-wider {{ $isRejected ? 'text-rose-700' : 'text-slate-500' }} mb-0.5">
                                                Reviewer Feedback:
                                            </div>
                                            {{ $doc->admin_feedback ?: $doc->admin_note }}
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic text-[11px]">-</span>
                                    @endif
                                </td>

                                <!-- Action Column -->
                                <td class="py-4 px-4 text-right">
                                    @if($application->isAccepted())
                                        <span class="text-slate-400 text-xs italic font-medium" title="Application is finalized. Document changes are locked.">
                                            Locked
                                        </span>
                                    @elseif($isRejected)
                                        <button
                                            type="button"
                                            @click="openReupload({{ $doc->id }}, '{{ addslashes($req->title) }}', '{{ $req->code }}', '{{ addslashes($doc->admin_feedback ?? $doc->admin_note ?? '') }}')"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition shadow-xs cursor-pointer"
                                            title="Re-upload revised document"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                            <span>Re-Upload</span>
                                        </button>
                                    @elseif(! $doc && $application->status === 'draft')
                                        <a
                                            href="{{ route('mahasiswa.documents') }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white font-semibold text-xs border border-emerald-200 transition"
                                        >
                                            Upload
                                        </a>
                                    @else
                                        <span class="text-slate-300 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- SECTION 4: HELPDESK & SUPPORT CARDS (FULL ENGLISH)           -->
        <!-- ============================================================ -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- 1. WhatsApp Helpdesk -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-200">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.669-.699c.969.54 1.772.82 2.791.82 3.181 0 5.767-2.586 5.768-5.766 0-3.18-2.587-5.606-5.768-5.606zm3.385 8.163c-.145.411-.744.757-1.029.774-.282.018-.621.139-2.025-.45-1.405-.589-2.316-2.022-2.387-2.116-.071-.095-.572-.76-.572-1.45 0-.69.362-1.029.49-1.171.129-.142.282-.178.376-.178.094 0 .188.001.27.006.088.005.206-.033.322.247.118.283.407.994.442 1.066.035.071.059.155.012.249-.047.094-.071.153-.141.236-.071.082-.149.184-.213.247-.071.071-.145.148-.063.29.083.141.368.608.791.984.544.484 1.004.634 1.146.705.141.071.224.059.307-.035.082-.095.353-.412.447-.553.094-.142.188-.118.318-.071.129.047.824.388.965.459.141.071.235.106.27.165.035.059.035.341-.11.752z" />
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-slate-900">WhatsApp Helpdesk</h3>
                    <p class="text-xs text-slate-500">Fast consultation for document &amp; account issues.</p>
                    <a
                        href="https://wa.me/6281234567890?text=Hello%20UINSSC%20International%20Admissions%20Team,%20I%20have%20an%20inquiry%20regarding%20Application%20Number%20{{ $application->application_number }}"
                        target="_blank"
                        class="inline-block pt-1 text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline"
                    >
                        +62 812-3456-7890 &rarr;
                    </a>
                </div>
            </div>

            <!-- 2. Official Admission Email -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-slate-900">Official Admission Email</h3>
                    <p class="text-xs text-slate-500">Formal inquiries &amp; institutional verifications.</p>
                    <a
                        href="mailto:international@uinssc.ac.id?subject=Inquiry%20Regarding%20Application%20{{ $application->application_number }}"
                        class="inline-block pt-1 text-xs font-bold text-blue-700 hover:text-blue-800 hover:underline"
                    >
                        international@uinssc.ac.id &rarr;
                    </a>
                </div>
            </div>

            <!-- 3. Office Working Hours -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-200">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-slate-900">Office Working Hours</h3>
                    <p class="text-xs text-slate-500">Monday &ndash; Friday, 08:00 &ndash; 16:00 (GMT+7)</p>
                    <span class="inline-block pt-1 text-[11px] font-semibold text-slate-500">
                        Rectorate Building 2nd Floor, IOP UINSSC
                    </span>
                </div>
            </div>
        </div>

    </div>

    <!-- ============================================================ -->
    <!-- MODAL RE-UPLOAD BERKAS DITOLAK (Alpine.js)                    -->
    <!-- ============================================================ -->
    <div
        x-show="reuploadModalOpen"
        x-cloak
        class="fixed inset-0 z-[999] overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <!-- Backdrop -->
        <div
            x-show="reuploadModalOpen"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="reuploadModalOpen = false"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
        ></div>

        <!-- Dialog Box Container -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div
                x-show="reuploadModalOpen"
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-200 space-y-5 text-left"
            >
                <!-- Modal Header -->
                <div class="flex items-start justify-between border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600">
                            Document Revision Upload
                        </span>
                        <h3 class="text-lg font-bold text-slate-900 mt-0.5" x-text="selectedDoc.title"></h3>
                    </div>
                    <button
                        type="button"
                        @click="reuploadModalOpen = false"
                        class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition"
                    >
                        ✕
                    </button>
                </div>

                <!-- Reviewer Feedback Remarks -->
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-1">
                    <strong class="font-bold flex items-center gap-1.5 text-rose-800">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Reviewer Feedback / Reason for Rejection:
                    </strong>
                    <p class="text-rose-700 leading-relaxed" x-text="selectedDoc.admin_feedback"></p>
                </div>

                <!-- Re-Upload Form -->
                <form :action="selectedDoc.action" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">
                            Select Replacement File <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="file"
                            name="file"
                            required
                            :accept="selectedDoc.isPhoto ? '.pdf,.jpg,.jpeg,.png' : 'application/pdf'"
                            class="block w-full text-xs text-slate-600 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-300 rounded-xl cursor-pointer bg-slate-50 transition"
                        >
                        <p class="text-[11px] text-slate-500 mt-1.5">
                            <span x-show="!selectedDoc.isPhoto">Accepted format: <strong>PDF Only (.pdf)</strong> &bull; Max file size: <strong>2 MB</strong>.</span>
                            <span x-show="selectedDoc.isPhoto">Accepted formats: <strong>PDF, JPG, JPEG, PNG</strong> &bull; Max file size: <strong>2 MB</strong>.</span>
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                        <button
                            type="button"
                            @click="reuploadModalOpen = false"
                            class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition"
                        >
                            <span x-show="!selectedDoc.isPhoto">Upload Revised PDF</span>
                            <span x-show="selectedDoc.isPhoto">Upload Revised Document</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
