@extends('layouts.app')

@section('title', 'Frequently Asked Questions (FAQ) - International Office UINSSC')

@section('content')
<div
    x-data="{
        activeAccordion: 0,
        toggle(idx) {
            this.activeAccordion = this.activeAccordion === idx ? null : idx;
        }
    }"
    class="min-h-screen bg-slate-50 text-slate-800"
>
    <!-- =========================================================
         1. HERO BANNER SECTION
         ========================================================= -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#102852] via-[#1e3a5f] to-[#044e3a] text-white pt-12 pb-20 lg:pt-16 lg:pb-28">
        <!-- Ambient background motifs & glowing radial orbs -->
        <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(rgba(255,255,255,0.2) 1px, transparent 1px); background-size: 28px 28px;"></div>
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 -right-24 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-300 mb-6">
                <a href="{{ route('home') }}" class="hover:text-white transition flex items-center gap-1">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Home</span>
                </a>
                <span class="text-slate-400">/</span>
                <span class="text-slate-300">Other</span>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-300 font-semibold">FAQ</span>
            </nav>

            <div class="max-w-4xl space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-semibold tracking-wide uppercase">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Help Center & Inquiries</span>
                </div>

                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                    Frequently Asked Questions
                </h1>

                <p class="text-base sm:text-lg md:text-xl text-slate-200 font-normal leading-relaxed max-w-3xl">
                    Find quick answers to common questions regarding admissions, scholarships, study permits, and online cyber learning.
                </p>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl">
                    Everything you need to know about pursuing higher education at UIN Siber Syekh Nurjati Cirebon as an international scholar or partner institution.
                </p>
            </div>
        </div>
    </section>

    <!-- =========================================================
         2. INTERACTIVE ACCORDION SECTION
         ========================================================= -->
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 lg:-mt-14 relative z-20 pb-16">
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl p-6 sm:p-10 space-y-4">
            <div class="mb-6 pb-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Key Inquiries & Answers</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Click any topic below to expand the detailed explanation.</p>
                </div>
                <button
                    type="button"
                    @click="activeAccordion = activeAccordion !== null ? null : 0"
                    class="text-xs font-semibold text-emerald-700 hover:text-emerald-900 cursor-pointer"
                >
                    <span x-text="activeAccordion !== null ? 'Collapse All' : 'Expand Top'"></span>
                </button>
            </div>

            <!-- Accordion Items -->
            @foreach($faqs as $index => $faq)
                <div class="rounded-2xl border border-slate-200 overflow-hidden transition-all duration-200">
                    <button
                        type="button"
                        @click="toggle({{ $index }})"
                        class="w-full text-left px-5 sm:px-6 py-4 sm:py-5 flex items-center justify-between gap-4 bg-white hover:bg-slate-50/80 transition"
                        :class="activeAccordion === {{ $index }} ? 'bg-emerald-50/40 text-emerald-950 font-bold' : 'text-slate-800 font-semibold'"
                    >
                        <div class="flex items-start sm:items-center gap-3">
                            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5 sm:mt-0">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <span class="block text-[11px] font-extrabold uppercase tracking-wider text-emerald-700 mb-0.5">
                                    {{ $faq['category'] }}
                                </span>
                                <span class="text-sm sm:text-base leading-snug">
                                    {{ $faq['question'] }}
                                </span>
                            </div>
                        </div>

                        <!-- Caret Icon -->
                        <div
                            class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center shrink-0 transition-transform duration-200 text-slate-600"
                            :class="activeAccordion === {{ $index }} ? 'rotate-180 bg-emerald-600 text-white' : ''"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </button>

                    <!-- Accordion Body -->
                    <div
                        x-show="activeAccordion === {{ $index }}"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2"
                        class="px-5 sm:px-6 pb-5 pt-2 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/30"
                    >
                        {{ $faq['answer'] }}
                    </div>
                </div>
            @endforeach

            <!-- Support Box -->
            <div class="mt-8 p-6 rounded-2xl bg-gradient-to-r from-[#102852] to-[#044e3a] text-white flex flex-col sm:flex-row items-center justify-between gap-5">
                <div class="space-y-1 text-center sm:text-left">
                    <h3 class="font-bold text-base sm:text-lg">Didn't find your answer?</h3>
                    <p class="text-xs text-slate-200 max-w-md">Our International Admission counselors are available to answer your specific questions.</p>
                </div>
                <a
                    href="{{ route('contact.index') }}"
                    class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-xs shadow-md transition whitespace-nowrap active:scale-95"
                >
                    Contact Admission Desk →
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
