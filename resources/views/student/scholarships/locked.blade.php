@extends('layouts.student')

@section('title', 'Scholarship Portal Locked - UINSSC')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 font-sans">
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/50 p-8 sm:p-12 text-center">
        <!-- Badge / Lock Icon -->
        <div class="w-20 h-20 rounded-3xl bg-amber-100 text-amber-800 flex items-center justify-center mx-auto mb-6 shadow-md shadow-amber-200/50">
            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>

        <!-- Official Notice Heading -->
        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-amber-100 text-amber-900 mb-3 border border-amber-300">
            Locked &bull; Accepted International Students Only
        </span>

        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight max-w-xl mx-auto leading-tight">
            Scholarship Application Access Restricted
        </h1>
        <p class="text-xs font-bold text-amber-700 mt-1 uppercase tracking-wider">
            Scholarship Portal is Locked
        </p>

        <!-- Mandatory Exact Message -->
        <div class="mt-4 p-4 rounded-2xl bg-amber-50 border border-amber-200/90 text-sm font-bold text-amber-950 max-w-2xl mx-auto leading-relaxed space-y-1">
            <p>Scholarship applications are exclusively available for accepted international students who hold an official Letter of Acceptance (LoA).</p>
            <p class="text-xs text-amber-800 font-semibold">Scholarship applications are exclusively available for accepted international students. Please complete your academic admission first.</p>
        </div>

        <p class="text-xs sm:text-sm text-slate-600 mt-4 max-w-2xl mx-auto leading-relaxed">
            At Universitas Islam Negeri Siber Syekh Nurjati Cirebon (UINSSC), scholarship funding pathways (Full Coverage and Partial Grants) are awarded exclusively to international students who have successfully passed academic admission screening and received an official <strong>Letter of Acceptance (LoA)</strong>.
        </p>

        <!-- Admission Roadmap Steps -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 my-8 max-w-3xl mx-auto text-left">
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
                <span class="text-[10px] font-bold text-slate-400 block uppercase">Step 1</span>
                <span class="text-xs font-black text-slate-900 block mt-0.5">Submit 10 Core Docs</span>
                <span class="text-[11px] text-slate-500 block mt-1">Academic diploma, passport, health cert, etc.</span>
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
                <span class="text-[10px] font-bold text-slate-400 block uppercase">Step 2</span>
                <span class="text-xs font-black text-slate-900 block mt-0.5">Admission Screening</span>
                <span class="text-[11px] text-slate-500 block mt-1">Document verification by IOP admission desk.</span>
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50">
                <span class="text-[10px] font-bold text-slate-400 block uppercase">Step 3</span>
                <span class="text-xs font-black text-slate-900 block mt-0.5">Interview & LoA</span>
                <span class="text-[11px] text-slate-500 block mt-1">Official acceptance granted with verifiable LoA.</span>
            </div>

            <div class="p-4 rounded-xl border border-emerald-300 bg-emerald-50/70">
                <span class="text-[10px] font-bold text-emerald-800 block uppercase">Step 4 (Unlock)</span>
                <span class="text-xs font-black text-emerald-950 block mt-0.5">Apply Scholarship</span>
                <span class="text-[11px] text-emerald-700 block mt-1">Unlocked when officially accepted.</span>
            </div>
        </div>

        <!-- Primary Action -->
        <div class="pt-2">
            <a
                href="{{ route('student.dashboard') }}"
                class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl font-bold text-xs sm:text-sm text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 transition shadow-lg shadow-emerald-950/20"
            >
                <span>Back to Dashboard &rarr;</span>
            </a>
        </div>
    </div>
</div>
@endsection
