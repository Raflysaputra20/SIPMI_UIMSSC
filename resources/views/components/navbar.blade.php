<!-- ========================================================
     RESPONSIVE HEADER & NAVBAR COMPONENT (UINSSC IOP THEME)
     - Top Bar: Kontak (Kiri) | Login, Register & Bahasa (Kanan)
     - Main Navbar: Logo UINSSC IOP (Kiri) | Navigasi Menu Bersih (Kanan, Tanpa Tombol Apply)
     - Mobile: Hamburger Button -> Off-canvas Slide-over Drawer
======================================================== -->
<div
    dir="ltr"
    x-data="{
        mobileOpen: false,
        openLang: false
    }"
    class="relative z-40 w-full text-left"
>
    <!-- =====================================================
         1. TOP BAR (Baris Paling Atas: Kontak di Kiri, Auth & Bahasa di Kanan)
         ===================================================== -->
    <div class="relative z-50 bg-gray-50/90 border-b border-gray-200 text-sm py-2.5 w-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">

            <!-- BAGIAN KIRI: HANYA INFO KONTAK KAMPUS -->
            <div class="flex items-center gap-3 sm:gap-4 text-xs sm:text-sm text-gray-600 overflow-hidden whitespace-nowrap min-w-0">
                <!-- Pin Lokasi Kampus -->
                <div class="flex items-center gap-1.5 text-gray-600 hover:text-gray-900 transition">
                    <svg class="w-4 h-4 text-[#065f46] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="truncate">Jl. Perjuangan By Pass Sunyaragi Cirebon</span>
                </div>

                <!-- Divider Tipis -->
                <span class="hidden sm:inline-block h-3.5 w-px bg-gray-300 shrink-0"></span>

                <!-- Email Kampus -->
                <a href="mailto:international@uinssc.ac.id" class="hidden sm:flex items-center gap-1.5 text-gray-600 hover:text-[#065f46] transition">
                    <svg class="w-4 h-4 text-[#065f46] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>international@uinssc.ac.id</span>
                </a>
            </div>

            <!-- BAGIAN KANAN: TOMBOL AUTH (LOGIN & REGISTER) + LANGUAGE SELECTOR -->
            <div class="flex items-center gap-3 shrink-0">
                @guest
                    <!-- 1. Tombol Login -->
                    <a
                        href="{{ route('login') }}"
                        class="text-slate-700 hover:text-emerald-700 font-semibold px-2.5 py-1 rounded-md transition text-sm flex items-center gap-1.5"
                    >
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>{{ __('Login') }}</span>
                    </a>

                    <!-- 2. Tombol Register (Pill Emerald) -->
                    <a
                        href="{{ route('register') }}"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-3.5 py-1.5 rounded-full shadow-sm text-sm transition inline-flex items-center gap-1.5 active:scale-95"
                    >
                        <span>{{ __('Register') }}</span>
                    </a>
                @else
                    <!-- Tampilan Pengguna Terotentikasi di Top Bar -->
                    <div class="flex items-center gap-2 text-sm">
                        <span class="font-semibold text-slate-800 truncate max-w-[140px]">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider {{ Auth::user()->isAdmin() ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ Auth::user()->role }}
                        </span>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-[#1e3a5f] hover:text-emerald-700 font-semibold text-xs underline ml-1">{{ __('Dashboard') }}</a>
                        @else
                            <a href="{{ route('mahasiswa.dashboard') }}" class="text-[#1e3a5f] hover:text-emerald-700 font-semibold text-xs underline ml-1">{{ __('Portal') }}</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline ml-1">
                            @csrf
                            <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-semibold" title="Logout">
                                ({{ __('Logout') }})
                            </button>
                        </form>
                    </div>
                @endguest

                <!-- 3. Divider Vertikal Tipis -->
                <span class="h-4 w-px bg-gray-300"></span>

                <!-- 4. Language Selector Dropdown (Z-[100] Floating di atas Navbar) -->
                @php
                    $currentLocale = app()->getLocale();
                    $supportedLocales = [
                        'en' => 'English (Default)',
                        'id' => 'Bahasa Indonesia',
                        'ar' => 'العربية (Arabic)',
                    ];
                    $activeLocaleName = $supportedLocales[$currentLocale] ?? 'English (Default)';
                @endphp
                <div class="relative shrink-0" @click.outside="openLang = false">
                    <button
                        type="button"
                        @click="openLang = !openLang"
                        class="flex items-center gap-1.5 px-2.5 py-1 rounded-md hover:bg-gray-200/70 text-gray-700 font-medium transition focus:outline-hidden text-xs sm:text-sm"
                        aria-expanded="false"
                    >
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                        <span class="font-semibold text-xs tracking-wide">
                            {{ $activeLocaleName }}
                        </span>
                        <!-- Chevron Down -->
                        <svg
                            class="w-3.5 h-3.5 text-gray-500 transition-transform duration-200"
                            :class="{ 'rotate-180': openLang }"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Menu Dropdown Bahasa (Z-[100] Floating Aman) -->
                    <div
                        x-show="openLang"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-2xl border border-gray-200 py-1.5 z-[100] text-xs divide-y divide-gray-100 ring-1 ring-black/5"
                    >
                        @foreach ($supportedLocales as $code => $name)
                            @php $isActive = ($currentLocale === $code); @endphp
                            <a
                                href="{{ route('lang.switch', $code) }}"
                                class="flex items-center justify-between px-3.5 py-2 transition {{ $isActive ? 'font-bold text-[#065f46] bg-emerald-50/70' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}"
                            >
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ $isActive ? 'bg-[#065f46]' : 'bg-transparent' }}"></span>
                                    <span>{{ $name }}</span>
                                </div>
                                @if($isActive)
                                    <span class="text-xs font-bold text-[#065f46]">●</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- =====================================================
         2. NAVBAR UTAMA (Baris Bawah: Logo di Kiri & Nav Menu Saja di Kanan)
         ===================================================== -->
    <div dir="ltr" class="sticky top-0 z-40 bg-white shadow-sm py-3 w-full border-b border-gray-100 text-left">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between w-full">

            <!-- BAGIAN KIRI: Logo Resmi UINSSC + Tag IOP -->
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <a href="{{ route('home') }}" class="group flex items-center gap-2.5 sm:gap-3">
                    <!-- Official UINSSC Logo Emblem -->
                    <img src="{{ asset('images/uin-logo-square.png') }}" alt="Logo UINSSC" class="w-10 h-10 sm:w-11 sm:h-11 object-contain group-hover:scale-105 transition duration-200 shrink-0">

                    <!-- Teks Logo Kampus -->
                    <div class="leading-tight">
                        <div class="flex items-center gap-1.5">
                            <span class="text-base sm:text-lg font-black text-[#1E427B] tracking-tight group-hover:text-[#065f46] transition">UINSSC</span>
                            <span class="text-[9px] sm:text-[10px] font-bold px-1.5 py-0.2 rounded bg-emerald-100 text-[#065f46] tracking-wider uppercase">IOP</span>
                        </div>
                        <span class="block text-[11px] font-bold text-slate-800 tracking-tight whitespace-nowrap">Universitas Islam Negeri</span>
                        <span class="hidden sm:block text-[10px] font-medium text-slate-500 whitespace-nowrap">Siber Syekh Nurjati Cirebon</span>
                    </div>
                </a>
            </div>

            <!-- BAGIAN KANAN: RANGKAIAN MENU NAVIGASI SAJA (Proporsional, Kompak, & Pas 100%) -->
            <div class="hidden lg:flex items-center justify-end shrink-0 gap-2 xl:gap-3.5 2xl:gap-4.5 text-xs xl:text-[13px] font-semibold uppercase tracking-tight">
                <!-- 1. HOME -->
                @php
                    $isHome = request()->routeIs('home') && !request()->routeIs('admission');
                @endphp
                <a
                    href="{{ route('home') }}"
                    class="px-2.5 py-1 rounded-md transition whitespace-nowrap {{ $isHome ? 'bg-[#335384] text-white shadow-xs font-bold' : 'text-[#1e3a5f] hover:text-[#335384] hover:bg-slate-100/80' }}"
                >
                    {{ __('HOME') }}
                </a>

                <!-- 2. ADMISSION -->
                @php
                    $isAdmission = request()->routeIs('admission');
                @endphp
                <a
                    href="{{ route('home') }}#admission-section"
                    class="px-2.5 py-1 rounded-md transition whitespace-nowrap {{ $isAdmission ? 'bg-[#065f46] text-white shadow-xs font-bold' : 'text-[#065f46] hover:bg-emerald-50' }}"
                >
                    {{ __('ADMISSION') }}
                </a>

                <!-- 3. ABOUT US (Dropdown Dinamis) -->
                <div
                    x-data="{ open: false }"
                    class="relative"
                    @mouseenter="open = true"
                    @mouseleave="open = false"
                    @click.outside="open = false"
                >
                    <button
                        type="button"
                        @click="open = !open"
                        class="px-2 py-1 rounded-md transition whitespace-nowrap flex items-center text-[#1e3a5f] hover:text-[#335384] hover:bg-slate-100/80"
                        :class="{ 'bg-slate-100 text-[#335384]': open }"
                    >
                        <span>{{ __('ABOUT US') }}</span>
                        <svg class="w-3 h-3 ml-0.5 inline-block transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Submenu Dropdown -->
                    <div
                        x-show="open"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                        class="absolute top-full left-0 mt-2 w-64 bg-white shadow-xl rounded-xl border border-gray-100 py-2 z-50 divide-y divide-slate-100 normal-case tracking-normal"
                    >
                        <a
                            href="{{ route('about.office') }}"
                            class="px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition flex items-center justify-between group {{ request()->routeIs('about.office') ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}"
                        >
                            <span>{{ __('International Office') }}</span>
                            <span class="text-slate-400 group-hover:text-emerald-700 text-[10px]">&rarr;</span>
                        </a>
                        <a
                            href="{{ route('about.uinssc') }}"
                            class="px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition flex items-center justify-between group {{ request()->routeIs('about.uinssc') ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}"
                        >
                            <span>{{ __('UIN Siber Syekh Nurjati Cirebon') }}</span>
                            <span class="text-slate-400 group-hover:text-emerald-700 text-[10px]">&rarr;</span>
                        </a>
                        <a
                            href="{{ route('about.team') }}"
                            class="px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition flex items-center justify-between group {{ request()->routeIs('about.team') ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}"
                        >
                            <span>{{ __('International Office Team') }}</span>
                            <span class="text-slate-400 group-hover:text-emerald-700 text-[10px]">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- 4. SCHOLARSHIP -->
                <a
                    href="{{ route('public.beasiswa') }}"
                    class="px-2 py-1 rounded-md transition whitespace-nowrap {{ request()->routeIs('public.beasiswa') ? 'bg-[#335384] text-white shadow-xs font-bold' : 'text-[#1e3a5f] hover:text-[#335384] hover:bg-slate-100/80' }}"
                >
                    {{ __('SCHOLARSHIP') }}
                </a>

                <!-- 5. PROGRAMS -->
                <a
                    href="{{ route('public.prodi') }}"
                    class="px-2 py-1 rounded-md transition whitespace-nowrap {{ request()->routeIs('public.prodi') ? 'bg-[#335384] text-white shadow-xs font-bold' : 'text-[#1e3a5f] hover:text-[#335384] hover:bg-slate-100/80' }}"
                >
                    {{ __('PROGRAMS') }}
                </a>

                <!-- 6. NEWS UPDATE -->
                @php
                    $isNews = request()->routeIs('news.*') || request()->routeIs('public.berita*');
                @endphp
                <a
                    href="{{ route('news.index') }}"
                    class="px-2 py-1 rounded-md transition whitespace-nowrap {{ $isNews ? 'bg-[#335384] text-white shadow-xs font-bold' : 'text-[#1e3a5f] hover:text-[#335384] hover:bg-slate-100/80' }}"
                >
                    {{ __('NEWS UPDATE') }}
                </a>

                <!-- 7. MOBILITY (Dropdown Dinamis) -->
                <div
                    x-data="{ open: false }"
                    class="relative"
                    @mouseenter="open = true"
                    @mouseleave="open = false"
                    @click.outside="open = false"
                >
                    <button
                        type="button"
                        @click="open = !open"
                        class="px-2 py-1 rounded-md transition whitespace-nowrap flex items-center text-[#1e3a5f] hover:text-[#335384] hover:bg-slate-100/80"
                        :class="{ 'bg-slate-100 text-[#335384]': open }"
                    >
                        <span>{{ __('MOBILITY') }}</span>
                        <svg class="w-3 h-3 ml-0.5 inline-block transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Submenu Dropdown -->
                    <div
                        x-show="open"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                        class="absolute top-full left-0 mt-2 w-64 bg-white shadow-xl rounded-xl border border-gray-100 py-2 z-50 divide-y divide-slate-100 normal-case tracking-normal"
                    >
                        <a
                            href="{{ route('mobility.roadmap') }}"
                            class="px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition flex items-center justify-between group {{ request()->routeIs('mobility.roadmap') ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}"
                        >
                            <span>{{ __('Roadmap 2025') }}</span>
                            <span class="text-slate-400 group-hover:text-emerald-700 text-[10px]">&rarr;</span>
                        </a>
                        <a
                            href="{{ route('mobility.partnership') }}"
                            class="px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition flex items-center justify-between group {{ request()->routeIs('mobility.partnership') ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}"
                        >
                            <span>{{ __('International Partnership') }}</span>
                            <span class="text-slate-400 group-hover:text-emerald-700 text-[10px]">&rarr;</span>
                        </a>
                        <a
                            href="{{ route('mobility.executive-summary') }}"
                            class="px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition flex items-center justify-between group {{ request()->routeIs('mobility.executive-summary') ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}"
                        >
                            <span>{{ __('Executive Summary IOP') }}</span>
                            <span class="text-slate-400 group-hover:text-emerald-700 text-[10px]">&rarr;</span>
                        </a>
                        <a
                            href="{{ route('mobility.seminar') }}"
                            class="px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition flex items-center justify-between group {{ request()->routeIs('mobility.seminar') ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}"
                        >
                            <span>{{ __('International Seminar & Workshop') }}</span>
                            <span class="text-slate-400 group-hover:text-emerald-700 text-[10px]">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- 8. KALEIDOSCOPE -->
                <a
                    href="{{ route('kaleidoscope.index') }}"
                    class="px-2 py-1 rounded-md transition whitespace-nowrap {{ request()->routeIs('kaleidoscope.*') ? 'bg-[#335384] text-white shadow-xs font-bold' : 'text-[#1e3a5f] hover:text-[#335384] hover:bg-slate-100/80' }}"
                >
                    {{ __('KALEIDOSCOPE') }}
                </a>

                <!-- 9. OTHER (Dropdown Dinamis) -->
                @php
                    $isOtherActive = request()->routeIs('pages.living-in-cirebon') || request()->routeIs('pages.downloads*') || request()->routeIs('pages.faq');
                @endphp
                <div
                    x-data="{ open: false }"
                    class="relative"
                    @mouseenter="open = true"
                    @mouseleave="open = false"
                    @click.outside="open = false"
                >
                    <button
                        type="button"
                        @click="open = !open"
                        class="px-2 py-1 rounded-md transition whitespace-nowrap flex items-center {{ $isOtherActive ? 'bg-[#335384] text-white shadow-xs font-bold' : 'text-[#1e3a5f] hover:text-[#335384] hover:bg-slate-100/80' }}"
                        :class="{ 'bg-slate-100 text-[#335384]': open && !{{ $isOtherActive ? 'true' : 'false' }} }"
                    >
                        <span>{{ __('OTHER') }}</span>
                        <svg class="w-3 h-3 ml-0.5 inline-block transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Submenu Dropdown -->
                    <div
                        x-show="open"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                        class="absolute top-full left-0 mt-2 w-64 bg-white shadow-xl rounded-xl border border-gray-100 py-2 z-50 divide-y divide-slate-100 normal-case tracking-normal"
                    >
                        <a
                            href="{{ route('pages.living-in-cirebon') }}"
                            class="px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition flex items-center justify-between group {{ request()->routeIs('pages.living-in-cirebon') ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}"
                        >
                            <span>{{ __('Living in Cirebon') }}</span>
                            <span class="text-slate-400 group-hover:text-emerald-700 text-[10px]">&rarr;</span>
                        </a>
                        <a
                            href="{{ route('pages.downloads') }}"
                            class="px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition flex items-center justify-between group {{ request()->routeIs('pages.downloads*') ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}"
                        >
                            <span>{{ __('Downloads & Templates') }}</span>
                            <span class="text-slate-400 group-hover:text-emerald-700 text-[10px]">&rarr;</span>
                        </a>
                        <a
                            href="{{ route('pages.faq') }}"
                            class="px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition flex items-center justify-between group {{ request()->routeIs('pages.faq') ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}"
                        >
                            <span>{{ __('FAQ') }}</span>
                            <span class="text-slate-400 group-hover:text-emerald-700 text-[10px]">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- 10. CONTACT US -->
                <a
                    href="{{ route('contact.index') }}"
                    class="px-2 py-1 rounded-md transition whitespace-nowrap {{ request()->routeIs('contact.*') ? 'bg-[#335384] text-white shadow-xs font-bold' : 'text-[#1e3a5f] hover:text-[#335384] hover:bg-slate-100/80' }}"
                >
                    {{ __('CONTACT US') }}
                </a>
            </div>

            <!-- HAMBURGER BUTTON (Mobile / Layar Kecil lg:hidden) -->
            <div class="flex lg:hidden items-center gap-2">
                <button
                    type="button"
                    @click="mobileOpen = true"
                    class="p-2.5 text-slate-700 hover:text-[#065f46] hover:bg-slate-100 rounded-xl transition focus:outline-hidden"
                    aria-label="Open mobile navigation menu"
                >
                    <!-- Hamburger SVG -->
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>

        </nav>
    </div>

    <!-- =====================================================
         3. MOBILE OFF-CANVAS SLIDE-OVER DRAWER (lg:hidden)
         ===================================================== -->
    <div
        x-show="mobileOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-hidden lg:hidden"
        role="dialog"
        aria-modal="true"
    >
        <!-- Backdrop Gelap dengan Transisi Fade -->
        <div
            x-show="mobileOpen"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="mobileOpen = false"
            class="fixed inset-0 bg-black/50 backdrop-blur-xs transition-opacity"
        ></div>

        <!-- Panel Drawer yang Meluncur dari Sisi Kanan -->
        <div class="fixed inset-y-0 right-0 max-w-xs sm:max-w-sm w-full flex">
            <div
                x-show="mobileOpen"
                x-transition:enter="transform transition ease-in-out duration-300 sm:duration-300"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in-out duration-200 sm:duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="w-full bg-white shadow-2xl flex flex-col h-full overflow-hidden"
            >
                <!-- Drawer Header (Logo Mini + Tombol Close X) -->
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between shrink-0 bg-slate-50/80">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/uin-logo-square.png') }}" alt="Logo UINSSC" class="w-8 h-8 object-contain shrink-0">
                        <div class="leading-tight">
                            <span class="font-black text-sm text-[#1E427B]">UINSSC</span>
                            <span class="text-[9px] font-bold px-1 py-0.2 rounded bg-emerald-100 text-[#065f46] ml-1 uppercase">IOP</span>
                        </div>
                    </div>

                    <!-- Close Button (X) -->
                    <button
                        type="button"
                        @click="mobileOpen = false"
                        class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-200/80 rounded-xl transition"
                        aria-label="Close menu"
                    >
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Drawer Navigation Links (Scrollable) -->
                <div class="flex-1 overflow-y-auto px-4 py-3 space-y-1 divide-y divide-slate-100">
                    <!-- Mobile Language Switcher -->
                    <div class="pb-3 pt-1">
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Language</span>
                        <div class="grid grid-cols-3 gap-1.5 bg-slate-100 p-1 rounded-xl">
                            @foreach ($supportedLocales as $code => $name)
                                @php $isActive = ($currentLocale === $code); @endphp
                                <a
                                    href="{{ route('lang.switch', $code) }}"
                                    class="py-1.5 px-2 text-center text-xs rounded-lg font-bold transition flex items-center justify-center gap-1 {{ $isActive ? 'bg-white text-[#065f46] shadow-xs' : 'text-slate-600 hover:text-slate-900' }}"
                                >
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isActive ? 'bg-[#065f46]' : 'bg-transparent' }}"></span>
                                    <span>{{ strtoupper($code) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-1 py-2">
                        <!-- HOME -->
                        <a
                            href="{{ route('home') }}"
                            @click="mobileOpen = false"
                            class="block px-3 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('home') ? 'bg-[#335384] text-white shadow-xs' : 'text-slate-800 hover:bg-slate-100' }}"
                        >
                            {{ __('HOME') }}
                        </a>

                        <!-- ADMISSION -->
                        <a
                            href="{{ route('home') }}#admission-section"
                            @click="mobileOpen = false"
                            class="block px-3 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('admission') ? 'bg-[#065f46] text-white shadow-xs' : 'text-[#065f46] hover:bg-emerald-50' }}"
                        >
                            {{ __('ADMISSION') }}
                        </a>

                        <!-- ABOUT US (Mobile Accordion) -->
                        <div x-data="{ expanded: false }" class="rounded-xl overflow-hidden">
                            <button
                                type="button"
                                @click="expanded = !expanded"
                                class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-800 hover:bg-slate-100 transition"
                            >
                                <span>{{ __('ABOUT US') }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': expanded }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="expanded" x-cloak class="pl-4 pr-2 py-1 space-y-1 bg-slate-50 rounded-lg mt-1 text-xs">
                                <a href="{{ route('about.office') }}" @click="mobileOpen = false" class="block py-2 text-slate-600 hover:text-emerald-700 font-medium {{ request()->routeIs('about.office') ? 'text-emerald-700 font-bold' : '' }}">
                                    • {{ __('International Office') }}
                                </a>
                                <a href="{{ route('about.uinssc') }}" @click="mobileOpen = false" class="block py-2 text-slate-600 hover:text-emerald-700 font-medium {{ request()->routeIs('about.uinssc') ? 'text-emerald-700 font-bold' : '' }}">
                                    • {{ __('UIN Siber Syekh Nurjati Cirebon') }}
                                </a>
                                <a href="{{ route('about.team') }}" @click="mobileOpen = false" class="block py-2 text-slate-600 hover:text-emerald-700 font-medium {{ request()->routeIs('about.team') ? 'text-emerald-700 font-bold' : '' }}">
                                    • {{ __('International Office Team') }}
                                </a>
                            </div>
                        </div>

                        <!-- SCHOLARSHIP -->
                        <a
                            href="{{ route('public.beasiswa') }}"
                            @click="mobileOpen = false"
                            class="block px-3 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('public.beasiswa') ? 'bg-[#335384] text-white shadow-xs' : 'text-slate-800 hover:bg-slate-100' }}"
                        >
                            {{ __('SCHOLARSHIP') }}
                        </a>

                        <!-- PROGRAMS -->
                        <a
                            href="{{ route('public.prodi') }}"
                            @click="mobileOpen = false"
                            class="block px-3 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('public.prodi') ? 'bg-[#335384] text-white shadow-xs' : 'text-slate-800 hover:bg-slate-100' }}"
                        >
                            {{ __('PROGRAMS') }}
                        </a>

                        <!-- NEWS UPDATE -->
                        <a
                            href="{{ route('news.index') }}"
                            @click="mobileOpen = false"
                            class="block px-3 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('news.*') ? 'bg-[#335384] text-white shadow-xs' : 'text-slate-800 hover:bg-slate-100' }}"
                        >
                            {{ __('NEWS UPDATE') }}
                        </a>

                        <!-- MOBILITY (Mobile Accordion) -->
                        <div x-data="{ expanded: false }" class="rounded-xl overflow-hidden">
                            <button
                                type="button"
                                @click="expanded = !expanded"
                                class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-800 hover:bg-slate-100 transition"
                            >
                                <span>{{ __('MOBILITY') }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': expanded }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="expanded" x-cloak class="pl-4 pr-2 py-1 space-y-1 bg-slate-50 rounded-lg mt-1 text-xs">
                                <a href="{{ route('mobility.roadmap') }}" @click="mobileOpen = false" class="block py-2 text-slate-600 hover:text-emerald-700 font-medium {{ request()->routeIs('mobility.roadmap') ? 'text-emerald-700 font-bold' : '' }}">
                                    • {{ __('Roadmap 2025') }}
                                </a>
                                <a href="{{ route('mobility.partnership') }}" @click="mobileOpen = false" class="block py-2 text-slate-600 hover:text-emerald-700 font-medium {{ request()->routeIs('mobility.partnership') ? 'text-emerald-700 font-bold' : '' }}">
                                    • {{ __('International Partnership') }}
                                </a>
                                <a href="{{ route('mobility.executive-summary') }}" @click="mobileOpen = false" class="block py-2 text-slate-600 hover:text-emerald-700 font-medium {{ request()->routeIs('mobility.executive-summary') ? 'text-emerald-700 font-bold' : '' }}">
                                    • {{ __('Executive Summary IOP') }}
                                </a>
                                <a href="{{ route('mobility.seminar') }}" @click="mobileOpen = false" class="block py-2 text-slate-600 hover:text-emerald-700 font-medium {{ request()->routeIs('mobility.seminar') ? 'text-emerald-700 font-bold' : '' }}">
                                    • {{ __('International Seminar & Workshop') }}
                                </a>
                            </div>
                        </div>

                        <!-- KALEIDOSCOPE -->
                        <a
                            href="{{ route('kaleidoscope.index') }}"
                            @click="mobileOpen = false"
                            class="block px-3 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('kaleidoscope.*') ? 'bg-[#335384] text-white shadow-xs' : 'text-slate-800 hover:bg-slate-100' }}"
                        >
                            {{ __('KALEIDOSCOPE') }}
                        </a>

                        <!-- OTHER (Mobile Accordion) -->
                        <div x-data="{ expanded: false }" class="rounded-xl overflow-hidden">
                            <button
                                type="button"
                                @click="expanded = !expanded"
                                class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-800 hover:bg-slate-100 transition"
                            >
                                <span>{{ __('OTHER') }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': expanded }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="expanded" x-cloak class="pl-4 pr-2 py-1 space-y-1 bg-slate-50 rounded-lg mt-1 text-xs">
                                <a href="{{ route('pages.living-in-cirebon') }}" @click="mobileOpen = false" class="block py-2 text-slate-600 hover:text-emerald-700 font-medium {{ request()->routeIs('pages.living-in-cirebon') ? 'text-emerald-700 font-bold' : '' }}">
                                    • {{ __('Living in Cirebon') }}
                                </a>
                                <a href="{{ route('pages.downloads') }}" @click="mobileOpen = false" class="block py-2 text-slate-600 hover:text-emerald-700 font-medium {{ request()->routeIs('pages.downloads*') ? 'text-emerald-700 font-bold' : '' }}">
                                    • {{ __('Downloads & Templates') }}
                                </a>
                                <a href="{{ route('pages.faq') }}" @click="mobileOpen = false" class="block py-2 text-slate-600 hover:text-emerald-700 font-medium {{ request()->routeIs('pages.faq') ? 'text-emerald-700 font-bold' : '' }}">
                                    • {{ __('FAQ') }}
                                </a>
                            </div>
                        </div>

                        <!-- CONTACT US -->
                        <a
                            href="{{ route('contact.index') }}"
                            @click="mobileOpen = false"
                            class="block px-3 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('contact.*') ? 'bg-[#335384] text-white shadow-xs' : 'text-slate-800 hover:bg-slate-100' }}"
                        >
                            {{ __('CONTACT US') }}
                        </a>
                    </div>
                </div>

                <!-- Drawer Bottom CTA Buttons (Login & Register / Apply Now) -->
                <div class="p-4 bg-slate-50 border-t border-slate-200 shrink-0 space-y-2.5">
                    @guest
                        <div class="grid grid-cols-2 gap-2">
                            <a
                                href="{{ route('login') }}"
                                @click="mobileOpen = false"
                                class="py-2.5 text-center text-xs font-bold text-[#1e3a5f] bg-white border border-slate-200 rounded-xl hover:bg-slate-100 transition uppercase tracking-wider shadow-2xs"
                            >
                                {{ __('LOGIN') }}
                            </a>
                            <a
                                href="{{ route('register') }}"
                                @click="mobileOpen = false"
                                class="py-2.5 text-center text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition uppercase tracking-wider shadow-2xs"
                            >
                                {{ __('REGISTER') }}
                            </a>
                        </div>
                        <a
                            href="{{ route('register') }}"
                            @click="mobileOpen = false"
                            class="block w-full py-3 text-center text-xs font-bold text-white bg-[#065f46] hover:bg-[#044e3a] rounded-full shadow-md shadow-emerald-950/20 transition uppercase tracking-wider"
                        >
                            {{ __('APPLY NOW') }} &rarr;
                        </a>
                    @else
                        <div class="p-3 bg-white border border-slate-200 rounded-xl flex items-center justify-between">
                            <div>
                                <span class="block text-xs font-bold text-slate-900 truncate max-w-[150px]">{{ Auth::user()->name }}</span>
                                <span class="text-[10px] text-slate-500">{{ Auth::user()->role }}</span>
                            </div>
                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="px-2.5 py-1 text-xs font-bold bg-purple-100 text-purple-800 rounded-lg">{{ __('Dashboard') }}</a>
                            @else
                                <a href="{{ route('mahasiswa.dashboard') }}" class="px-2.5 py-1 text-xs font-bold bg-emerald-100 text-emerald-800 rounded-lg">{{ __('Portal') }}</a>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="pt-1">
                            @csrf
                            <button type="submit" class="w-full py-2.5 text-center text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl transition">
                                {{ __('Logout') }}
                            </button>
                        </form>
                    @endguest
                </div>

            </div>
        </div>
    </div>
</div>
