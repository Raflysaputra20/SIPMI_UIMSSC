@extends('layouts.admin')

@section('title', 'Seleksi Mahasiswa Internasional - Admin IOP UINSSC')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 space-y-6" x-data="{ periodDropdownOpen: false }">

    <!-- 1. HEADER UTAMA DENGAN DROPDOWN PEMILIH GELOMBANG / PERIODE -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-2xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-400 mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-700 font-semibold">Seleksi Mahasiswa</span>
                </div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Seleksi Mahasiswa Internasional</h1>
                <p class="text-xs text-slate-500 mt-0.5">Pusat operasional admisi: verifikasi berkas, pipeline seleksi pendaftar, dan penetapan status kelulusan.</p>
            </div>

            <!-- Pemilih Gelombang / Periode & Tombol Export -->
            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Dropdown Pemilih Periode -->
                <div class="relative" @click.away="periodDropdownOpen = false">
                    <button
                        type="button"
                        @click="periodDropdownOpen = !periodDropdownOpen"
                        class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition shadow-2xs cursor-pointer"
                        title="Ganti gelombang/periode penerimaan yang sedang dilihat"
                    >
                        <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>
                            @if($currentPeriod)
                                Gelombang: <span class="text-emerald-300 font-extrabold">{{ $currentPeriod->name }}</span>
                                @if($currentPeriod->is_active)
                                    <span class="ml-1 px-1.5 py-0.2 rounded bg-emerald-500/30 text-emerald-200 text-[10px] uppercase font-mono">Aktif</span>
                                @endif
                            @else
                                <span class="text-slate-200 font-bold">Semua Gelombang Periode</span>
                            @endif
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-400 ml-1 transition-transform" :class="periodDropdownOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Dropdown Menu Periode -->
                    <div
                        x-show="periodDropdownOpen"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-72 rounded-2xl bg-white border border-slate-200 shadow-xl z-50 py-1.5 text-xs divide-y divide-slate-100"
                        style="display: none;"
                    >
                        <div class="px-3.5 py-2">
                            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">Pilih Gelombang Admisi</span>
                        </div>
                        <div class="max-h-64 overflow-y-auto py-1">
                            @foreach($allPeriods as $p)
                                <a
                                    href="{{ route('admin.applications.index', ['academic_period_id' => $p->id]) }}"
                                    class="flex items-center justify-between px-3.5 py-2.5 hover:bg-slate-50 transition {{ $currentPeriod && $currentPeriod->id === $p->id ? 'bg-emerald-50/70 text-emerald-900 font-bold' : 'text-slate-700' }}"
                                >
                                    <div class="min-w-0 pr-2">
                                        <div class="font-bold text-xs truncate">{{ $p->name }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">
                                            {{ $p->academic_year ?? '-' }} ({{ $p->semester ?? '-' }})
                                        </div>
                                    </div>
                                    @if($p->is_active)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-emerald-100 text-emerald-800 uppercase shrink-0">
                                            Aktif
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                        <div class="p-1.5 bg-slate-50">
                            <a
                                href="{{ route('admin.applications.index', ['academic_period_id' => 'all']) }}"
                                class="flex items-center justify-center gap-1.5 w-full py-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 font-semibold text-[11px] transition text-center"
                            >
                                <span>Lihat Semua Pendaftar (Lintas Periode)</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Tombol Export CSV -->
                <a
                    href="{{ route('admin.applications.export', request()->query()) }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2.5 text-xs font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-emerald-700 hover:border-emerald-300 transition shadow-2xs group"
                    title="Unduh data pendaftar yang sedang difilter ke format Excel / CSV"
                >
                    <svg class="w-4 h-4 text-emerald-600 group-hover:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Download CSV / Excel</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. KARTU PIPELINE SELEKSI (KANBAN / STEP TABS) -->
    <div>
        <div class="flex items-center justify-between mb-2 px-1">
            <span class="text-[11px] font-black uppercase tracking-wider text-slate-400">Pipeline Tahapan Seleksi</span>
            @if(request('status'))
                <a href="{{ route('admin.applications.index', request()->except('status', 'page')) }}" class="text-[11px] text-emerald-600 hover:text-emerald-800 font-bold">
                    Tampilkan Semua Tahapan ({{ $stats['total'] }})
                </a>
            @endif
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            <!-- 1. Berkas Masuk (Menunggu Verifikasi Dokumen) -->
            <a
                href="{{ route('admin.applications.index', array_merge(request()->query(), ['status' => 'submitted', 'page' => 1])) }}"
                class="p-4 rounded-2xl bg-white border transition shadow-2xs group relative overflow-hidden {{ request('status') === 'submitted' ? 'border-blue-500 ring-2 ring-blue-100 bg-blue-50/20 shadow-md' : 'border-slate-200/90 hover:border-blue-300' }}"
            >
                <div class="flex items-center justify-between text-blue-600 mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider">1. Berkas Masuk</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-500 {{ request('status') === 'submitted' ? 'animate-ping' : '' }}"></span>
                </div>
                <div class="text-2xl font-black text-slate-900 group-hover:text-blue-700 transition">{{ number_format($stats['submitted']) }}</div>
                <p class="text-[11px] text-slate-500 mt-1 font-medium leading-tight">Menunggu Verifikasi Dokumen</p>
                <div class="mt-2 text-[10px] font-bold text-blue-600 flex items-center gap-1">
                    <span>Lihat antrean</span>
                    <span>&rarr;</span>
                </div>
            </a>

            <!-- 2. Dalam Tinjauan / Revisi (Menunggu Re-upload Mahasiswa) -->
            <a
                href="{{ route('admin.applications.index', array_merge(request()->query(), ['status' => 'under_review', 'page' => 1])) }}"
                class="p-4 rounded-2xl bg-white border transition shadow-2xs group relative overflow-hidden {{ request('status') === 'under_review' ? 'border-amber-500 ring-2 ring-amber-100 bg-amber-50/20 shadow-md' : 'border-slate-200/90 hover:border-amber-300' }}"
            >
                <div class="flex items-center justify-between text-amber-600 mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider">2. Dalam Tinjauan</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                </div>
                <div class="text-2xl font-black text-slate-900 group-hover:text-amber-700 transition">{{ number_format($stats['under_review']) }}</div>
                <p class="text-[11px] text-slate-500 mt-1 font-medium leading-tight">Perlu Revisi / Sedang Dicek</p>
                <div class="mt-2 text-[10px] font-bold text-amber-600 flex items-center gap-1">
                    <span>Lihat pendaftar</span>
                    <span>&rarr;</span>
                </div>
            </a>

            <!-- 3. Lolos Administrasi (Siap Tahap Wawancara / Ujian) -->
            <a
                href="{{ route('admin.applications.index', array_merge(request()->query(), ['status' => 'interview_scheduled', 'page' => 1])) }}"
                class="p-4 rounded-2xl bg-white border transition shadow-2xs group relative overflow-hidden {{ request('status') === 'interview_scheduled' ? 'border-purple-500 ring-2 ring-purple-100 bg-purple-50/20 shadow-md' : 'border-slate-200/90 hover:border-purple-300' }}"
            >
                <div class="flex items-center justify-between text-purple-600 mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider">3. Lolos Administrasi</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                </div>
                <div class="text-2xl font-black text-slate-900 group-hover:text-purple-700 transition">{{ number_format($stats['interview_scheduled']) }}</div>
                <p class="text-[11px] text-slate-500 mt-1 font-medium leading-tight">Siap Wawancara / Ujian</p>
                <div class="mt-2 text-[10px] font-bold text-purple-600 flex items-center gap-1">
                    <span>Jadwal wawancara</span>
                    <span>&rarr;</span>
                </div>
            </a>

            <!-- 4. Diterima (Accepted - Siap Terbit LoA) -->
            <a
                href="{{ route('admin.applications.index', array_merge(request()->query(), ['status' => 'accepted', 'page' => 1])) }}"
                class="p-4 rounded-2xl bg-white border transition shadow-2xs group relative overflow-hidden {{ request('status') === 'accepted' ? 'border-emerald-500 ring-2 ring-emerald-100 bg-emerald-50/20 shadow-md' : 'border-slate-200/90 hover:border-emerald-300' }}"
            >
                <div class="flex items-center justify-between text-emerald-600 mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider">4. Diterima (Accepted)</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-2xl font-black text-slate-900 group-hover:text-emerald-700 transition">{{ number_format($stats['accepted']) }}</div>
                <p class="text-[11px] text-slate-500 mt-1 font-medium leading-tight">Lolos Seleksi & Terbit LoA</p>
                <div class="mt-2 text-[10px] font-bold text-emerald-600 flex items-center gap-1">
                    <span>Daftar diterima</span>
                    <span>&rarr;</span>
                </div>
            </a>

            <!-- 5. Ditolak (Rejected) -->
            <a
                href="{{ route('admin.applications.index', array_merge(request()->query(), ['status' => 'rejected', 'page' => 1])) }}"
                class="p-4 rounded-2xl bg-white border transition shadow-2xs group relative overflow-hidden {{ request('status') === 'rejected' ? 'border-rose-500 ring-2 ring-rose-100 bg-rose-50/20 shadow-md' : 'border-slate-200/90 hover:border-rose-300' }}"
            >
                <div class="flex items-center justify-between text-rose-600 mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider">5. Ditolak (Rejected)</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                </div>
                <div class="text-2xl font-black text-slate-900 group-hover:text-rose-700 transition">{{ number_format($stats['rejected']) }}</div>
                <p class="text-[11px] text-slate-500 mt-1 font-medium leading-tight">Tidak Memenuhi Syarat</p>
                <div class="mt-2 text-[10px] font-bold text-rose-600 flex items-center gap-1">
                    <span>Daftar ditolak</span>
                    <span>&rarr;</span>
                </div>
            </a>
        </div>
    </div>

    <!-- 3. BAR FILTER & PENCARIAN -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-2xs">
        <form method="GET" action="{{ route('admin.applications.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            @if($currentPeriod)
                <input type="hidden" name="academic_period_id" value="{{ $currentPeriod->id }}">
            @endif

            <!-- Search Box -->
            <div class="sm:col-span-4">
                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pencarian Cepat</label>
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
                    <option value="">Semua Tahapan</option>
                    <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>1. Berkas Masuk</option>
                    <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>2. Dalam Tinjauan</option>
                    <option value="interview_scheduled" {{ request('status') === 'interview_scheduled' ? 'selected' : '' }}>3. Lolos Administrasi</option>
                    <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>4. Diterima (Accepted)</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>5. Ditolak (Rejected)</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft Mahasiswa</option>
                </select>
            </div>

            <!-- Dropdown Filter: Negara Asal Valid -->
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

            <!-- Tombol Terapkan & Reset Filter -->
            <div class="sm:col-span-2 flex items-center gap-2">
                <button
                    type="submit"
                    class="w-full py-2 px-3 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition shadow-2xs text-center cursor-pointer"
                >
                    Terapkan
                </button>

                @if (request()->hasAny(['search', 'status', 'country', 'study_program_id']))
                    <a
                        href="{{ route('admin.applications.index', $currentPeriod ? ['academic_period_id' => $currentPeriod->id] : []) }}"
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

    <!-- 4. TABEL UTAMA OPERASIONAL PENDAFTAR -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80 text-[10px]">
                    <tr>
                        <th class="px-5 py-3.5">No. Reg & Tanggal</th>
                        <th class="px-5 py-3.5">Nama & Foto</th>
                        <th class="px-5 py-3.5">Paspor & Negara Asal</th>
                        <th class="px-5 py-3.5">Pilihan Program Studi</th>
                        <th class="px-5 py-3.5 text-center">Status Kelengkapan Berkas</th>
                        <th class="px-5 py-3.5">Status Seleksi</th>
                        <th class="px-5 py-3.5 text-right">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($applications as $application)
                        @php
                            $verifiedCount = $application->documents->where('is_verified', true)->count();
                            $uploadedCount = $application->documents->count();
                            $hasRejectedDocs = $application->documents->where('verification_status', 'rejected')->count() > 0;
                            $photoDoc = $application->documents->firstWhere('document_type', 'photo');

                            $statusConfig = [
                                'draft' => ['label' => 'Draft', 'badge' => 'bg-slate-100 text-slate-700 border-slate-200'],
                                'submitted' => ['label' => 'Berkas Masuk', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
                                'under_review' => ['label' => 'Dalam Tinjauan', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                'interview_scheduled' => ['label' => 'Lolos Administrasi', 'badge' => 'bg-purple-50 text-purple-700 border-purple-200'],
                                'accepted' => ['label' => 'Diterima (Accepted)', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                'rejected' => ['label' => 'Ditolak (Rejected)', 'badge' => 'bg-rose-50 text-rose-700 border-rose-200'],
                            ];
                            $currStatus = $statusConfig[$application->status] ?? ['label' => strtoupper($application->status), 'badge' => 'bg-slate-100 text-slate-700 border-slate-200'];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <!-- 1. No. Registrasi & Tanggal -->
                            <td class="px-5 py-4 align-top whitespace-nowrap">
                                <span class="font-mono font-bold text-slate-900 block text-xs">{{ $application->application_number }}</span>
                                <span class="text-[11px] text-slate-400 font-medium">
                                    {{ $application->submitted_at ? $application->submitted_at->format('d M Y, H:i') : ($application->created_at ? $application->created_at->format('d M Y, H:i') : '-') }}
                                </span>
                                @if($application->academicPeriod)
                                    <span class="inline-block px-1.5 py-0.2 rounded bg-slate-100 text-slate-600 font-mono text-[9px] mt-1 truncate max-w-[120px]" title="{{ $application->academicPeriod->name }}">
                                        {{ $application->academicPeriod->name }}
                                    </span>
                                @endif
                            </td>

                            <!-- 2. Nama & Foto / Inisial -->
                            <td class="px-5 py-4 align-top">
                                <div class="flex items-center gap-3">
                                    @if ($photoDoc && $photoDoc->file_path)
                                        <img
                                            src="{{ route('documents.view', $photoDoc->id) }}"
                                            alt="{{ $application->full_name }}"
                                            class="w-10 h-10 rounded-full object-cover border border-slate-200 shadow-2xs shrink-0"
                                        />
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-emerald-600 text-white font-black text-xs flex items-center justify-center shrink-0 uppercase shadow-2xs">
                                            {{ substr($application->full_name, 0, 2) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.applications.review', $application->id) }}" class="font-bold text-slate-900 text-xs hover:text-emerald-700 transition block truncate max-w-xs">
                                            {{ $application->full_name }}
                                        </a>
                                        <span class="text-slate-500 text-[11px] block truncate max-w-xs">{{ $application->user?->email }}</span>
                                        <span class="text-slate-400 text-[10px] block mt-0.5">{{ $application->phone_number ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- 3. Paspor & Negara Asal -->
                            <td class="px-5 py-4 align-top">
                                <div class="font-mono font-semibold text-slate-800 text-xs">{{ $application->passport_number ?? 'Belum ada' }}</div>
                                <div class="inline-flex items-center gap-1.5 text-[11px] text-slate-600 font-medium mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ $application->country_of_origin ?? 'Belum dipilih' }}</span>
                                </div>
                            </td>

                            <!-- 4. Pilihan Program Studi -->
                            <td class="px-5 py-4 align-top">
                                <div class="font-bold text-slate-900 text-xs">{{ $application->studyProgram?->name ?? 'Belum Memilih' }}</div>
                                <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 mt-0.5">
                                    {{ $application->degree_level ?? 'Bachelor' }}
                                </span>
                                @if($application->scholarship_scheme && $application->scholarship_scheme !== 'Self-Funded / Regular International')
                                    <span class="block text-[10px] text-emerald-700 font-bold mt-1">
                                        ★ {{ $application->scholarship_scheme }}
                                    </span>
                                @endif
                            </td>

                            <!-- 5. Status Kelengkapan Berkas (10/10 Berkas) -->
                            <td class="px-5 py-4 align-top text-center">
                                <div class="inline-flex items-center gap-1.5 font-bold text-xs {{ $verifiedCount === 10 ? 'text-emerald-700' : 'text-slate-800' }}">
                                    <span>{{ $verifiedCount }} / 10 Lengkap</span>
                                </div>
                                <div class="w-24 h-1.5 bg-slate-100 rounded-full mx-auto mt-1.5 overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, ($verifiedCount / 10) * 100) }}%"></div>
                                </div>
                                @if($hasRejectedDocs)
                                    <span class="inline-block px-1.5 py-0.5 text-[9px] font-bold bg-rose-50 text-rose-700 rounded border border-rose-200 mt-1">
                                        Perlu Revisi
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-400 block mt-0.5">
                                        {{ $uploadedCount }} berkas terunggah
                                    </span>
                                @endif
                            </td>

                            <!-- 6. Status Seleksi -->
                            <td class="px-5 py-4 align-top">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $currStatus['badge'] }}">
                                    {{ $currStatus['label'] }}
                                </span>
                                @if ($application->status === 'accepted')
                                    <span class="block text-[10px] text-emerald-600 font-bold mt-1">
                                        ✓ LoA Terbit
                                    </span>
                                @elseif($application->status === 'interview_scheduled' && $application->interview_date)
                                    <span class="block text-[10px] text-purple-600 font-medium mt-1">
                                        Wawancara: {{ $application->interview_date->format('d M') }}
                                    </span>
                                @endif
                            </td>

                            <!-- 7. Aksi Cepat -->
                            <td class="px-5 py-4 align-top text-right whitespace-nowrap">
                                <a
                                    href="{{ route('admin.applications.review', $application->id) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-2xs group"
                                    title="Tinjau biodata, periksa berkas dan tetapkan keputusan admisi"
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
                                <p class="font-semibold text-slate-700 text-sm">Tidak ada pendaftar pada tahapan atau kriteria ini.</p>
                                <p class="text-xs text-slate-400 mt-0.5">Pilih tahapan lain pada kartu pipeline di atas atau reset filter pencarian.</p>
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
