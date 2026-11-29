@extends('layouts.app')

@section('title', 'Registrasi Akun Mahasiswa Internasional')

@section('content')
<div class="min-h-[calc(100vh-16rem)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50/50">
    <div class="max-w-lg w-full">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white mb-4 shadow-md shadow-brand-500/20">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                </svg>
            </div>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Registrasi Akun Baru</h2>
            <p class="mt-2 text-sm text-slate-600">
                Mulai langkah awal studi global Anda di universitas kami
            </p>
        </div>

        <!-- Alert Component -->
        @include('components.alert')

        <!-- Register Card -->
        <div class="bg-white p-8 rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100">
            @php
                $isClosed = isset($activePeriod) && $activePeriod && $activePeriod->registration_status === 'closed';
                $isUpcoming = isset($activePeriod) && $activePeriod && $activePeriod->registration_status === 'upcoming';
            @endphp

            @if($isClosed)
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                    <div class="font-bold flex items-center gap-1.5 text-sm text-rose-900">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span>Pendaftaran Resmi Ditutup</span>
                    </div>
                    <p class="text-rose-700 leading-relaxed">
                        Mohon maaf, pendaftaran mahasiswa internasional untuk periode ini telah resmi ditutup. Pembuatan akun pendaftar baru sementara dinonaktifkan.
                    </p>
                </div>
            @elseif($isUpcoming)
                <div class="mb-6 p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs space-y-1">
                    <div class="font-bold flex items-center gap-1.5 text-sm text-blue-900">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Pendaftaran Belum Dibuka</span>
                    </div>
                    <p class="text-blue-700 leading-relaxed">
                        Pendaftaran mahasiswa internasional periode <strong>{{ $activePeriod->name }}</strong> dibuka pada <strong>{{ $activePeriod->start_date ? $activePeriod->start_date->translatedFormat('d F Y') : '-' }}</strong>.
                    </p>
                </div>
            @elseif(isset($activePeriod) && $activePeriod && $activePeriod->registration_status === 'open')
                <div class="mb-5 px-3.5 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-xs">
                    <span class="inline-flex items-center gap-1.5 text-emerald-800 font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Intake Aktif: {{ $activePeriod->name }}
                    </span>
                    <span class="text-emerald-700 font-medium">Batas: {{ $activePeriod->end_date ? $activePeriod->end_date->translatedFormat('d M Y') : '-' }}</span>
                </div>
            @endif

            @if(request()->filled('scholarship') || request()->filled('scholarship_id'))
                @php
                    $appliedScholarship = \App\Models\Scholarship::where('slug', request('scholarship'))
                        ->orWhere('id', request('scholarship_id'))
                        ->first();
                @endphp
                @if($appliedScholarship)
                    <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-300 text-xs text-emerald-900 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-[#065f46] text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        </div>
                        <div>
                            <span class="font-bold block text-emerald-950">Skema Beasiswa Pilihan:</span>
                            <span class="text-emerald-800">{{ $appliedScholarship->name }} ({{ $appliedScholarship->coverage_type }} Coverage)</span>
                        </div>
                    </div>
                @endif
            @endif

            <form method="POST" action="{{ route('register.attempt') }}" class="space-y-5">
                @csrf
                @if(request()->filled('scholarship_id'))
                    <input type="hidden" name="scholarship_id" value="{{ request('scholarship_id') }}">
                @endif
                @if(request()->filled('scholarship'))
                    <input type="hidden" name="scholarship" value="{{ request('scholarship') }}">
                @endif

                <!-- Name Input -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap (Sesuai Paspor / KTP) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            value="{{ old('name') }}"
                            placeholder="Contoh: Sarah Connor"
                            class="block w-full pl-10 pr-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition placeholder:text-slate-400"
                        >
                    </div>
                </div>

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Alamat Email Aktif <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="sarah@email.com"
                            class="block w-full pl-10 pr-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition placeholder:text-slate-400"
                        >
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Tautan verifikasi dan notifikasi seleksi akan dikirimkan ke email ini.</p>
                </div>

                <!-- Password Input -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Kata Sandi <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            placeholder="Minimal 8 karakter"
                            class="block w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition placeholder:text-slate-400"
                        >
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Konfirmasi Sandi <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            placeholder="Ulangi kata sandi"
                            class="block w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition placeholder:text-slate-400"
                        >
                    </div>
                </div>

                <!-- Terms and Condition Checkbox -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input
                            id="terms"
                            name="terms"
                            type="checkbox"
                            required
                            class="h-4 w-4 rounded-md border-slate-300 text-brand-600 focus:ring-brand-500"
                        >
                    </div>
                    <label for="terms" class="ml-2.5 block text-xs text-slate-600 select-none">
                        Saya menyatakan data yang saya masukkan adalah valid dan bersedia mematuhi semua <a href="{{ route('public.persyaratan') }}" class="text-brand-600 underline font-medium" target="_blank">syarat & ketentuan pendaftaran</a>.
                    </label>
                </div>

                <!-- Submit Button -->
                <div>
                    @if($isClosed)
                        <button
                            type="button"
                            disabled
                            class="w-full flex justify-center items-center gap-2 py-3 px-4 rounded-xl text-sm font-bold text-slate-400 bg-slate-100 border border-slate-200 cursor-not-allowed"
                        >
                            <span>Pendaftaran Resmi Ditutup</span>
                        </button>
                    @elseif($isUpcoming)
                        <button
                            type="button"
                            disabled
                            class="w-full flex justify-center items-center gap-2 py-3 px-4 rounded-xl text-sm font-bold text-slate-400 bg-slate-100 border border-slate-200 cursor-not-allowed"
                        >
                            <span>Menunggu Pembukaan (Akan Datang)</span>
                        </button>
                    @else
                        <button
                            type="submit"
                            class="w-full flex justify-center items-center gap-2 py-3 px-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-700 hover:to-indigo-700 shadow-md shadow-brand-600/25 hover:shadow-lg hover:shadow-brand-600/35 transition active:scale-[0.99]"
                        >
                            <span>Daftar Akun Pendaftar</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    @endif
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-600">
                    Sudah memiliki akun pendaftar?
                    <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700 transition">
                        Masuk di Sini
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
