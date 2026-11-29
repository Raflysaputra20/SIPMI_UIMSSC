@extends('layouts.student')

@section('title', 'Scholarship Selection Tracker - Student Portal')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 font-sans">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-2">
            <a href="{{ route('student.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('student.scholarships.index') }}" class="hover:text-emerald-700 transition">Scholarships</a>
            <span class="text-slate-300">/</span>
            <span class="text-emerald-700 font-bold">Tracker #{{ $scholarshipApp->id }}</span>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Scholarship Selection Progress
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Application reference for <strong class="text-slate-800">{{ $scholarshipApp->scholarship->name }}</strong>
                </p>
            </div>

            <a
                href="{{ route('student.scholarships.index') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 shadow-2xs transition self-start sm:self-auto"
            >
                <span>&larr; Back to Scholarships</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    <!-- Stage Progress Tracker Card -->
    @php
        $status = $scholarshipApp->status;
        $stages = [
            'submitted' => ['step' => 1, 'name' => 'Submitted', 'desc' => 'Dossier received by committee'],
            'under_review' => ['step' => 2, 'name' => 'Desk Review', 'desc' => 'Document screening & grading'],
            'interview' => ['step' => 3, 'name' => 'Interview', 'desc' => 'Interview by committee panel'],
            'awarded' => ['step' => 4, 'name' => 'Awarded', 'desc' => 'Officially granted scholarship'],
        ];

        $currentStep = match ($status) {
            'draft' => 0,
            'submitted' => 1,
            'under_review' => 2,
            'interview' => 3,
            'awarded' => 4,
            'rejected' => 4,
            default => 1,
        };
    @endphp

    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-6 sm:p-8 mb-8">
        <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100 flex-wrap gap-3">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Current Status</span>
                <div class="flex items-center gap-2 mt-1">
                    @php $badge = $scholarshipApp->status_badge; @endphp
                    <span class="px-3 py-1 rounded-full text-xs sm:text-sm font-bold border {{ $badge['bg'] }}">
                        {{ $badge['label'] }}
                    </span>
                    <span class="text-xs text-slate-400">&bull; Submitted on {{ $scholarshipApp->created_at->translatedFormat('d M Y') }}</span>
                </div>
            </div>

            @if ($scholarshipApp->status === 'awarded')
                <div class="px-4 py-2 rounded-2xl bg-emerald-100 text-emerald-950 border border-emerald-300 text-center">
                    <span class="text-[10px] font-black uppercase tracking-wider block text-emerald-800">Final Decision</span>
                    <span class="text-sm font-black">SCHOLARSHIP GRANTED</span>
                </div>
            @elseif ($scholarshipApp->status === 'rejected')
                <div class="px-4 py-2 rounded-2xl bg-rose-100 text-rose-950 border border-rose-300 text-center">
                    <span class="text-[10px] font-black uppercase tracking-wider block text-rose-800">Final Decision</span>
                    <span class="text-sm font-black">UNSUCCESSFUL</span>
                </div>
            @endif
        </div>

        <!-- Timeline 4 Steps -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <!-- Step 1 -->
            <div class="p-4 rounded-2xl border {{ $currentStep >= 1 ? 'border-emerald-300 bg-emerald-50/60' : 'border-slate-200 bg-slate-50' }}">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="w-6 h-6 rounded-full {{ $currentStep >= 1 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }} text-xs font-black flex items-center justify-center">
                        {{ $currentStep > 1 ? '✓' : '1' }}
                    </span>
                    <span class="text-xs font-bold text-slate-900">Submitted</span>
                </div>
                <p class="text-[11px] text-slate-500">Dossier uploaded and recorded into selection batch.</p>
            </div>

            <!-- Step 2 -->
            <div class="p-4 rounded-2xl border {{ $currentStep >= 2 ? 'border-emerald-300 bg-emerald-50/60' : 'border-slate-200 bg-slate-50' }}">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="w-6 h-6 rounded-full {{ $currentStep >= 2 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }} text-xs font-black flex items-center justify-center">
                        {{ $currentStep > 2 ? '✓' : '2' }}
                    </span>
                    <span class="text-xs font-bold text-slate-900">Desk Review</span>
                </div>
                <p class="text-[11px] text-slate-500">Academic & recommendation verification by desk.</p>
            </div>

            <!-- Step 3 -->
            <div class="p-4 rounded-2xl border {{ $currentStep >= 3 ? 'border-emerald-300 bg-emerald-50/60' : 'border-slate-200 bg-slate-50' }}">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="w-6 h-6 rounded-full {{ $currentStep >= 3 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }} text-xs font-black flex items-center justify-center">
                        {{ $currentStep > 3 ? '✓' : '3' }}
                    </span>
                    <span class="text-xs font-bold text-slate-900">Interview</span>
                </div>
                <p class="text-[11px] text-slate-500">Live online interview with selection committee.</p>
            </div>

            <!-- Step 4 -->
            <div class="p-4 rounded-2xl border {{ $status === 'awarded' ? 'border-emerald-500 bg-emerald-100 text-emerald-950 font-bold' : ($status === 'rejected' ? 'border-rose-400 bg-rose-50 text-rose-950' : 'border-slate-200 bg-slate-50') }}">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="w-6 h-6 rounded-full {{ $status === 'awarded' ? 'bg-emerald-700 text-white' : ($status === 'rejected' ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-600') }} text-xs font-black flex items-center justify-center">
                        4
                    </span>
                    <span class="text-xs font-bold text-slate-900">Final Decision</span>
                </div>
                <p class="text-[11px] {{ $status === 'awarded' ? 'text-emerald-900 font-semibold' : 'text-slate-500' }}">
                    {{ $status === 'awarded' ? 'Awarded!' : ($status === 'rejected' ? 'Unsuccessful this intake.' : 'Formal decree by rector.') }}
                </p>
            </div>
        </div>

        <!-- Admin / Committee Feedback -->
        @if ($scholarshipApp->admin_feedback)
            <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed">
                <strong class="text-slate-900 block mb-1">Official Committee Note:</strong>
                {{ $scholarshipApp->admin_feedback }}
            </div>
        @endif
    </div>

    <!-- Submitted Documents List -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-6 sm:p-8">
        <h2 class="text-base font-black text-slate-900 tracking-tight mb-4">
            Submitted Supporting Documents ({{ $scholarshipApp->documents->count() }})
        </h2>

        <div class="divide-y divide-slate-100">
            @forelse ($scholarshipApp->documents as $doc)
                <div class="py-3.5 flex items-center justify-between gap-3 flex-wrap">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center justify-center shrink-0">
                            PDF
                        </div>
                        <div>
                            <span class="text-xs sm:text-sm font-bold text-slate-900 block">{{ $doc->document_name }}</span>
                            <span class="text-[10px] text-slate-400">Uploaded on {{ $doc->created_at->translatedFormat('d M Y') }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $doc->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($doc->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-700') }}">
                            {{ ucfirst($doc->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic py-4">No documents recorded for this application.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

