@extends('layouts.admin')

@section('title', 'Konfigurasi Periode: ' . $period->name . ' - IOP UINSSC')

@section('content')
<div
    class="space-y-6"
    x-data="{
        activeTab: '{{ request('tab', 'applicants') }}',

        // Modal States
        cloneModalOpen: false,
        scheduleModalOpen: false,
        isEditSchedule: false,
        scheduleForm: {
            id: null,
            action: '{{ route('admin.periods.configure.schedules', $period->id) }}',
            stage_name: '',
            date_label: '',
            order_index: {{ $period->schedules->count() + 1 }},
            is_highlighted: false,
            is_active: true
        },

        addProgramModalOpen: false,
        editProgramModalOpen: false,
        editProgramForm: {
            id: null,
            name: '',
            code: '',
            quota: 20,
            is_open: true,
            action: ''
        },

        requirementModalOpen: false,
        isEditRequirement: false,
        requirementForm: {
            id: null,
            action: '{{ route('admin.periods.configure.requirements.create', $period->id) }}',
            title: '',
            code: '',
            description: '',
            allowed_types: 'pdf, jpg, png',
            max_size_mb: 2,
            is_mandatory: true
        },

        // Helper Handlers
        openCreateSchedule() {
            this.isEditSchedule = false;
            this.scheduleForm = {
                id: null,
                action: '{{ route('admin.periods.configure.schedules', $period->id) }}',
                stage_name: '',
                date_label: '',
                order_index: {{ $period->schedules->count() + 1 }},
                is_highlighted: false,
                is_active: true
            };
            this.scheduleModalOpen = true;
        },
        openEditSchedule(item) {
            this.isEditSchedule = true;
            this.scheduleForm = {
                id: item.id,
                action: '/admin/periods/{{ $period->id }}/configure/schedules/' + item.id,
                stage_name: item.stage_name,
                date_label: item.date_label,
                order_index: item.order_index,
                is_highlighted: Boolean(item.is_highlighted),
                is_active: Boolean(item.is_active)
            };
            this.scheduleModalOpen = true;
        },

        openEditProgram(prog, pivotQuota, pivotIsOpen) {
            this.editProgramForm = {
                id: prog.id,
                name: prog.name,
                code: prog.code,
                quota: pivotQuota,
                is_open: Boolean(pivotIsOpen),
                action: '/admin/periods/{{ $period->id }}/configure/programs/' + prog.id
            };
            this.editProgramModalOpen = true;
        },

        openCreateRequirement() {
            this.isEditRequirement = false;
            this.requirementForm = {
                id: null,
                action: '{{ route('admin.periods.configure.requirements.create', $period->id) }}',
                title: '',
                code: '',
                description: '',
                allowed_types: 'pdf, jpg, png',
                max_size_mb: 2,
                is_mandatory: true
            };
            this.requirementModalOpen = true;
        },
        openEditRequirement(req, pivotMandatory) {
            this.isEditRequirement = true;
            const allowed = Array.isArray(req.allowed_types) ? req.allowed_types.join(', ') : (req.allowed_types || 'pdf, jpg, png');
            const sizeMb = req.max_size_kb ? (req.max_size_kb / 1024).toFixed(1) : 2;
            this.requirementForm = {
                id: req.id,
                action: '/admin/periods/{{ $period->id }}/configure/requirements/' + req.id,
                title: req.title,
                code: req.code,
                description: req.description || '',
                allowed_types: allowed,
                max_size_mb: sizeMb,
                is_mandatory: Boolean(pivotMandatory)
            };
            this.requirementModalOpen = true;
        }
    }"
>

    <!-- 1. BREADCRUMB & TOP CONTROLS -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white px-4 py-3 rounded-xl border border-gray-150 shadow-2xs">
        <div class="flex items-center gap-2 text-xs text-gray-500">
            <a
                href="{{ route('admin.periods.index') }}"
                class="inline-flex items-center gap-1.5 font-medium text-gray-600 hover:text-gray-900 transition"
                title="Kembali ke Daftar Periode Akademik"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Daftar Periode</span>
            </a>
            <span class="text-gray-300">/</span>
            <span class="text-gray-800 font-semibold truncate max-w-sm">{{ $period->name }}</span>
        </div>

        <div class="flex items-center gap-2">
            <!-- Duplikat Pengaturan Button -->
            @if($otherPeriods->count() > 0)
                <button
                    type="button"
                    @click="cloneModalOpen = true"
                    class="h-8 px-3 rounded-lg bg-gray-50 hover:bg-gray-100 border border-gray-200 text-gray-700 font-medium text-xs transition inline-flex items-center gap-1.5 shadow-2xs"
                >
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/>
                    </svg>
                    <span>Duplikat Pengaturan</span>
                </button>
            @endif

            <!-- Set Aktif Button jika belum aktif -->
            @if(! $period->is_active)
                <form action="{{ route('admin.periods.set-active', $period->id) }}" method="POST" onsubmit="return confirm('Aktifkan periode ini sebagai periode berjalan saat ini?');">
                    @csrf
                    <button
                        type="submit"
                        class="h-8 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-xs transition inline-flex items-center gap-1.5 shadow-2xs"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Jadikan Periode Aktif</span>
                    </button>
                </form>
            @endif

            <a
                href="{{ route('admin.periods.edit', $period->id) }}"
                class="h-8 px-3 rounded-lg bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 font-medium text-xs transition inline-flex items-center gap-1 shadow-2xs"
            >
                <svg class="w-3.5 h-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Edit Periode</span>
            </a>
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

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-rose-500 hover:text-rose-700">✕</button>
        </div>
    @endif

    <!-- 3. HEADER PERIODE TERPILIH (DARK GRADIENT BANNER) -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-emerald-950 text-white p-6 rounded-2xl shadow-lg border border-slate-800/80 relative overflow-hidden">
        <div class="relative z-10 space-y-2">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="px-2.5 py-0.5 rounded-full bg-slate-800/90 border border-slate-700 text-slate-300 font-mono text-[11px] font-semibold">
                    ID: #{{ $period->id }}
                </span>
                @if($period->is_active)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-semibold text-[11px] border border-emerald-500/40 shadow-xs shadow-emerald-500/10">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Periode Utama (Aktif)
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-800/90 text-slate-400 font-medium text-[11px]">
                        Nonaktif / Arsip
                    </span>
                @endif

                @if($period->registration_status === 'open')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-semibold text-[11px] border border-emerald-500/40">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Pendaftaran Sedang Dibuka
                    </span>
                @elseif($period->registration_status === 'upcoming')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-blue-500/20 text-blue-300 font-semibold text-[11px] border border-blue-500/40">
                        <svg class="w-3.5 h-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Pendaftaran Akan Datang
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-500/20 text-rose-300 font-semibold text-[11px] border border-rose-500/40">
                        Pendaftaran Ditutup
                    </span>
                @endif

                @if($period->is_active && $period->registration_status === 'closed')
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-300 font-medium text-[11px] border border-amber-500/40">
                        ⚠️ Tanggal pendaftaran telah berakhir
                    </span>
                @endif
            </div>

            <h1 class="text-xl lg:text-2xl font-bold tracking-tight text-white">
                {{ $period->name }}
            </h1>

            <div class="flex items-center gap-2 text-xs lg:text-sm text-gray-300 font-normal leading-relaxed flex-wrap pt-0.5">
                <span>T.A {{ $period->academic_year }}</span>
                <span class="text-slate-500">&bull;</span>
                <span>Intake {{ $period->semester }}</span>
                <span class="text-slate-500">&bull;</span>
                <span class="text-emerald-300 font-medium">{{ $period->start_date ? $period->start_date->translatedFormat('d M') : '-' }} - {{ $period->end_date ? $period->end_date->translatedFormat('d M Y') : '-' }}</span>
                <span class="text-slate-500">&bull;</span>
                <span>{{ $period->studyPrograms->count() }} Prodi Dibuka</span>
                <span class="text-slate-500">&bull;</span>
                <span>{{ $period->activeRequirements->count() }} Dokumen Wajib/Aktif</span>
                <span class="text-slate-500">&bull;</span>
                <span class="font-semibold text-white">{{ $period->applications->count() }} Pendaftar</span>
            </div>
        </div>
    </div>

    <!-- 4. NAVIGASI 4 SUB-TAB (RAMPING, PRESISI & PAS 100%) -->
    <div class="bg-white p-1 rounded-xl border border-gray-200/80 shadow-xs grid grid-cols-2 lg:grid-cols-4 gap-1">
        <!-- Tab 1: Pendaftar Mahasiswa -->
        <button
            type="button"
            @click="activeTab = 'applicants'"
            :class="activeTab === 'applicants' ? 'bg-emerald-600 text-white shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100'"
            class="px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer"
        >
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <span class="truncate">Pendaftar Mahasiswa</span>
            <span
                class="text-[10px] px-1.5 py-0.5 rounded-full font-bold shrink-0"
                :class="activeTab === 'applicants' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'"
            >
                {{ $period->applications->count() }}
            </span>
        </button>

        <!-- Tab 2: Jadwal & Timeline -->
        <button
            type="button"
            @click="activeTab = 'timeline'"
            :class="activeTab === 'timeline' ? 'bg-emerald-600 text-white shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100'"
            class="px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer"
        >
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="truncate">Jadwal & Timeline</span>
            <span
                class="text-[10px] px-1.5 py-0.5 rounded-full font-bold shrink-0"
                :class="activeTab === 'timeline' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'"
            >
                {{ $period->schedules->count() }}
            </span>
        </button>

        <!-- Tab 3: Prodi & Kuota -->
        <button
            type="button"
            @click="activeTab = 'programs'"
            :class="activeTab === 'programs' ? 'bg-emerald-600 text-white shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100'"
            class="px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer"
        >
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/>
            </svg>
            <span class="truncate">Prodi & Kuota</span>
            <span
                class="text-[10px] px-1.5 py-0.5 rounded-full font-bold shrink-0"
                :class="activeTab === 'programs' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'"
            >
                {{ $period->studyPrograms->count() }}
            </span>
        </button>

        <!-- Tab 4: Persyaratan Dokumen -->
        <button
            type="button"
            @click="activeTab = 'requirements'"
            :class="activeTab === 'requirements' ? 'bg-emerald-600 text-white shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100'"
            class="px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer"
        >
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="truncate">Persyaratan Dokumen</span>
            <span
                class="text-[10px] px-1.5 py-0.5 rounded-full font-bold shrink-0"
                :class="activeTab === 'requirements' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'"
            >
                {{ $period->requirements->count() }}
            </span>
        </button>
    </div>

    <!-- ============================================================= -->
    <!-- TAB 1 CONTENT: DATA PENDAFTAR MAHASISWA PERIODE INI           -->
    <!-- ============================================================= -->
    <div x-show="activeTab === 'applicants'" class="space-y-6">
        <!-- 5. KARTU METRIK STATISTIK ANGKA (RINGKASAN PENDAFTAR) -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3.5">
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
                <span class="text-[11px] font-bold tracking-wider text-gray-400 uppercase block">Total Pendaftar</span>
                <span class="text-2xl font-extrabold text-gray-900 my-0.5 block">{{ $applicantStats['total'] ?? $period->applications->count() }}</span>
                <span class="text-[11px] text-gray-500 truncate block">Semua pelamar intake</span>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
                <span class="text-[11px] font-bold tracking-wider text-blue-500 uppercase block">Baru Masuk</span>
                <span class="text-2xl font-extrabold text-blue-600 my-0.5 block">{{ $applicantStats['submitted'] ?? 0 }}</span>
                <span class="text-[11px] text-gray-500 truncate block">Status: Submitted</span>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
                <span class="text-[11px] font-bold tracking-wider text-amber-500 uppercase block">Dalam Review</span>
                <span class="text-2xl font-extrabold text-amber-600 my-0.5 block">{{ $applicantStats['under_review'] ?? 0 }}</span>
                <span class="text-[11px] text-gray-500 truncate block">Verifikasi berkas</span>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
                <span class="text-[11px] font-bold tracking-wider text-emerald-500 uppercase block">Diterima</span>
                <span class="text-2xl font-extrabold text-emerald-600 my-0.5 block">{{ $applicantStats['accepted'] ?? 0 }}</span>
                <span class="text-[11px] text-gray-500 truncate block">Terbit LoA</span>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
                <span class="text-[11px] font-bold tracking-wider text-rose-500 uppercase block">Ditolak</span>
                <span class="text-2xl font-extrabold text-rose-600 my-0.5 block">{{ $applicantStats['rejected'] ?? 0 }}</span>
                <span class="text-[11px] text-gray-500 truncate block">Tidak lolos seleksi</span>
            </div>
        </div>

        <!-- Tabel Pendaftar Periode -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Daftar Mahasiswa Asing Pendaftar Intake Ini</h2>
                    <p class="text-xs text-slate-500">Seluruh berkas dan tahapan seleksi mahasiswa terikat langsung pada periode {{ $period->name }}.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('admin.periods.applications', $period->id) }}"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition inline-flex items-center gap-1.5 shadow-xs"
                    >
                        <span>Buka Filter & Tabel Lengkap</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-100/70 text-slate-600 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">No. Aplikasi</th>
                            <th class="py-3 px-4">Nama Lengkap</th>
                            <th class="py-3 px-4">Paspor & Negara</th>
                            <th class="py-3 px-4">Program Studi</th>
                            <th class="py-3 px-4">Status Admisi</th>
                            <th class="py-3 px-4 text-center">Verifikasi Dokumen</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($period->applications as $app)
                            @php
                                $verifiedCount = $app->documents ? $app->documents->where('is_verified', true)->count() : 0;
                                $uploadedCount = $app->documents ? $app->documents->count() : 0;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    {{ $app->application_number }}
                                    <span class="block text-[10px] text-slate-400 font-normal font-sans">{{ $app->created_at ? $app->created_at->format('d M Y') : '-' }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-900">{{ $app->full_name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $app->user?->email }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-mono text-slate-800">{{ $app->passport_number ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $app->country_of_origin ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-800">{{ $app->studyProgram?->name ?? '-' }}</div>
                                    <span class="text-[10px] text-slate-400">{{ $app->degree_level }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $app->statusBadgeClass() }}">
                                        {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="font-bold {{ $verifiedCount === 10 ? 'text-emerald-700' : 'text-slate-700' }}">
                                        {{ $verifiedCount }} / 10
                                    </span>
                                    <span class="text-[10px] text-slate-400 block">({{ $uploadedCount }} berkas)</span>
                                </td>
                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                    <a
                                        href="{{ route('admin.applications.review', $app->id) }}"
                                        class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-bold text-[11px] border border-emerald-200 transition inline-flex items-center gap-1"
                                    >
                                        <span>Review Berkas</span>
                                        <span>&rarr;</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400">
                                    <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <p class="font-semibold text-slate-700 text-sm">Belum ada mahasiswa yang mendaftar pada periode ini.</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Setelah pendaftar masuk, mereka akan otomatis tercatat dan dapat diverifikasi di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- TAB 2 CONTENT: PENGATURAN JADWAL / TIMELINE SELEKSI           -->
    <!-- ============================================================= -->
    <div x-show="activeTab === 'timeline'" class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/40">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Timeline & Jadwal Seleksi Mahasiswa Asing</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Tahapan seleksi ini otomatis muncul pada tabel jadwal pendaftaran di halaman publik periode {{ $period->name }}.</p>
                    </div>
                    <div>
                        <button
                            type="button"
                            @click="openCreateSchedule()"
                            class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg cursor-pointer transition shadow-xs inline-flex items-center gap-1.5"
                        >
                            <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>+ Tambah Tahapan Jadwal</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-3">
                @forelse($period->schedules->sortBy('order_index') as $schedule)
                    <div class="p-4 rounded-xl border {{ $schedule->is_highlighted ? 'border-emerald-300 bg-emerald-50/40' : 'border-slate-200 bg-white' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div class="flex items-start sm:items-center gap-3">
                            <span class="w-8 h-8 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-xs">
                                {{ $schedule->order_index }}
                            </span>
                            <div>
                                <div class="font-bold text-slate-900 text-sm flex items-center gap-2 flex-wrap">
                                    <span>{{ $schedule->stage_name }}</span>
                                    @if($schedule->is_highlighted)
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold border border-emerald-300">
                                            Tahapan Utama
                                        </span>
                                    @endif
                                    @if(! $schedule->is_active)
                                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px]">
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>
                                <div class="text-slate-500 text-[11px] mt-0.5 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="font-semibold text-slate-700">{{ $schedule->date_label }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Aksi: Edit & Hapus -->
                        <div class="flex items-center gap-1.5 self-end sm:self-center">
                            <!-- Edit Button -->
                            <button
                                type="button"
                                @click="openEditSchedule({{ json_encode($schedule) }})"
                                class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] transition inline-flex items-center gap-1"
                                title="Edit Tahapan Jadwal"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <span>Edit</span>
                            </button>

                            <!-- Hapus Button -->
                            <form action="{{ route('admin.periods.configure.schedules.destroy', ['id' => $period->id, 'scheduleId' => $schedule->id]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tahapan \'{{ $schedule->stage_name }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition" title="Hapus Tahapan">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 text-xs">
                        <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="font-semibold text-slate-700">Belum ada tahapan jadwal untuk periode ini.</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Klik "+ Tambah Tahapan Jadwal" untuk mengisi alur seleksi.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- TAB 3 CONTENT: PROGRAM STUDI DIBUKA & KUOTA                   -->
    <!-- ============================================================= -->
    <div x-show="activeTab === 'programs'" class="space-y-6">
        <form action="{{ route('admin.periods.configure.programs', $period->id) }}" method="POST">
            @csrf
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" x-data="{
                toggleAll(status) {
                    $el.closest('form').querySelectorAll('input[type=checkbox].program-toggle').forEach(el => el.checked = status);
                }
            }">
                <div class="p-6 border-b border-gray-100 bg-gray-50/40">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h2 class="text-base font-bold text-gray-900">Program Studi Dibuka & Alokasi Kuota</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Centang prodi yang dibuka pada periode {{ $period->name }} dan tentukan jumlah kuota penerimaannya.</p>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <button
                                type="button"
                                @click="addProgramModalOpen = true"
                                class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg cursor-pointer transition shadow-xs inline-flex items-center gap-1.5"
                            >
                                <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>+ Tambah Program Studi</span>
                            </button>
                            <button type="button" @click="toggleAll(true)" class="text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg cursor-pointer transition">
                                Pilih Semua
                            </button>
                            <button type="button" @click="toggleAll(false)" class="text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg cursor-pointer transition">
                                Batalkan Semua
                            </button>
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-lg shadow-sm cursor-pointer transition">
                                Simpan Perubahan Prodi
                            </button>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100/70 text-slate-600 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4 w-12 text-center">Buka?</th>
                                <th class="py-3 px-4">Kode & Nama Program Studi</th>
                                <th class="py-3 px-4">Fakultas & Jenjang</th>
                                <th class="py-3 px-4">Bahasa Pengantar</th>
                                <th class="py-3 px-4 w-36">Kuota Mahasiswa</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($period->studyPrograms as $prog)
                                @php
                                    $pivotData = $prog->pivot;
                                    $isOpen = (bool) ($pivotData->is_open ?? true);
                                    $quotaVal = $pivotData->quota ?? ($prog->quota ?? 20);
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition {{ $isOpen ? 'bg-emerald-50/20' : '' }}">
                                    <!-- Checkbox Status Buka -->
                                    <td class="py-3.5 px-4 text-center">
                                        <input
                                            type="checkbox"
                                            name="opened_programs[]"
                                            value="{{ $prog->id }}"
                                            {{ $isOpen ? 'checked' : '' }}
                                            class="program-toggle w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 cursor-pointer"
                                        >
                                    </td>

                                    <!-- Nama & Kode Prodi -->
                                    <td class="py-3.5 px-4">
                                        <div class="font-bold text-slate-900 text-xs">{{ $prog->name }}</div>
                                        <div class="text-[10px] font-mono text-slate-400 mt-0.5">{{ $prog->code }} • {{ $prog->degree_title }}</div>
                                    </td>

                                    <!-- Fakultas & Jenjang -->
                                    <td class="py-3.5 px-4 text-slate-600">
                                        <div>{{ $prog->faculty }}</div>
                                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-100 font-semibold text-slate-700">
                                            {{ $prog->degree_level }}
                                        </span>
                                    </td>

                                    <!-- Bahasa Pengantar -->
                                    <td class="py-3.5 px-4 text-slate-600">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold text-[10px] border border-blue-200">
                                            {{ $prog->language ?? 'Indonesian / English' }}
                                        </span>
                                    </td>

                                    <!-- Input Kuota -->
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-1.5">
                                            <input
                                                type="number"
                                                name="quotas[{{ $prog->id }}]"
                                                value="{{ $quotaVal }}"
                                                min="0"
                                                class="w-20 px-2.5 py-1.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-slate-800 font-bold text-center"
                                            >
                                            <span class="text-[11px] text-slate-500">Kursi</span>
                                        </div>
                                    </td>

                                    <!-- Kolom Aksi -->
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1">
                                            <!-- Tombol Edit Cepat -->
                                            <button
                                                type="button"
                                                @click="openEditProgram({{ json_encode($prog) }}, {{ $quotaVal }}, {{ $isOpen ? 'true' : 'false' }})"
                                                class="p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition"
                                                title="Edit Cepat Kuota / Status"
                                            >
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>

                                            <!-- Tombol Hapus dari Periode -->
                                            <button
                                                type="button"
                                                @click="if(confirm('Hapus program studi \'{{ $prog->name }}\' dari periode ini?')) { document.getElementById('delete-prog-form-{{ $prog->id }}').submit(); }"
                                                class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition"
                                                title="Hapus dari Periode"
                                            >
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-slate-400">
                                        <p class="font-semibold text-slate-700">Belum ada program studi yang terhubung ke periode ini.</p>
                                        <p class="text-[11px] text-slate-400 mt-1">Klik "+ Tambah Prodi Baru ke Periode" di atas untuk menghubungkan program studi.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-slate-100 bg-slate-50 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition shadow-xs">
                        Simpan Perubahan Program Studi & Kuota
                    </button>
                </div>
            </div>
        </form>

        <!-- Hidden delete forms for programs -->
        @foreach($period->studyPrograms as $prog)
            <form id="delete-prog-form-{{ $prog->id }}" action="{{ route('admin.periods.configure.programs.destroy', ['id' => $period->id, 'programId' => $prog->id]) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>

    <!-- ============================================================= -->
    <!-- TAB 4 CONTENT: PERSYARATAN DOKUMEN                            -->
    <!-- ============================================================= -->
    <div x-show="activeTab === 'requirements'" class="space-y-6">
        <form action="{{ route('admin.periods.configure.requirements', $period->id) }}" method="POST">
            @csrf
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" x-data="{
                toggleReqs(status) {
                    $el.closest('form').querySelectorAll('input[type=checkbox].req-active-toggle').forEach(el => el.checked = status);
                }
            }">
                <div class="p-6 border-b border-gray-100 bg-gray-50/40">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h2 class="text-base font-bold text-gray-900">Konfigurasi Persyaratan Dokumen Periode</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Tentukan berkas yang wajib diunggah oleh mahasiswa asing yang mendaftar pada intake ini.</p>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <button
                                type="button"
                                @click="openCreateRequirement()"
                                class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg cursor-pointer transition shadow-xs inline-flex items-center gap-1.5"
                            >
                                <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>+ Tambah Dokumen</span>
                            </button>
                            <button type="button" @click="toggleReqs(true)" class="text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg cursor-pointer transition">
                                Pilih Semua
                            </button>
                            <button type="button" @click="toggleReqs(false)" class="text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg cursor-pointer transition">
                                Batalkan Semua
                            </button>
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-lg shadow-sm cursor-pointer transition">
                                Simpan Persyaratan Dokumen
                            </button>
                        </div>
                    </div>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    @forelse($period->requirements as $req)
                        @php
                            $pivotReq = $req->pivot;
                            $isActive = (bool) ($pivotReq->is_active ?? true);
                            $isMandatory = (bool) ($pivotReq->is_mandatory ?? true);
                        @endphp
                        <div class="p-4 hover:bg-slate-50/70 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3 min-w-0 flex-1">
                                <input
                                    type="checkbox"
                                    name="active_requirements[]"
                                    value="{{ $req->id }}"
                                    {{ $isActive ? 'checked' : '' }}
                                    class="req-active-toggle w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 cursor-pointer mt-0.5"
                                >
                                <div class="min-w-0 flex-1">
                                    <div class="font-bold text-slate-900 text-sm flex items-center gap-2 flex-wrap">
                                        <span>{{ $req->title }}</span>
                                        <span class="text-[10px] font-mono text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200">
                                            {{ $req->code }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $req->description }}</p>
                                    <div class="text-[10px] text-slate-400 mt-1 flex items-center gap-2 flex-wrap">
                                        <span>Format: <b>{{ $req->getFormattedAllowedTypes() }}</b></span>
                                        <span>•</span>
                                        <span>Maks: <b>{{ $req->getFormattedMaxSize() }}</b></span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5 self-end sm:self-center shrink-0">
                                <!-- Status Wajib Toggle Button -->
                                <button
                                    type="button"
                                    @click="document.getElementById('toggle-req-form-{{ $req->id }}').submit()"
                                    class="px-2.5 py-1 rounded-lg text-[11px] font-bold border transition cursor-pointer {{ $isMandatory ? 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100' : 'bg-slate-100 text-slate-600 border-slate-300 hover:bg-slate-200' }}"
                                    title="Klik untuk ubah Wajib / Opsional"
                                >
                                    {{ $isMandatory ? '● Wajib Diunggah' : '○ Opsional' }}
                                </button>
                                <input type="hidden" name="mandatory_requirements[]" value="{{ $req->id }}" {{ $isMandatory ? '' : 'disabled' }}>

                                <!-- Edit Persyaratan Button -->
                                <button
                                    type="button"
                                    @click="openEditRequirement({{ json_encode($req) }}, {{ $isMandatory ? 'true' : 'false' }})"
                                    class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] transition inline-flex items-center gap-1"
                                    title="Edit Persyaratan"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    <span>Edit</span>
                                </button>

                                <!-- Hapus Persyaratan Button -->
                                <button
                                    type="button"
                                    @click="if(confirm('Lepaskan dokumen persyaratan \'{{ $req->title }}\' dari periode ini?')) { document.getElementById('delete-req-form-{{ $req->id }}').submit(); }"
                                    class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition"
                                    title="Hapus dari Periode"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-slate-400">
                            <p class="font-semibold text-slate-700">Belum ada dokumen persyaratan yang terhubung ke periode ini.</p>
                            <p class="text-[11px] text-slate-400 mt-1">Klik "+ Tambah Dokumen Persyaratan Baru" di atas untuk menambah dokumen.</p>
                        </div>
                    @endforelse
                </div>

                <div class="p-4 border-t border-slate-100 bg-slate-50 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition shadow-xs">
                        Simpan Persyaratan Dokumen Periode
                    </button>
                </div>
            </div>
        </form>

        <!-- Hidden forms for requirement actions -->
        @foreach($period->requirements as $req)
            <form id="toggle-req-form-{{ $req->id }}" action="{{ route('admin.periods.configure.requirements.toggle-mandatory', ['id' => $period->id, 'requirementId' => $req->id]) }}" method="POST" class="hidden">
                @csrf
            </form>
            <form id="delete-req-form-{{ $req->id }}" action="{{ route('admin.periods.configure.requirements.destroy', ['id' => $period->id, 'requirementId' => $req->id]) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>

    <!-- ======================================================================= -->
    <!-- SEMUA MODAL DI-TELEPORT KE BODY (BEBAS BUG Z-INDEX & CLIPPING OVERFLOW)   -->
    <!-- ======================================================================= -->

    <!-- 1. MODAL DUPLIKASI PENGATURAN -->
    <template x-teleport="body">
        <div
            x-show="cloneModalOpen"
            x-cloak
            class="fixed inset-0 z-[999] overflow-y-auto"
            aria-labelledby="modal-clone-title"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="cloneModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                @click="cloneModalOpen = false"
            ></div>

            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    x-show="cloneModalOpen"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full overflow-hidden p-6 text-xs space-y-4"
                >
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/>
                                </svg>
                            </div>
                            <div>
                                <h3 id="modal-clone-title" class="font-bold text-slate-900 text-sm">Duplikasi Pengaturan Periode</h3>
                                <p class="text-[10px] text-slate-500">Salin otomatis setting jadwal, prodi, dan syarat.</p>
                            </div>
                        </div>
                        <button type="button" @click="cloneModalOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">✕</button>
                    </div>

                    <form action="{{ route('admin.periods.copy-settings', $period->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Pilih Periode Sumber (Source) <span class="text-rose-500">*</span></label>
                            <select name="source_period_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Pilih Periode Sebelumnya --</option>
                                @foreach($otherPeriods as $op)
                                    <option value="{{ $op->id }}">{{ $op->name }} ({{ $op->academic_year }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] space-y-1">
                            <span class="font-bold block">Perhatian:</span>
                            <p>Duplikasi ini akan menyalin konfigurasi program studi dibuka, kuota, tahapan jadwal, dan daftar dokumen persyaratan dari periode sumber ke periode ini.</p>
                        </div>

                        <div class="pt-2 flex justify-end gap-2 border-t border-slate-100">
                            <button type="button" @click="cloneModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium">Batal</button>
                            <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 text-white font-medium hover:bg-emerald-700 shadow-sm">Mulai Duplikasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>

    <!-- 2. MODAL TAMBAH / EDIT TAHAPAN JADWAL -->
    <template x-teleport="body">
        <div
            x-show="scheduleModalOpen"
            x-cloak
            class="fixed inset-0 z-[999] overflow-y-auto"
            aria-labelledby="modal-schedule-title"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="scheduleModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                @click="scheduleModalOpen = false"
            ></div>

            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    x-show="scheduleModalOpen"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full overflow-hidden p-6 text-xs space-y-4"
                >
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 id="modal-schedule-title" class="font-bold text-slate-900 text-sm" x-text="isEditSchedule ? 'Edit Tahapan Jadwal Seleksi' : 'Tambah Tahapan Jadwal Seleksi'"></h3>
                        <button type="button" @click="scheduleModalOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">✕</button>
                    </div>

                    <form :action="scheduleForm.action" method="POST" class="space-y-4">
                        @csrf
                        <template x-if="isEditSchedule">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nama Tahapan <span class="text-rose-500">*</span></label>
                            <input
                                type="text"
                                name="stage_name"
                                x-model="scheduleForm.stage_name"
                                placeholder="Contoh: Registrasi & Unggah Berkas"
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            >
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Label / Rentang Tanggal <span class="text-rose-500">*</span></label>
                            <input
                                type="text"
                                name="date_label"
                                x-model="scheduleForm.date_label"
                                placeholder="Contoh: 01 Juli - 15 Agustus 2026 atau TBA"
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            >
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nomor Urutan</label>
                            <input
                                type="number"
                                name="order_index"
                                x-model="scheduleForm.order_index"
                                min="1"
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            >
                        </div>

                        <div class="space-y-2 pt-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="is_highlighted"
                                    value="1"
                                    x-model="scheduleForm.is_highlighted"
                                    class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500"
                                >
                                <span class="font-medium text-slate-800">Tandai sebagai Tahapan Utama (Highlighted Badge)</span>
                            </label>

                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    x-model="scheduleForm.is_active"
                                    class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500"
                                >
                                <span class="font-medium text-slate-800">Status Aktif (Tampilkan di Jadwal Publik)</span>
                            </label>
                        </div>

                        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                            <button type="button" @click="scheduleModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-medium shadow-sm" x-text="isEditSchedule ? 'Simpan Perubahan' : 'Tambah Tahapan'"></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>

    <!-- 3. MODAL TAMBAH PRODI BARU KE PERIODE -->
    <template x-teleport="body">
        <div
            x-show="addProgramModalOpen"
            x-cloak
            class="fixed inset-0 z-[999] overflow-y-auto"
            aria-labelledby="modal-add-program-title"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="addProgramModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                @click="addProgramModalOpen = false"
            ></div>

            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    x-show="addProgramModalOpen"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full overflow-hidden p-6 text-xs space-y-4"
                    x-data="{ programMode: '{{ $unattachedPrograms->count() > 0 ? 'existing' : 'new' }}' }"
                >
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h3 id="modal-add-program-title" class="font-bold text-slate-900 text-sm">Tambah Program Studi ke Periode</h3>
                            <p class="text-[11px] text-slate-400">Pilih dari master prodi yang sudah ada atau buat prodi baru.</p>
                        </div>
                        <button type="button" @click="addProgramModalOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">✕</button>
                    </div>

                    <!-- Mode Selector Tab (jika ada prodi unattached) -->
                    @if($unattachedPrograms->count() > 0)
                        <div class="flex items-center p-1 rounded-xl bg-slate-100 text-xs font-semibold">
                            <button
                                type="button"
                                @click="programMode = 'existing'"
                                :class="programMode === 'existing' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-800'"
                                class="flex-1 py-1.5 rounded-lg text-center transition cursor-pointer"
                            >
                                Master Tersedia ({{ $unattachedPrograms->count() }})
                            </button>
                            <button
                                type="button"
                                @click="programMode = 'new'"
                                :class="programMode === 'new' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-800'"
                                class="flex-1 py-1.5 rounded-lg text-center transition cursor-pointer"
                            >
                                + Buat Prodi Baru
                            </button>
                        </div>
                    @else
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] flex items-start gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <strong class="block font-semibold">Semua program studi master telah terdaftar di periode ini.</strong>
                                <span>Anda dapat membuat Program Studi baru di bawah ini dan otomatis langsung dibuka di periode {{ $period->name }}.</span>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('admin.periods.configure.programs.add', $period->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="mode" :value="programMode">

                        <!-- FORM 1: PILIH MASTER PRODI YANG ADA -->
                        <div x-show="programMode === 'existing'" class="space-y-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Pilih Program Studi Master <span class="text-rose-500">*</span></label>
                                <select name="study_program_id" :required="programMode === 'existing'" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Pilih Program Studi --</option>
                                    @foreach($unattachedPrograms as $uprog)
                                        <option value="{{ $uprog->id }}">{{ $uprog->name }} ({{ $uprog->faculty }} • {{ $uprog->degree_level }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- FORM 2: BUAT MASTER PRODI BARU -->
                        <div x-show="programMode === 'new'" class="space-y-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Nama Program Studi <span class="text-rose-500">*</span></label>
                                <input
                                    type="text"
                                    name="new_name"
                                    :required="programMode === 'new'"
                                    placeholder="Contoh: S1 Hukum Bisnis Syariah (Islamic Business Law)"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                >
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Kode Prodi <span class="text-rose-500">*</span></label>
                                    <input
                                        type="text"
                                        name="new_code"
                                        :required="programMode === 'new'"
                                        placeholder="Contoh: HBS-S1"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 uppercase focus:outline-none focus:ring-2 focus:ring-emerald-500 font-mono"
                                    >
                                </div>
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Jenjang Pendidikan <span class="text-rose-500">*</span></label>
                                    <select name="new_degree_level" :required="programMode === 'new'" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                        <option value="Bachelor">Bachelor (S1)</option>
                                        <option value="Master">Master (S2)</option>
                                        <option value="Doctorate">Doctorate (S3)</option>
                                        <option value="Diploma">Diploma (D3/D4)</option>
                                        <option value="Non-Degree">Non-Degree / Short Course</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Fakultas / Unit Pengelola <span class="text-rose-500">*</span></label>
                                    <input
                                        type="text"
                                        name="new_faculty"
                                        :required="programMode === 'new'"
                                        placeholder="Contoh: Fakultas Syariah"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                    >
                                </div>
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1">Gelar Lulusan (Opsional)</label>
                                    <input
                                        type="text"
                                        name="new_degree_title"
                                        placeholder="Contoh: S.H."
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                    >
                                </div>
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Bahasa Pengantar Kuliah</label>
                                <input
                                    type="text"
                                    name="new_language"
                                    placeholder="Contoh: English / Indonesian atau Full English Track"
                                    value="English / Indonesian"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                >
                            </div>
                        </div>

                        <!-- ALOKASI KUOTA & STATUS BUKA -->
                        <div class="pt-2 border-t border-slate-100 space-y-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Alokasi Kuota Mahasiswa (Kursi) <span class="text-rose-500">*</span></label>
                                <input
                                    type="number"
                                    name="quota"
                                    value="25"
                                    min="0"
                                    required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                >
                            </div>

                            <label class="flex items-center gap-2 cursor-pointer pt-1">
                                <input
                                    type="checkbox"
                                    name="is_open"
                                    value="1"
                                    checked
                                    class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500"
                                >
                                <span class="font-medium text-slate-800">Buka pendaftaran untuk prodi ini pada periode ini</span>
                            </label>
                        </div>

                        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                            <button type="button" @click="addProgramModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium cursor-pointer">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-medium shadow-sm cursor-pointer">Tambahkan ke Periode</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>

    <!-- 4. MODAL EDIT CEPAT PRODI -->
    <template x-teleport="body">
        <div
            x-show="editProgramModalOpen"
            x-cloak
            class="fixed inset-0 z-[999] overflow-y-auto"
            aria-labelledby="modal-edit-program-title"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="editProgramModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                @click="editProgramModalOpen = false"
            ></div>

            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    x-show="editProgramModalOpen"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full overflow-hidden p-6 text-xs space-y-4"
                >
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h3 id="modal-edit-program-title" class="font-bold text-slate-900 text-sm">Edit Kuota & Status Prodi</h3>
                            <p class="text-[11px] text-slate-500 mt-0.5" x-text="editProgramForm.name"></p>
                        </div>
                        <button type="button" @click="editProgramModalOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">✕</button>
                    </div>

                    <form :action="editProgramForm.action" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Alokasi Kuota Mahasiswa (Kursi) <span class="text-rose-500">*</span></label>
                            <input
                                type="number"
                                name="quota"
                                x-model="editProgramForm.quota"
                                min="0"
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            >
                        </div>

                        <label class="flex items-center gap-2 cursor-pointer pt-1">
                            <input
                                type="checkbox"
                                name="is_open"
                                value="1"
                                x-model="editProgramForm.is_open"
                                class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500"
                            >
                            <span class="font-medium text-slate-800">Buka penerimaan mahasiswa untuk program studi ini</span>
                        </label>

                        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                            <button type="button" @click="editProgramModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-medium shadow-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>

    <!-- 5. MODAL TAMBAH / EDIT PERSYARATAN DOKUMEN -->
    <template x-teleport="body">
        <div
            x-show="requirementModalOpen"
            x-cloak
            class="fixed inset-0 z-[999] overflow-y-auto"
            aria-labelledby="modal-req-title"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="requirementModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                @click="requirementModalOpen = false"
            ></div>

            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    x-show="requirementModalOpen"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full overflow-hidden p-6 text-xs space-y-4"
                >
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 id="modal-req-title" class="font-bold text-slate-900 text-sm" x-text="isEditRequirement ? 'Edit Dokumen Persyaratan' : 'Tambah Dokumen Persyaratan Baru'"></h3>
                        <button type="button" @click="requirementModalOpen = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">✕</button>
                    </div>

                    <form :action="requirementForm.action" method="POST" class="space-y-4">
                        @csrf
                        <template x-if="isEditRequirement">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Judul Dokumen Persyaratan <span class="text-rose-500">*</span></label>
                            <input
                                type="text"
                                name="title"
                                x-model="requirementForm.title"
                                placeholder="Contoh: Surat Rekomendasi Kedutaan / Sekolah"
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            >
                        </div>

                        <template x-if="!isEditRequirement">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Kode Dokumen (Opsional)</label>
                                <input
                                    type="text"
                                    name="code"
                                    x-model="requirementForm.code"
                                    placeholder="Contoh: recommendation_letter (otomatis jika dikosongkan)"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-mono"
                                >
                            </div>
                        </template>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Keterangan / Panduan bagi Pendaftar</label>
                            <textarea
                                name="description"
                                x-model="requirementForm.description"
                                rows="2"
                                placeholder="Jelaskan spesifikasi berkas atau ketentuan yang harus dipenuhi mahasiswa..."
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            ></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Format Diizinkan</label>
                                <input
                                    type="text"
                                    name="allowed_types"
                                    x-model="requirementForm.allowed_types"
                                    placeholder="pdf, jpg, png"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                >
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Batas Ukuran (MB) <span class="text-rose-500">*</span></label>
                                <input
                                    type="number"
                                    step="0.5"
                                    min="0.5"
                                    max="50"
                                    name="max_size_mb"
                                    x-model="requirementForm.max_size_mb"
                                    required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                >
                            </div>
                        </div>

                        <label class="flex items-center gap-2 cursor-pointer pt-1">
                            <input
                                type="checkbox"
                                name="is_mandatory"
                                value="1"
                                x-model="requirementForm.is_mandatory"
                                class="w-4 h-4 rounded text-rose-600 border-slate-300 focus:ring-rose-500"
                            >
                            <span class="font-medium text-slate-800">Wajib diunggah (Mandatory requirement)</span>
                        </label>

                        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                            <button type="button" @click="requirementModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-medium shadow-sm" x-text="isEditRequirement ? 'Simpan Perubahan' : 'Tambah Persyaratan'"></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>

</div>
@endsection
