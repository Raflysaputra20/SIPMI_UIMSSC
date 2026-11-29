@php
    $unreadMessagesCount = \App\Models\ContactMessage::where('is_read', false)->count();
    $activePeriod = \App\Models\AcademicPeriod::where('is_active', true)->first();
    $activeApplicantsCount = $activePeriod ? $activePeriod->applications()->count() : 0;
@endphp

<aside class="flex flex-col h-full bg-slate-900 text-slate-300 border-r border-slate-800/80 select-none">

    <!-- 1. HEADER SIDEBAR: LOGO & BRAND -->
    <div class="h-16 flex items-center justify-between px-5 border-b border-slate-800/80 bg-slate-950/40 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-xl bg-white p-1 flex items-center justify-center shadow-md shadow-emerald-950/40 group-hover:scale-105 transition-transform shrink-0">
                <img src="{{ asset('images/uin-logo-square.png') }}" alt="UINSSC" class="w-full h-full object-contain">
            </div>
            <div class="leading-tight">
                <div class="flex items-center gap-2">
                    <span class="font-extrabold text-sm text-white tracking-tight">UINSSC Admisi</span>
                    <span class="text-[9px] font-black px-1.5 py-0.5 rounded-md bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 uppercase tracking-wide">
                        Admin
                    </span>
                </div>
                <span class="text-[10px] text-slate-400 block font-medium">International Office Portal (IOP)</span>
            </div>
        </a>

        <!-- Mobile Close Button (hanya muncul di layar mobile drawer) -->
        <button
            type="button"
            @click="mobileSidebarOpen = false"
            class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition"
            title="Tutup Menu"
        >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- 2. NAVIGASI MENU (VERTICAL SCROLLABLE) -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6 scrollbar-none text-xs">

        <!-- KATEGORI 1: MANAJEMEN ADMISI -->
        <div>
            <span class="text-[10px] font-black tracking-wider text-slate-400 uppercase px-3 mb-1.5 block">
                Manajemen Admisi
            </span>
            <div class="space-y-1">
                <!-- Dashboard -->
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white font-bold shadow-md shadow-emerald-950/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <!-- 1. Seleksi Mahasiswa (Fokus Operasional Pendaftar) -->
                <a
                    href="{{ route('admin.applications.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition font-medium {{ request()->routeIs('admin.applications.*') ? 'bg-emerald-600 text-white font-bold shadow-md shadow-emerald-950/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.applications.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Seleksi Mahasiswa</span>
                    @if($activeApplicantsCount > 0)
                        <span class="ml-auto inline-flex items-center gap-1.5 text-[10px] px-2 py-0.5 rounded-full {{ request()->routeIs('admin.applications.*') ? 'bg-white/20 text-white font-bold' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 font-bold' }}" title="{{ $activeApplicantsCount }} Mahasiswa di Periode Aktif">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>{{ $activeApplicantsCount }}</span>
                        </span>
                    @endif
                </a>

                <!-- 2. Periode Akademik (Fokus Setup Gelombang & Kebijakan) -->
                <a
                    href="{{ route('admin.periods.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition font-medium {{ request()->routeIs('admin.periods.*') ? 'bg-emerald-600 text-white font-bold shadow-md shadow-emerald-950/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.periods.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Periode & Gelombang</span>
                    @if($activePeriod)
                        <span class="ml-auto text-[9px] px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 font-bold uppercase">
                            Aktif
                        </span>
                    @else
                        <span class="ml-auto text-[9px] px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-400 border border-amber-500/30 font-bold">
                            Tutup
                        </span>
                    @endif
                </a>
            </div>
        </div>

        <!-- KATEGORI 2: DATA AKADEMIK -->
        <div>
            <span class="text-[10px] font-black tracking-wider text-slate-400 uppercase px-3 mb-1.5 block">
                Data Akademik
            </span>
            <div class="space-y-1">

                <!-- Beasiswa -->
                <a
                    href="{{ route('admin.scholarships.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition font-medium {{ request()->routeIs('admin.scholarships.*') ? 'bg-emerald-600 text-white font-bold shadow-md shadow-emerald-950/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.scholarships.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Info Beasiswa</span>
                </a>
            </div>
        </div>

        <!-- KATEGORI 3: PUBLIKASI & KONTEN -->
        <div>
            <span class="text-[10px] font-black tracking-wider text-slate-400 uppercase px-3 mb-1.5 block">
                Publikasi & Konten
            </span>
            <div class="space-y-1">
                <!-- Berita & Artikel -->
                <a
                    href="{{ route('admin.posts.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition font-medium {{ request()->routeIs('admin.posts.*') ? 'bg-emerald-600 text-white font-bold shadow-md shadow-emerald-950/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.posts.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <span>Berita & Artikel</span>
                </a>

                <!-- Mobility & Mitra -->
                <a
                    href="{{ route('admin.mobility.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition font-medium {{ request()->routeIs('admin.mobility.*') ? 'bg-emerald-600 text-white font-bold shadow-md shadow-emerald-950/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.mobility.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Mobility & Mitra</span>
                </a>

                <!-- Kaleidoscope -->
                <a
                    href="{{ route('admin.kaleidoscopes.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition font-medium {{ request()->routeIs('admin.kaleidoscopes.*') ? 'bg-emerald-600 text-white font-bold shadow-md shadow-emerald-950/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.kaleidoscopes.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Kaleidoscope</span>
                </a>
            </div>
        </div>

        <!-- KATEGORI 4: PUSAT LAYANAN & PENGATURAN -->
        <div>
            <span class="text-[10px] font-black tracking-wider text-slate-400 uppercase px-3 mb-1.5 block">
                Pusat Layanan
            </span>
            <div class="space-y-1">
                <!-- Dokumen Unduhan -->
                <a
                    href="{{ route('admin.documents.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition font-medium {{ request()->routeIs('admin.documents.*') ? 'bg-emerald-600 text-white font-bold shadow-md shadow-emerald-950/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.documents.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                    <span>Dokumen Unduhan</span>
                </a>

                <!-- Pesan Masuk -->
                <a
                    href="{{ route('admin.messages.index') }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl transition font-medium {{ request()->routeIs('admin.messages.*') ? 'bg-emerald-600 text-white font-bold shadow-md shadow-emerald-950/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}"
                >
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.messages.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Pesan Masuk</span>
                    </div>
                    @if ($unreadMessagesCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white shadow-xs">
                            {{ $unreadMessagesCount }}
                        </span>
                    @endif
                </a>

                <!-- Pengaturan Web -->
                <a
                    href="{{ route('admin.settings.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition font-medium {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-600 text-white font-bold shadow-md shadow-emerald-950/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}"
                >
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.settings.*') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Pengaturan Web</span>
                </a>
            </div>
        </div>

    </nav>

    <!-- 3. FOOTER SIDEBAR: USER INFO & LOGOUT -->
    <div class="p-3.5 border-t border-slate-800/80 bg-slate-950/50 shrink-0">
        <div class="flex items-center justify-between gap-3 p-2 rounded-xl bg-slate-850/60 border border-slate-800/50">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center uppercase shrink-0 ring-1 ring-emerald-400/40">
                    {{ substr(Auth::user()->name ?? 'A', 0, 2) }}
                </div>
                <div class="min-w-0">
                    <span class="font-bold text-white text-xs block truncate leading-tight">
                        {{ Auth::user()->name ?? 'Administrator' }}
                    </span>
                    <span class="text-[10px] text-slate-400 block truncate">
                        {{ Auth::user()->email ?? 'admin@uinssc.ac.id' }}
                    </span>
                </div>
            </div>

            <!-- Logout Form -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="p-1.5 text-slate-400 hover:text-rose-400 hover:bg-slate-800 rounded-lg transition"
                    title="Keluar dari sesi admin"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>

        <div class="mt-2.5 px-2 flex items-center justify-between text-[10px] text-slate-400">
            <span>UINSSC • IOP v1.0</span>
            <span class="inline-flex items-center gap-1 text-emerald-400">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Online
            </span>
        </div>
    </div>

</aside>
