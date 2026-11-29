@extends('layouts.admin')

@section('title', 'Data Pendaftar Mahasiswa: ' . ($currentPeriod ? $currentPeriod->name : 'Semua Periode') . ' - Admin')

@section('content')
<div class="space-y-6">

    <!-- 1. BREADCRUMB & PERIOD SELECTOR SWITCHER TOOLBAR -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <!-- Breadcrumb -->
            <div class="flex items-center gap-2 text-xs font-medium text-slate-400 mb-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.periods.index') }}" class="hover:text-emerald-700 transition">Periode Akademik</a>
                <span>/</span>
                <span class="text-slate-800 font-bold truncate max-w-xs">{{ $currentPeriod?->name ?? 'Pendaftar' }}</span>
            </div>

            <!-- Header Title & Badges -->
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Data Pendaftar Mahasiswa
                </h1>
                @if($currentPeriod)
                    @if($currentPeriod->is_active)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-700 border border-emerald-300 text-[10px] font-bold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Periode Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-300 text-[10px] font-semibold uppercase tracking-wider">
                            Arsip / Nonaktif
                        </span>
                    @endif
                @endif
            </div>
            @if($currentPeriod)
                <p class="text-xs text-slate-500 mt-1">
                    Menampilkan seluruh pelamar intake <strong class="text-slate-700">{{ $currentPeriod->name }}</strong> (T.A {{ $currentPeriod->academic_year }} - {{ $currentPeriod->semester }}).
                </p>
            @endif
        </div>

        <!-- Global Period Selector Switcher & Action Buttons -->
        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Tombol Kembali ke Daftar Periode -->
            <a
                href="{{ route('admin.periods.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs group"
                title="Kembali ke Daftar Periode Akademik"
            >
                <svg class="w-4 h-4 text-slate-500 group-hover:-translate-x-0.5 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Periode</span>
            </a>

            <!-- Selector Dropdown -->
            <div class="flex items-center gap-2 bg-slate-50 border border-slate-200/90 rounded-xl px-3 py-1.5 shadow-2xs">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <div class="flex flex-col">
                    <span class="text-[9px] uppercase font-black tracking-wider text-slate-400">Pilih Periode</span>
                    <select
                        onchange="if(this.value) window.location.href = this.value"
                        class="bg-transparent text-xs font-bold text-slate-800 border-none p-0 focus:ring-0 cursor-pointer"
                        title="Pindah tampilan pendaftar ke periode/intake lain"
                    >
                        @foreach($allPeriods as $p)
                            <option
                                value="{{ route('admin.periods.applications', $p->id) }}"
                                {{ $currentPeriod && $currentPeriod->id === $p->id ? 'selected' : '' }}
                            >
                                {{ $p->name }} ({{ $p->academic_year }}) {{ $p->is_active ? '★ [Aktif]' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($currentPeriod)
                <!-- Tombol Konfigurasi Periode -->
                <a
                    href="{{ route('admin.periods.configure', $currentPeriod->id) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs"
                    title="Buka pengaturan jadwal, kuota, dan persyaratan periode ini"
                >
                    <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Konfigurasi Periode</span>
                </a>

                <!-- Export CSV Button per Periode -->
                <a
                    href="{{ route('admin.periods.applications.export', ['period' => $currentPeriod->id] + request()->except('page')) }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition shadow-sm shadow-emerald-950/20 group"
                    title="Export data pendaftar periode {{ $currentPeriod->name }} ke file CSV / Excel"
                >
                    <svg class="w-4 h-4 text-emerald-100 group-hover:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Export CSV / Excel</span>
                </a>
            @endif
        </div>
    </div>

    <!-- 2. NOTIFIKASI FLASH -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">✕</button>
        </div>
    @endif

    <!-- 3. KARTU METRIK RINGKASAN STATUS PENDAFTAR PERIODE -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        <!-- 1. Total Semua Pendaftar -->
        <a
            href="{{ $currentPeriod ? route('admin.periods.applications', $currentPeriod->id) : route('admin.applications.index') }}"
            class="p-4 rounded-2xl bg-white border transition shadow-2xs group hover:border-slate-400 {{ !request('status') ? 'border-emerald-600 ring-2 ring-emerald-100 bg-emerald-50/20' : 'border-slate-200' }}"
        >
            <div class="flex items-center justify-between text-slate-400 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Pendaftar</span>
                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
            </div>
            <div class="text-2xl font-black text-slate-900">{{ number_format($stats['total']) }}</div>
            <span class="text-[11px] text-slate-500 mt-1 block font-medium">Calon mahasiswa intake ini</span>
        </a>

        <!-- 2. Baru Masuk (Submitted) -->
        <a
            href="{{ $currentPeriod ? route('admin.periods.applications', ['period' => $currentPeriod->id, 'status' => 'submitted']) : route('admin.applications.index', ['status' => 'submitted']) }}"
            class="p-4 rounded-2xl bg-white border transition shadow-2xs group hover:border-blue-300 {{ request('status') === 'submitted' ? 'border-blue-500 ring-2 ring-blue-100 bg-blue-50/30' : 'border-slate-200' }}"
        >
            <div class="flex items-center justify-between text-blue-500 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700">Baru Masuk</span>
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
            </div>
            <div class="text-2xl font-black text-blue-700">{{ number_format($stats['submitted']) }}</div>
            <span class="text-[11px] text-blue-600 mt-1 block font-medium">Status: Submitted</span>
        </a>

        <!-- 3. Dalam Review (Under Review) -->
        <a
            href="{{ $currentPeriod ? route('admin.periods.applications', ['period' => $currentPeriod->id, 'status' => 'under_review']) : route('admin.applications.index', ['status' => 'under_review']) }}"
            class="p-4 rounded-2xl bg-white border transition shadow-2xs group hover:border-amber-300 {{ request('status') === 'under_review' ? 'border-amber-500 ring-2 ring-amber-100 bg-amber-50/30' : 'border-slate-200' }}"
        >
            <div class="flex items-center justify-between text-amber-500 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Dalam Review</span>
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            </div>
            <div class="text-2xl font-black text-amber-700">{{ number_format($stats['under_review']) }}</div>
            <span class="text-[11px] text-amber-600 mt-1 block font-medium">Tahap verifikasi berkas</span>
        </a>

        <!-- 4. Diterima (Accepted) -->
        <a
            href="{{ $currentPeriod ? route('admin.periods.applications', ['period' => $currentPeriod->id, 'status' => 'accepted']) : route('admin.applications.index', ['status' => 'accepted']) }}"
            class="p-4 rounded-2xl bg-white border transition shadow-2xs group hover:border-emerald-300 {{ request('status') === 'accepted' ? 'border-emerald-500 ring-2 ring-emerald-100 bg-emerald-50/30' : 'border-slate-200' }}"
        >
            <div class="flex items-center justify-between text-emerald-500 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Diterima</span>
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            </div>
            <div class="text-2xl font-black text-emerald-700">{{ number_format($stats['accepted']) }}</div>
            <span class="text-[11px] text-emerald-600 mt-1 block font-medium">Lolos & Penerbitan LoA</span>
        </a>

        <!-- 5. Ditolak (Rejected) -->
        <a
            href="{{ $currentPeriod ? route('admin.periods.applications', ['period' => $currentPeriod->id, 'status' => 'rejected']) : route('admin.applications.index', ['status' => 'rejected']) }}"
            class="p-4 rounded-2xl bg-white border transition shadow-2xs group hover:border-rose-300 {{ request('status') === 'rejected' ? 'border-rose-500 ring-2 ring-rose-100 bg-rose-50/30' : 'border-slate-200' }}"
        >
            <div class="flex items-center justify-between text-rose-500 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Ditolak</span>
                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
            </div>
            <div class="text-2xl font-black text-rose-700">{{ number_format($stats['rejected']) }}</div>
            <span class="text-[11px] text-rose-600 mt-1 block font-medium">Tidak memenuhi syarat</span>
        </a>
    </div>

    <!-- 4. FILTER & SEARCH TOOLBAR -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-2xs">
        <form
            method="GET"
            action="{{ $currentPeriod ? route('admin.periods.applications', $currentPeriod->id) : route('admin.applications.index') }}"
            class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end"
        >
            <!-- Search Box -->
            <div class="sm:col-span-4">
                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Cari Pendaftar</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nama, No. Paspor, No. Registrasi, Email..."
                        class="w-full pl-9 pr-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition placeholder:text-slate-400"
                    />
                </div>
            </div>

            <!-- Dropdown Filter: Status Admisi -->
            <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status Admisi</label>
                <select name="status" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition bg-white">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                    <option value="interview_scheduled" {{ request('status') === 'interview_scheduled' ? 'selected' : '' }}>Interview Scheduled</option>
                    <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <!-- Dropdown Filter: Negara Asal -->
            <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Negara Asal</label>
                <select name="country" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition bg-white">
                    <option value="">Semua Negara</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country }}" {{ request('country') === $country ? 'selected' : '' }}>{{ $country }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Dropdown Filter: Pilihan Prodi -->
            <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pilihan Prodi</label>
                <select name="study_program_id" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition bg-white">
                    <option value="">Semua Program Studi</option>
                    @foreach ($studyPrograms as $program)
                        <option value="{{ $program->id }}" {{ request('study_program_id') == $program->id ? 'selected' : '' }}>{{ $program->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Filter Data & Reset -->
            <div class="sm:col-span-2 flex items-center gap-2">
                <button
                    type="submit"
                    class="w-full py-2 px-3 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition shadow-2xs text-center"
                >
                    Filter Data
                </button>

                @if (request()->hasAny(['search', 'status', 'country', 'study_program_id']))
                    <a
                        href="{{ $currentPeriod ? route('admin.periods.applications', $currentPeriod->id) : route('admin.applications.index') }}"
                        class="p-2 text-slate-400 hover:text-rose-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition"
                        title="Reset Filter"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 5. TABEL DATA PENDAFTAR -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80 text-[10px]">
                    <tr>
                        <th class="px-5 py-3.5">No. Registrasi & Tanggal</th>
                        <th class="px-5 py-3.5">Nama & Kontak</th>
                        <th class="px-5 py-3.5">Paspor & Negara</th>
                        <th class="px-5 py-3.5">Program Studi</th>
                        <th class="px-5 py-3.5">Status Admisi</th>
                        <th class="px-5 py-3.5 text-center">Status Dokumen</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($applications as $application)
                        @php
                            $verifiedCount = $application->documents->where('is_verified', true)->count();
                            $uploadedCount = $application->documents->count();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <!-- 1. No. Registrasi & Tanggal -->
                            <td class="px-5 py-4 align-top whitespace-nowrap">
                                <span class="font-mono font-bold text-slate-900 block text-xs">{{ $application->application_number }}</span>
                                <span class="text-[11px] text-slate-400 font-medium">{{ $application->created_at ? $application->created_at->format('d M Y, H:i') : '-' }}</span>
                            </td>

                            <!-- 2. Nama & Kontak -->
                            <td class="px-5 py-4 align-top">
                                <div class="font-bold text-slate-900 text-xs">{{ $application->full_name }}</div>
                                <div class="text-slate-500 text-[11px]">{{ $application->user?->email }}</div>
                                <div class="text-slate-400 text-[10px] mt-0.5">{{ $application->phone_number ?? '-' }}</div>
                            </td>

                            <!-- 3. Paspor & Negara -->
                            <td class="px-5 py-4 align-top">
                                <div class="font-mono font-semibold text-slate-800 text-xs">{{ $application->passport_number ?? 'Belum ada' }}</div>
                                <div class="inline-flex items-center gap-1 text-[11px] text-slate-500 mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ $application->country_of_origin ?? 'Belum dipilih' }}</span>
                                </div>
                            </td>

                            <!-- 4. Program Studi -->
                            <td class="px-5 py-4 align-top">
                                <div class="font-semibold text-slate-900 text-xs">{{ $application->studyProgram?->name ?? 'Belum Memilih' }}</div>
                                <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 mt-0.5">
                                    {{ $application->degree_level }}
                                </span>
                            </td>

                            <!-- 5. Status Admisi (Badge Warna) -->
                            <td class="px-5 py-4 align-top">
                                @php
                                    $statusBadges = [
                                        'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                                        'submitted' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'under_review' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'interview_scheduled' => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'accepted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    ];
                                @endphp
                                <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $statusBadges[$application->status] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                    {{ strtoupper(str_replace('_', ' ', $application->status)) }}
                                </span>
                                @if ($application->status === 'accepted' && $application->loa_file_path)
                                    <span class="block text-[10px] text-emerald-600 font-bold mt-1">✓ LoA Terbit</span>
                                @endif
                            </td>

                            <!-- 6. Status Dokumen (Misal: 3/10 Diverifikasi) -->
                            <td class="px-5 py-4 align-top text-center">
                                <div class="inline-flex items-center gap-1.5 font-bold text-xs {{ $verifiedCount === 10 ? 'text-emerald-700' : 'text-slate-800' }}">
                                    <span>{{ $verifiedCount }} / 10 Diverifikasi</span>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    ({{ $uploadedCount }} berkas terunggah)
                                </div>
                            </td>

                            <!-- 7. Kolom Aksi -->
                            <td class="px-5 py-4 align-top text-right whitespace-nowrap">
                                <a
                                    href="{{ route('admin.applications.show', $application->id) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-2xs group"
                                >
                                    <span>Review Berkas</span>
                                    <span class="group-hover:translate-x-0.5 transition">&rarr;</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto text-slate-300 mb-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="font-semibold text-slate-700 text-sm">Tidak ada data pendaftar pada periode ini.</p>
                                <p class="text-xs text-slate-400 mt-0.5">Coba sesuaikan kata kunci pencarian, filter status, atau pilih periode lain dari dropdown di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($applications->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $applications->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
