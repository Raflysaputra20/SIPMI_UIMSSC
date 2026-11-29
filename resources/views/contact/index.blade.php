@extends('layouts.app')

@section('title', 'Contact Us - International Office & Admission UINSSC')

@section('content')
<div class="min-h-screen bg-slate-50 text-slate-800">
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
                <span class="text-emerald-300 font-semibold">Contact Us</span>
            </nav>

            <div class="max-w-4xl space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-semibold tracking-wide uppercase">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Direct Inquiries & Diplomatic Relations</span>
                </div>

                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                    Contact Us
                </h1>

                <p class="text-base sm:text-lg md:text-xl text-slate-200 font-normal leading-relaxed max-w-3xl">
                    Feel free to reach out. Our International Office Team is here to help you!
                </p>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl">
                    Whether you are an international prospective student, visiting professor, research fellow, or university representative seeking bilateral collaboration, we welcome your inquiry.
                </p>
            </div>
        </div>
    </section>

    <!-- =========================================================
         2. MAIN TWO-COLUMN CONTENT SECTION
         ========================================================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 lg:-mt-14 relative z-20 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- LEFT COLUMN: CONTACT INFORMATION & INTERACTIVE MAP (5 Columns) -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Contact Card -->
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl p-6 sm:p-8 space-y-6">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 tracking-tight">International Office</h2>
                        <p class="text-xs text-slate-500 mt-1">Universitas Islam Negeri Siber Syekh Nurjati Cirebon (UINSSC)</p>
                    </div>

                    <!-- Details List -->
                    <div class="space-y-4 text-xs sm:text-sm text-slate-700">
                        <!-- Address -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-100">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Campus Address</span>
                                <span class="font-medium text-slate-800 leading-snug">{{ $contactInfo['address'] }}</span>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0 border border-blue-100">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Electronic Mail</span>
                                <a href="mailto:{{ $contactInfo['email'] }}" class="font-medium text-emerald-700 hover:underline block">{{ $contactInfo['email'] }}</a>
                                <a href="mailto:{{ $contactInfo['secondary_email'] }}" class="text-xs text-slate-500 hover:underline block">{{ $contactInfo['secondary_email'] }}</a>
                            </div>
                        </div>

                        <!-- Office Hours -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 border border-amber-100">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Service Hours</span>
                                <span class="font-medium text-slate-800">{{ $contactInfo['office_hours'] }}</span>
                                <span class="block text-[11px] text-slate-400">GMT+7 (Western Indonesian Time)</span>
                            </div>
                        </div>

                        <!-- Phone / WhatsApp -->
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center shrink-0 border border-purple-100">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Hotline & WhatsApp</span>
                                <span class="font-medium text-slate-800">{{ $contactInfo['phone'] }}</span>
                                <span class="block text-xs text-slate-500">WA: {{ $contactInfo['whatsapp'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Google Maps Embed Container -->
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl overflow-hidden p-3 sm:p-4">
                    <div class="flex items-center justify-between mb-3 px-2">
                        <span class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            Campus Geolocation
                        </span>
                        <a
                            href="https://maps.google.com/?q=UIN+Siber+Syekh+Nurjati+Cirebon"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-xs text-emerald-700 hover:underline font-semibold"
                        >
                            Open in Google Maps ↗
                        </a>
                    </div>
                    <div class="w-full h-64 sm:h-72 rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
                        <iframe
                            src="{{ $contactInfo['map_embed_url'] }}"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="UIN Siber Syekh Nurjati Cirebon Location Map"
                            class="w-full h-full"
                        ></iframe>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: CONTACT FORM (7 Columns) -->
            <div id="contact-form" class="lg:col-span-7">
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl p-6 sm:p-10">
                    <div class="mb-6 pb-4 border-b border-slate-100">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Send Us a Direct Message</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Please fill in the form below. We typically respond within 1-2 business days.</p>
                    </div>

                    <!-- Flash Message Success Alert -->
                    @if(session('success'))
                        <div
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition
                            class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start justify-between gap-3 shadow-xs"
                        >
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-xs sm:text-sm text-emerald-950">Message Delivered Successfully!</h4>
                                    <p class="text-xs text-emerald-800 mt-0.5">{{ session('success') }}</p>
                                </div>
                            </div>
                            <button
                                type="button"
                                @click="show = false"
                                class="text-emerald-700 hover:text-emerald-900 text-xs font-bold"
                            >
                                ✕
                            </button>
                        </div>
                    @endif

                    <!-- Validation Errors Global Banner (If any) -->
                    @if($errors->any())
                        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                            <span class="font-bold block">Please check the required form inputs:</span>
                            <ul class="list-disc pl-4 space-y-0.5 text-rose-700">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form -->
                    <form method="POST" action="{{ route('contact.send') }}" class="space-y-5">
                        @csrf

                        <!-- Row 1: Full Name & Country/Institution -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Full Name <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    placeholder="e.g. Dr. Ahmad Al-Farisi"
                                    class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400 ring-1 ring-rose-400' : 'border-slate-300' }} focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 text-xs sm:text-sm text-slate-800 transition outline-hidden placeholder:text-slate-400"
                                />
                                @error('name')
                                    <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="country_institution" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Country / Institution
                                </label>
                                <input
                                    type="text"
                                    id="country_institution"
                                    name="country_institution"
                                    value="{{ old('country_institution') }}"
                                    placeholder="e.g. Egypt / Al-Azhar University"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 text-xs sm:text-sm text-slate-800 transition outline-hidden placeholder:text-slate-400"
                                />
                                @error('country_institution')
                                    <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 2: Email & Subject -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Email Address <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="your.email@example.com"
                                    class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 ring-1 ring-rose-400' : 'border-slate-300' }} focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 text-xs sm:text-sm text-slate-800 transition outline-hidden placeholder:text-slate-400"
                                />
                                @error('email')
                                    <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="subject" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Inquiry Subject <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="subject"
                                    name="subject"
                                    value="{{ old('subject') }}"
                                    required
                                    placeholder="e.g. Inbound Scholarship Batch 2026 Inquiry"
                                    class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('subject') ? 'border-rose-400 ring-1 ring-rose-400' : 'border-slate-300' }} focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 text-xs sm:text-sm text-slate-800 transition outline-hidden placeholder:text-slate-400"
                                />
                                @error('subject')
                                    <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 3: Message Textarea -->
                        <div>
                            <label for="message" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Message Details <span class="text-rose-500">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="5"
                                required
                                placeholder="Write your questions or collaboration proposal here in detail..."
                                class="w-full px-4 py-3 rounded-xl border {{ $errors->has('message') ? 'border-rose-400 ring-1 ring-rose-400' : 'border-slate-300' }} focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 text-xs sm:text-sm text-slate-800 transition outline-hidden placeholder:text-slate-400 resize-y"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-[11px] text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button
                                type="submit"
                                class="w-full sm:w-auto px-8 py-3 rounded-xl bg-gradient-to-r from-[#065f46] to-emerald-600 hover:from-[#044e3a] hover:to-emerald-700 text-white font-bold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer active:scale-98"
                            >
                                <span>Send Message</span>
                                <span class="text-lg leading-none">&rarr;</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
