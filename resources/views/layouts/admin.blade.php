<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel - Sistem Pendaftaran Mahasiswa Internasional')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/uin-logo-square.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        uinssc: {
                            emerald: '#059669',
                            dark: '#0f172a',
                            navy: '#1e293b',
                        },
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        admin: {
                            purple: '#6366f1',
                            indigo: '#4f46e5',
                            emerald: '#059669',
                            slate: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased font-sans selection:bg-emerald-600 selection:text-white" x-data="{ mobileSidebarOpen: false }">

    <!-- ============================================================== -->
    <!-- 1. MOBILE SIDEBAR OFF-CANVAS (DRAWER)                          -->
    <!-- ============================================================== -->
    <div
        x-show="mobileSidebarOpen"
        x-cloak
        class="relative z-50 lg:hidden"
        role="dialog"
        aria-modal="true"
    >
        <!-- Backdrop Blur Overlay -->
        <div
            x-show="mobileSidebarOpen"
            x-transition:enter="transition-opacity ease-linear duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="mobileSidebarOpen = false"
            class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs"
        ></div>

        <!-- Sliding Panel -->
        <div class="fixed inset-0 flex z-50">
            <div
                x-show="mobileSidebarOpen"
                x-transition:enter="transition ease-in-out duration-300 transform"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in-out duration-300 transform"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="relative flex-1 flex flex-col max-w-xs w-full bg-slate-900 shadow-2xl"
            >
                @include('layouts.admin-sidebar')
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- 2. DESKTOP PERMANENT SIDEBAR (w-64)                            -->
    <!-- ============================================================== -->
    <div class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 z-40 shadow-xl shadow-slate-950/10">
        @include('layouts.admin-sidebar')
    </div>

    <!-- ============================================================== -->
    <!-- 3. MAIN CONTENT COLUMN (lg:pl-64)                             -->
    <!-- ============================================================== -->
    <div class="lg:pl-64 flex flex-col min-h-screen bg-slate-50">

        <!-- TOPBAR TIPIS -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/90 shadow-2xs">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">

                <!-- Left: Hamburger button for Mobile + Breadcrumb -->
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="mobileSidebarOpen = true"
                        class="lg:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-hidden"
                        title="Buka Navigasi Sidebar"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Breadcrumb Nav -->
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="text-slate-400">Admin</span>
                        <span>/</span>
                        <span class="text-slate-800 font-bold truncate max-w-[200px] sm:max-w-xs">
                            @yield('title', 'Dashboard')
                        </span>
                    </div>
                </div>

                <!-- Right: Status Server, Portal Publik, User Profile & Quick Logout -->
                <div class="flex items-center gap-2.5 sm:gap-4">

                    <!-- Server Online Status Badge -->
                    <div class="hidden sm:inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200/60">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span>Server Online</span>
                    </div>

                    <!-- Shortcut to Public Front Portal -->
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        class="hidden md:inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-emerald-700 bg-slate-100/80 hover:bg-emerald-50 px-3 py-1.5 rounded-xl border border-slate-200/60 hover:border-emerald-200 transition"
                        title="Buka Website Publik di Tab Baru"
                    >
                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span>Portal Depan</span>
                    </a>

                    <!-- User Profile Avatar Chip -->
                    <div class="flex items-center gap-2 pl-2 sm:pl-3 border-l border-slate-200">
                        <div class="w-8 h-8 rounded-full bg-slate-900 text-white font-bold text-xs flex items-center justify-center uppercase ring-2 ring-slate-100">
                            {{ substr(Auth::user()->name ?? 'A', 0, 2) }}
                        </div>
                        <div class="hidden sm:block text-left leading-tight">
                            <div class="text-xs font-bold text-slate-900 truncate max-w-[120px]">
                                {{ Auth::user()->name ?? 'Administrator' }}
                            </div>
                            <div class="text-[10px] text-slate-400">Admin Utama</div>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-600 hover:text-rose-600 bg-slate-100 hover:bg-rose-50 rounded-xl transition border border-transparent hover:border-rose-200"
                            title="Keluar dari sesi admin"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>

                </div>

            </div>
        </header>

        <!-- FLASH MESSAGES & SYSTEM ALERTS -->
        <div class="px-4 sm:px-6 lg:px-8 pt-6 w-full">
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" class="mb-5 flex items-center justify-between p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium shadow-2xs">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-500 hover:text-emerald-800 p-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" class="mb-5 flex items-center justify-between p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium shadow-2xs">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-rose-500 hover:text-rose-800 p-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <div class="font-bold flex items-center gap-2 mb-1.5">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Terdapat kesalahan pada formulir:
                    </div>
                    <ul class="list-disc list-inside space-y-1 pl-1 text-[11px] text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- MAIN CONTENT CONTAINER -->
        <main class="flex-1 px-4 sm:px-6 lg:px-8 pb-12 w-full">
            @yield('content')
        </main>

        <!-- FOOTER ADMIN -->
        <footer class="bg-white border-t border-slate-200 text-slate-400 text-xs py-4 px-4 sm:px-6 lg:px-8 mt-auto">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
                <div>
                    <span class="font-bold text-slate-700">Panel Administrator PMI</span> &copy; {{ date('Y') }} Kantor Urusan Internasional UIN Siber Syekh Nurjati Cirebon.
                </div>
                <div class="flex items-center gap-3 text-[11px] text-slate-400">
                    <span>Versi 1.0</span>
                    <span>•</span>
                    <span>Laravel 11 + Tailwind CSS</span>
                </div>
            </div>
        </footer>

    </div>

</body>
</html>
