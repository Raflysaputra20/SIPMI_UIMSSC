@extends('layouts.admin')

@section('title', 'Manajemen Periode Tahun Akademik - IOP UINSSC')

@section('content')
<div 
    class="space-y-6" 
    x-data="{ 
        periodModalOpen: false, 
        isEdit: false,
        formAction: '{{ route('admin.periods.store') }}',
        periodForm: {
            id: null,
            name: '',
            start_date: '',
            end_date: '',
            is_active: false
        },
        openCreateModal() {
            this.isEdit = false;
            this.formAction = '{{ route('admin.periods.store') }}';
            this.periodForm = { id: null, name: '', start_date: '', end_date: '', is_active: false };
            this.periodModalOpen = true;
        },
        openEditModal(data) {
            this.isEdit = true;
            this.formAction = '/admin/periods/' + data.id;
            this.periodForm = {
                id: data.id,
                name: data.name,
                start_date: data.start_date,
                end_date: data.end_date,
                is_active: Boolean(data.is_active)
            };
            this.periodModalOpen = true;
        }
    }"
>

    <!-- 1. HEADER HALAMAN -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">Manajemen Periode Tahun Akademik</h1>
                    <p class="text-xs text-slate-500">Kelola gelombang penerimaan (intake batch), kuota prodi, timeline, dan dokumen persyaratan per periode.</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button
                type="button"
                @click="openCreateModal()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs transition shadow-sm shadow-emerald-950/20"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>+ Tambah Periode Baru</span>
            </button>
        </div>
    </div>

    <!-- 2. NOTIFIKASI ALERT -->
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

    <!-- 3. STATISTIK RINGKASAN INTAKE -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Periode -->
        <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Periode</span>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total_periods'] }}</div>
                <span class="text-[11px] text-slate-500">Seluruh gelombang tercatat</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
        </div>

        <!-- Periode Aktif -->
        <div class="p-5 bg-gradient-to-br from-emerald-600 to-teal-700 text-white rounded-2xl shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Periode Aktif Saat Ini</span>
                <div class="text-lg font-black mt-1 leading-tight line-clamp-1">{{ $activePeriod ? $activePeriod->name : 'Tidak Ada' }}</div>
                <span class="text-[11px] text-emerald-100">
                    @if($activePeriod)
                        @if($activePeriod->registration_status === 'open')
                            Sedang Dibuka (s/d {{ $activePeriod->end_date ? $activePeriod->end_date->translatedFormat('d M Y') : '-' }})
                        @elseif($activePeriod->registration_status === 'upcoming')
                            Akan Datang (Buka {{ $activePeriod->start_date ? $activePeriod->start_date->translatedFormat('d M Y') : '-' }})
                        @else
                            Pendaftaran Ditutup (Berakhir)
                        @endif
                    @else
                        Pendaftaran Ditutup
                    @endif
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- Pendaftar Periode Aktif -->
        <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pendaftar Intake Aktif</span>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['active_applicants'] }}</div>
                <div class="flex items-center gap-1.5 mt-1 text-[10px]">
                    <span class="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold border border-blue-200">{{ $stats['active_submitted'] }} Baru</span>
                    <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">{{ $stats['active_accepted'] }} Diterima</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
        </div>

        <!-- Prodi Dibuka -->
        <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Prodi Dibuka (Aktif)</span>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['active_open_programs'] }}</div>
                <span class="text-[11px] text-slate-500">Program studi menerima kuota</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- 4. TABEL DAFTAR PERIODE AKADEMIK -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar Gelombang & Periode Akademik</h2>
                <p class="text-xs text-slate-500">Atur status aktif, kuota prodi, timeline seleksi, dan persyaratan dokumen.</p>
            </div>
            <div class="text-xs text-slate-500 font-medium">
                *Hanya 1 periode yang berstatus <span class="text-emerald-600 font-bold">Aktif</span> dalam satu waktu.
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100/70 text-slate-600 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Nama Periode & Tahun</th>
                        <th class="py-3.5 px-4">Semester</th>
                        <th class="py-3.5 px-4">Rentang Tanggal</th>
                        <th class="py-3.5 px-4">Status Intake</th>
                        <th class="py-3.5 px-4 text-center">Pendaftar</th>
                        <th class="py-3.5 px-4 text-center">Prodi Dibuka</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($periods as $period)
                        <tr class="hover:bg-slate-50/70 transition {{ $period->is_active ? 'bg-emerald-50/30 font-medium' : '' }}">
                            <!-- Nama Periode -->
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-900 text-sm flex items-center gap-2">
                                    <span>{{ $period->name }}</span>
                                    @if($period->is_active)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black border border-emerald-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            AKTIF
                                        </span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    Tahun Akademik: <span class="font-semibold text-slate-700">{{ $period->academic_year }}</span>
                                </div>
                            </td>

                            <!-- Semester -->
                            <td class="py-4 px-4 text-slate-700">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 font-semibold text-slate-800 text-[11px]">
                                    {{ $period->semester }}
                                </span>
                            </td>

                            <!-- Rentang Tanggal -->
                            <td class="py-4 px-4 text-slate-600">
                                <div class="font-medium text-slate-800">
                                    {{ $period->start_date ? $period->start_date->translatedFormat('d M Y') : '-' }} s/d {{ $period->end_date ? $period->end_date->translatedFormat('d M Y') : '-' }}
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    @php
                                        $today = now()->startOfDay();
                                        $isOngoing = $period->start_date && $period->end_date && $today->gte($period->start_date) && $today->lte($period->end_date);
                                    @endphp
                                    @if($isOngoing && $period->is_active)
                                        <span class="text-emerald-600 font-semibold">● Sedang Berlangsung</span>
                                    @elseif($period->end_date && $today->gt($period->end_date))
                                        <span class="text-slate-400">Telah Berakhir</span>
                                    @else
                                        <span class="text-blue-600 font-medium">Akan Datang</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Status Intake (Dinamis Berbasis Tanggal & Carbon) -->
                            <td class="py-4 px-4">
                                <div>
                                    {!! $period->status_badge !!}
                                </div>
                                @if($period->is_active && $period->registration_status === 'closed')
                                    <div class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-medium leading-tight">
                                        <svg class="w-3 h-3 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        <span>Periode aktif namun tanggal pendaftaran telah berakhir</span>
                                    </div>
                                @elseif($period->is_active && $period->registration_status === 'open')
                                    <div class="text-[10px] text-emerald-600 mt-1 font-medium">
                                        {{ $period->registration_status_description }}
                                    </div>
                                @elseif($period->registration_status === 'upcoming')
                                    <div class="text-[10px] text-blue-600 mt-1 font-medium">
                                        {{ $period->registration_status_description }}
                                    </div>
                                @else
                                    <div class="text-[10px] text-slate-400 mt-1">
                                        {{ $period->registration_status_description }}
                                    </div>
                                @endif
                            </td>

                            <!-- Ringkasan Pendaftar Interaktif -->
                            <td class="py-4 px-4 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-black text-slate-900 text-sm">{{ $period->applications_count ?? 0 }}</span>
                                        <span class="text-[10px] text-slate-400 font-medium">Mahasiswa</span>
                                    </div>
                                    @if(($period->applications_count ?? 0) > 0)
                                        <div class="flex items-center justify-center gap-1 mt-1 flex-wrap">
                                            @if(($period->submitted_count ?? 0) > 0)
                                                <span class="text-[10px] px-1.5 py-0.2 rounded bg-blue-50 text-blue-700 font-semibold border border-blue-200" title="{{ $period->submitted_count }} pendaftar baru">
                                                    {{ $period->submitted_count }} Baru
                                                </span>
                                            @endif
                                            @if(($period->accepted_count ?? 0) > 0)
                                                <span class="text-[10px] px-1.5 py-0.2 rounded bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200" title="{{ $period->accepted_count }} pendaftar diterima">
                                                    {{ $period->accepted_count }} Diterima
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                    <a
                                        href="{{ route('admin.periods.applications', $period->id) }}"
                                        class="mt-1.5 inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-bold text-[10px] border border-emerald-200 transition group shadow-2xs"
                                        title="Buka data pendaftar periode {{ $period->name }}"
                                    >
                                        <span>Lihat Pendaftar ({{ $period->applications_count ?? 0 }})</span>
                                        <span class="group-hover:translate-x-0.5 transition">&rarr;</span>
                                    </a>
                                </div>
                            </td>

                            <!-- Prodi Dibuka -->
                            <td class="py-4 px-4 text-center">
                                <span class="font-bold text-slate-900 text-sm">{{ $period->study_programs_count ?? 0 }}</span>
                                <span class="text-[10px] text-slate-400 block">Prodi Terbuka</span>
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5 justify-end">
                                    <!-- Tombol Set Aktif (hanya jika belum aktif) -->
                                    @if(! $period->is_active)
                                        <form action="{{ route('admin.periods.set-active', $period->id) }}" method="POST" onsubmit="return confirm('Aktifkan periode \'{{ $period->name }}\' sebagai periode utama saat ini? Periode lain akan otomatis dinonaktifkan.');">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white font-semibold text-[11px] border border-emerald-200 transition"
                                                title="Set sebagai Periode Aktif"
                                            >
                                                Jadikan Aktif
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[11px] font-bold border border-emerald-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            AKTIF
                                        </span>
                                    @endif

                                    <!-- Kelola Konfigurasi Lengkap -->
                                    <a
                                        href="{{ route('admin.periods.configure', $period->id) }}"
                                        class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-[11px] transition inline-flex items-center gap-1 shadow-sm"
                                        title="Konfigurasi Jadwal, Prodi, dan Dokumen"
                                    >
                                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span>Konfigurasi</span>
                                    </a>

                                    <!-- Edit Info Periode -->
                                    <button
                                        type="button"
                                        @click="openEditModal({{ json_encode([
                                            'id' => $period->id,
                                            'name' => $period->name,
                                            'start_date' => $period->start_date ? $period->start_date->format('Y-m-d') : '',
                                            'end_date' => $period->end_date ? $period->end_date->format('Y-m-d') : '',
                                            'is_active' => (bool)$period->is_active,
                                        ]) }})"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition"
                                        title="Ubah Data Periode"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    <!-- Hapus Periode (hanya jika tidak aktif dan belum ada pendaftar) -->
                                    @if(! $period->is_active && ($period->applications_count ?? 0) === 0)
                                        <form action="{{ route('admin.periods.destroy', $period->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus periode \'{{ $period->name }}\'?');">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition"
                                                title="Hapus Periode"
                                            >
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-500">
                                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-slate-800 text-sm">Belum Ada Periode Akademik</h3>
                                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Silakan buat periode penerimaan baru untuk mulai membuka pendaftaran mahasiswa internasional.</p>
                                <button
                                    type="button"
                                    @click="openCreateModal()"
                                    class="mt-4 px-4 py-2 rounded-xl bg-emerald-600 text-white font-semibold text-xs hover:bg-emerald-700 transition"
                                >
                                    + Buat Periode Pertama
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- =========================================================
         5. MODAL FORM PERIODE AKADEMIK (TAMBAH / EDIT) - CLEAN & MINIMALIS
         ========================================================= -->
    <div
        x-show="periodModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4"
    >
        <div
            @click.outside="periodModalOpen = false"
            class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full overflow-hidden transition-all"
        >
            <!-- Header Modal -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 text-base" x-text="isEdit ? 'Edit Periode Akademik' : 'Tambah Periode Akademik'">
                    Tambah Periode Akademik
                </h3>
                <button 
                    type="button" 
                    @click="periodModalOpen = false" 
                    class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition"
                    aria-label="Tutup"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Form Body -->
            <form :action="formAction" method="POST" class="p-6 space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <!-- 1. Nama Periode (Input Teks Tunggal) -->
                <div>
                    <label for="modal_period_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Periode <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="modal_period_name"
                        name="name"
                        x-model="periodForm.name"
                        placeholder="Contoh: Tahun Akademik 2026/2027"
                        required
                        maxlength="100"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition shadow-xs"
                    >
                </div>

                <!-- 2. Rentang Tanggal Pendaftaran (2 Kolom Sejajar) -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="modal_start_date" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Tanggal Mulai (Buka) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="date"
                            id="modal_start_date"
                            name="start_date"
                            x-model="periodForm.start_date"
                            required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition shadow-xs"
                        >
                    </div>
                    <div>
                        <label for="modal_end_date" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Tanggal Selesai (Tutup) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="date"
                            id="modal_end_date"
                            name="end_date"
                            x-model="periodForm.end_date"
                            required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition shadow-xs"
                        >
                    </div>
                </div>

                <!-- 3. Status Periode (Toggle Switch / Checkbox Ringkas) -->
                <div class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 bg-slate-50/70">
                    <div class="pr-3">
                        <span class="block text-xs font-semibold text-slate-800">Set sebagai Periode Aktif</span>
                        <span class="block text-[11px] text-slate-500 mt-0.5">Hanya satu periode yang aktif dalam satu waktu.</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                        <input 
                            type="checkbox" 
                            name="is_active" 
                            value="1" 
                            x-model="periodForm.is_active" 
                            class="sr-only peer"
                        >
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>

                <!-- 4. Footer Modal (Batal & Simpan Periode) -->
                <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-slate-100">
                    <button
                        type="button"
                        @click="periodModalOpen = false"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium text-xs transition"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-xl text-xs transition shadow-sm"
                    >
                        Simpan Periode
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
