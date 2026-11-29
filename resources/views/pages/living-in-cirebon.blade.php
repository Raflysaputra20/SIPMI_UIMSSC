@extends('layouts.app')

@section('title', 'Living in Cirebon - Practical Guide for International Students')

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
                <span class="text-slate-300">Other</span>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-300 font-semibold">Living in Cirebon</span>
            </nav>

            <div class="max-w-4xl space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-semibold tracking-wide uppercase">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Student Life & City Handbook</span>
                </div>

                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black tracking-tight text-white leading-tight">
                    Living in Cirebon
                </h1>

                <p class="text-base sm:text-lg md:text-xl text-slate-200 font-normal leading-relaxed max-w-3xl">
                    A Practical Guide for International Students in the Historical Cyber City of Cirebon.
                </p>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl">
                    Cirebon seamlessly fuses ancient Islamic royal heritage with rapid digital connectivity. Get to know everyday life, accommodation, cost estimates, rich halal culinary gems, and healthcare safety during your academic journey at UINSSC.
                </p>
            </div>
        </div>
    </section>

    <!-- =========================================================
         2. 4 CARDS PANDUAN PRAKTIS
         ========================================================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 lg:-mt-14 relative z-20 pb-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
            <!-- CARD 1: Accommodation & Dormitory -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xl hover:shadow-2xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#1e3a5f] to-blue-600 text-white flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200">
                            Campus Living
                        </span>
                    </div>

                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 group-hover:text-blue-700 transition">
                        1. Accommodation & Dormitory
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                        UIN Siber Syekh Nurjati Cirebon provides modern on-campus student residences (Ma'had Jami'ah & International Dormitory) designed for academic excellence and intercultural collaboration.
                    </p>

                    <!-- Dormitory Checklist -->
                    <div class="mt-5 space-y-2.5">
                        @foreach($dormitoryFacilities as $facility)
                            <div class="flex items-start gap-2.5 text-xs text-slate-700">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>{{ $facility }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Off-campus private boarding (Kos) is also widely available within walking distance.</span>
                </div>
            </div>

            <!-- CARD 2: Cost of Living -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xl hover:shadow-2xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#065f46] to-emerald-500 text-white flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Affordable & Smart
                        </span>
                    </div>

                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 group-hover:text-emerald-700 transition">
                        2. Cost of Living
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                        Cirebon is recognized as one of the most budget-friendly university cities in Java, offering living costs roughly 40-50% lower than capital metropolitan areas like Jakarta.
                    </p>

                    <!-- Cost Breakdown Table -->
                    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-100 text-slate-700 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200">
                                <tr>
                                    <th class="py-2.5 px-3">Expense Category</th>
                                    <th class="py-2.5 px-3">IDR (Est.)</th>
                                    <th class="py-2.5 px-3">USD (Approx.)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($livingCostEstimates as $cost)
                                    <tr class="{{ $loop->last ? 'bg-emerald-50/70 font-bold text-emerald-900' : 'text-slate-600' }}">
                                        <td class="py-2 px-3">{{ $cost['item'] }}</td>
                                        <td class="py-2 px-3 whitespace-nowrap">{{ $cost['range_idr'] }}</td>
                                        <td class="py-2 px-3 whitespace-nowrap">{{ $cost['range_usd'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 text-xs text-slate-500">
                    <span>*Estimates depend on personal lifestyle preferences. 1 USD ≈ Rp 16.000 IDR.</span>
                </div>
            </div>

            <!-- CARD 3: Culture & Halal Culinary -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xl hover:shadow-2xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-amber-600 to-orange-500 text-white flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18z" />
                            </svg>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                            Heritage & Flavors
                        </span>
                    </div>

                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 group-hover:text-amber-700 transition">
                        3. Culture & Halal Culinary
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                        Known historically as the City of Guardians (Kota Wali), Cirebon is steeped in peaceful Islamic traditions, sultanate royal palaces (Kasepuhan, Kanoman, Kacirebonan), and world-famous batik arts.
                    </p>

                    <!-- Culinary highlights -->
                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <div class="p-3 rounded-xl bg-amber-50/60 border border-amber-100">
                            <h4 class="font-bold text-xs text-amber-900">Nasi Jamblang</h4>
                            <p class="text-[11px] text-slate-600 mt-1">Fragrant steamed rice served on teak leaves with savory side dishes.</p>
                        </div>
                        <div class="p-3 rounded-xl bg-amber-50/60 border border-amber-100">
                            <h4 class="font-bold text-xs text-amber-900">Empal Gentong</h4>
                            <p class="text-[11px] text-slate-600 mt-1">Tender beef in aromatic turmeric-coconut curry slow-cooked in clay pots.</p>
                        </div>
                        <div class="p-3 rounded-xl bg-amber-50/60 border border-amber-100">
                            <h4 class="font-bold text-xs text-amber-900">Nasi Lengko</h4>
                            <p class="text-[11px] text-slate-600 mt-1">Healthy vegetarian rice with fried tofu, tempeh, cucumbers & peanut sauce.</p>
                        </div>
                        <div class="p-3 rounded-xl bg-amber-50/60 border border-amber-100">
                            <h4 class="font-bold text-xs text-amber-900">Halal Everywhere</h4>
                            <p class="text-[11px] text-slate-600 mt-1">100% halal culinary landscape with mosques in every neighborhood.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 text-xs text-slate-500">
                    <span>International scholars regularly participate in campus-sponsored cultural immersion tours.</span>
                </div>
            </div>

            <!-- CARD 4: Climate & Healthcare -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xl hover:shadow-2xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-teal-600 to-cyan-500 text-white flex items-center justify-center shadow-md group-hover:scale-105 transition-transform">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-teal-50 text-teal-700 border border-teal-200">
                            Health & Wellness
                        </span>
                    </div>

                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 group-hover:text-teal-700 transition">
                        4. Climate & Healthcare
                    </h2>

                    <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                        Cirebon enjoys a warm tropical climate with average temperatures between 26°C and 32°C. Lightweight cotton clothes and sun protection are recommended year-round.
                    </p>

                    <!-- Healthcare Facilities -->
                    <div class="mt-5 space-y-3">
                        <div class="p-3.5 rounded-xl bg-teal-50/60 border border-teal-100">
                            <div class="flex items-center gap-2 text-teal-900 font-bold text-xs">
                                <svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                                </svg>
                                <span>UINSSC Campus Health Clinic (Puskesmas Kampus)</span>
                            </div>
                            <p class="text-[11px] text-slate-600 mt-1">Free first-aid, outpatient medical consultations, and routine health checkups for enrolled international students.</p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="flex items-center gap-2 text-slate-800 font-bold text-xs">
                                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span>Accredited Partner General Hospitals (5-15 mins)</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">RS Permata Cirebon, RS Siloam Putera Bahagia, and RSUD Gunung Jati with English-speaking specialists and 24-hour ER.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 text-xs text-slate-500">
                    <span>All international students are covered by the university's emergency health insurance scheme.</span>
                </div>
            </div>
        </div>

        <!-- Practical Transportation Banner -->
        <div class="mt-8 bg-gradient-to-r from-[#1e3a5f] to-[#065f46] rounded-3xl p-6 sm:p-8 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl">
            <div class="space-y-1.5 text-center md:text-left">
                <h3 class="text-lg sm:text-xl font-bold">Getting Around & City Connections</h3>
                <p class="text-xs sm:text-sm text-slate-200 max-w-2xl">
                    Cirebon connects easily to Jakarta via high-speed executive trains (2 hours 15 minutes) and Kertajati International Airport (KJT) within 45 minutes by shuttle bus. Ride-hailing apps (Grab & Gojek) are available 24/7.
                </p>
            </div>
            <a
                href="{{ route('contact.index') }}"
                class="shrink-0 px-5 py-3 rounded-xl bg-white text-emerald-900 font-bold text-xs hover:bg-emerald-50 transition shadow-md"
            >
                Need Arrival Assistance? Contact Us →
            </a>
        </div>
    </section>
</div>
@endsection
