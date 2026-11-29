<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sistem Pendaftaran Mahasiswa Internasional') - Universitas Global</title>

    <link rel="icon" type="image/png" href="{{ asset('images/uin-logo-square.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Tailwind CSS CDN Fallback / Vite -->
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
                            lightNavy: '#335384',
                            darkNavy: '#1e3a5f',
                            teal: '#0d9488',
                        },
                        brand: {
                            50: '#eef6ff',
                            100: '#d9ebff',
                            200: '#bce0fd',
                            300: '#8eccfb',
                            400: '#5ab0f7',
                            500: '#3490f2',
                            600: '#1d73e6',
                            700: '#165dc9',
                            800: '#174ca2',
                            900: '#184180',
                            950: '#102852',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-gray-50 text-slate-800 antialiased font-sans overflow-x-hidden flex flex-col w-full selection:bg-brand-500 selection:text-white">

    <!-- Header / Navbar Component (Top Bar + Main Navigation) -->
    <x-header />

    <!-- Main Content Area (Protected from horizontal overflow) -->
    <main class="flex-1 w-full overflow-x-hidden">
        @yield('content')
    </main>

    <!-- Global Footer -->
    <footer class="bg-slate-900 text-slate-400 text-sm mt-auto border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div class="md:col-span-1">
                    <div class="flex items-center gap-3 text-white font-bold text-lg mb-3">
                        <img src="{{ asset('images/uin-logo-square.png') }}" alt="UINSSC" class="w-8 h-8 object-contain">
                        <span class="tracking-tight">UINSSC IOP</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                        International Office and Partnership (IOP) — Universitas Islam Negeri Siber Syekh Nurjati Cirebon (Cyber Islamic University). Menghubungkan talenta global dengan pendidikan tinggi Islam siber terkemuka.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-semibold text-xs tracking-wider uppercase mb-3">Navigasi Publik</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('public.prodi') }}" class="hover:text-emerald-400 transition">Program Studi Sarjana</a></li>
                        <li><a href="{{ route('public.beasiswa') }}" class="hover:text-emerald-400 transition">Program Beasiswa Internasional</a></li>
                        <li><a href="{{ route('public.persyaratan') }}" class="hover:text-emerald-400 transition">Persyaratan Dokumen & Visa</a></li>
                        <li><a href="{{ route('public.timeline') }}" class="hover:text-emerald-400 transition">Jadwal Seleksi & Gelombang</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold text-xs tracking-wider uppercase mb-3">Portal Pengguna</h4>
                    <ul class="space-y-2 text-xs">
                        @guest
                            <li><a href="{{ route('login') }}" class="hover:text-emerald-400 transition">Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-emerald-400 transition">Registrasi Pendaftar Baru</a></li>
                            <li><a href="{{ route('password.request') }}" class="hover:text-emerald-400 transition">Lupa Kata Sandi</a></li>
                        @else
                            @if(Auth::user()->isAdmin())
                                <li><a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-400 transition">Dashboard Admin</a></li>
                            @else
                                <li><a href="{{ route('student.dashboard') }}" class="hover:text-emerald-400 transition">Dashboard Mahasiswa</a></li>
                            @endif
                        @endguest
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold text-xs tracking-wider uppercase mb-3">Kontak KUI & Admisi</h4>
                    <p class="text-xs leading-relaxed text-slate-400">
                        Jl. Perjuangan By Pass Sunyaragi, Cirebon, Jawa Barat 45132<br>
                        Email: <a href="mailto:international@uinssc.ac.id" class="text-emerald-400 hover:underline">international@uinssc.ac.id</a><br>
                        Website: <a href="https://international.uinssc.ac.id" target="_blank" class="text-emerald-400 hover:underline">international.uinssc.ac.id</a>
                    </p>
                </div>
            </div>
            <div class="pt-8 border-t border-slate-800 text-xs text-center text-slate-500">
                &copy; {{ date('Y') }} International Office and Partnership (IOP) &bull; UIN Siber Syekh Nurjati Cirebon. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
