@extends('layouts.admin')

@section('title', 'Dashboard Administrator - PMI UINSSC')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-16">

    <!-- WELCOME BANNER RINGKAS -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-2xs">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800 border border-emerald-200/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    Panel Administrator & CMS
                </span>
                <span class="text-xs text-slate-400">• Role: Admin Utama</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Selamat Datang, {{ Auth::user()->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola data pendaftar mahasiswa internasional, tahapan admisi, kemitraan global, galeri kilas balik, dan pesan masuk.</p>
        </div>

        <div class="flex items-center gap-2">
            <a
                href="{{ route('admin.applications.export') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-emerald-700 hover:border-emerald-300 transition shadow-2xs"
            >
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export CSV</span>
            </a>
            <a
                href="{{ route('admin.applications.index') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition shadow-2xs"
            >
                <span>Kelola Pendaftar &rarr;</span>
            </a>
        </div>
    </div>

    <!-- 5 METRIC CARDS RINGKASAN ADMISI -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5 mb-6">
        <!-- 1. Total Semua Pendaftar -->
        <a href="{{ route('admin.applications.index') }}" class="p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-slate-400 transition shadow-2xs group">
            <div class="flex items-center justify-between text-slate-400 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 group-hover:text-slate-800">Total Pendaftar</span>
                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
            </div>
            <div class="text-2xl font-black text-slate-900">{{ number_format($stats['total']) }}</div>
            <span class="text-[11px] text-slate-500 font-medium mt-1 block">Semua calon mahasiswa</span>
        </a>

        <!-- 2. Baru Masuk (Submitted) -->
        <a href="{{ route('admin.applications.index', ['status' => 'submitted']) }}" class="p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-blue-400 transition shadow-2xs group">
            <div class="flex items-center justify-between text-blue-500 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700">Baru Masuk</span>
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
            </div>
            <div class="text-2xl font-black text-blue-700">{{ number_format($stats['submitted']) }}</div>
            <span class="text-[11px] text-blue-600 font-medium mt-1 block">Status: Submitted</span>
        </a>

        <!-- 3. Dalam Review (Under Review) -->
        <a href="{{ route('admin.applications.index', ['status' => 'under_review']) }}" class="p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-amber-400 transition shadow-2xs group">
            <div class="flex items-center justify-between text-amber-500 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Dalam Review</span>
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            </div>
            <div class="text-2xl font-black text-amber-700">{{ number_format($stats['under_review']) }}</div>
            <span class="text-[11px] text-amber-600 font-medium mt-1 block">Tahap verifikasi berkas</span>
        </a>

        <!-- 4. Diterima (Accepted) -->
        <a href="{{ route('admin.applications.index', ['status' => 'accepted']) }}" class="p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-400 transition shadow-2xs group">
            <div class="flex items-center justify-between text-emerald-500 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Diterima</span>
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            </div>
            <div class="text-2xl font-black text-emerald-700">{{ number_format($stats['accepted']) }}</div>
            <span class="text-[11px] text-emerald-600 font-medium mt-1 block">Lolos seleksi admisi</span>
        </a>

        <!-- 5. Ditolak (Rejected) -->
        <a href="{{ route('admin.applications.index', ['status' => 'rejected']) }}" class="p-4 rounded-2xl bg-white border border-slate-200/90 hover:border-rose-400 transition shadow-2xs group">
            <div class="flex items-center justify-between text-rose-500 mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Ditolak</span>
                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
            </div>
            <div class="text-2xl font-black text-rose-700">{{ number_format($stats['rejected']) }}</div>
            <span class="text-[11px] text-rose-600 font-medium mt-1 block">Tidak memenuhi syarat</span>
        </a>
    </div>

    <!-- CMS OVERVIEW MINI-BAR -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5 mb-6">
        <a href="{{ route('admin.requirements.index') }}" class="p-3.5 bg-white rounded-xl border border-slate-200 hover:border-emerald-400 transition flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Persyaratan</span>
                <span class="text-lg font-black text-slate-800">{{ $stats['total_requirements'] ?? 10 }} Berkas</span>
            </div>
            <span class="text-xs text-slate-400">&rarr;</span>
        </a>

        <a href="{{ route('admin.programs.index') }}" class="p-3.5 bg-white rounded-xl border border-slate-200 hover:border-emerald-300 transition flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Program Studi</span>
                <span class="text-lg font-black text-slate-800">{{ $stats['total_prodi'] }} Prodi</span>
            </div>
            <span class="text-xs text-slate-400">&rarr;</span>
        </a>

        <a href="{{ route('admin.mobility.index') }}" class="p-3.5 bg-white rounded-xl border border-slate-200 hover:border-emerald-300 transition flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Mitra Global</span>
                <span class="text-lg font-black text-slate-800">{{ $stats['total_partners'] }} Mitra</span>
            </div>
            <span class="text-xs text-slate-400">&rarr;</span>
        </a>

        <a href="{{ route('admin.kaleidoscopes.index') }}" class="p-3.5 bg-white rounded-xl border border-slate-200 hover:border-emerald-300 transition flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Kaleidoscope</span>
                <span class="text-lg font-black text-slate-800">{{ $stats['total_kaleidoscopes'] }} Arsip</span>
            </div>
            <span class="text-xs text-slate-400">&rarr;</span>
        </a>

        <a href="{{ route('admin.documents.index') }}" class="p-3.5 bg-white rounded-xl border border-slate-200 hover:border-emerald-300 transition flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Dokumen Unduhan</span>
                <span class="text-lg font-black text-slate-800">{{ $stats['total_documents'] }} File</span>
            </div>
            <span class="text-xs text-slate-400">&rarr;</span>
        </a>

        <a href="{{ route('admin.messages.index') }}" class="p-3.5 bg-white rounded-xl border border-slate-200 hover:border-rose-300 transition flex items-center justify-between {{ $stats['unread_messages'] > 0 ? 'bg-rose-50/50 border-rose-200' : '' }}">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Pesan Tamu Baru</span>
                <span class="text-lg font-black {{ $stats['unread_messages'] > 0 ? 'text-rose-600' : 'text-slate-800' }}">
                    {{ $stats['unread_messages'] }} Pesan
                </span>
            </div>
            <span class="text-xs text-slate-400">&rarr;</span>
        </a>
    </div>

    <!-- GRID DUA KOLOM: PENDAFTAR TERBARU & PESAN MASUK TERBARU -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-6">
        <!-- Kolom Kiri: Tabel Pendaftar Terbaru (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-black text-slate-900 tracking-tight">Pendaftar Terbaru</h3>
                    <p class="text-xs text-slate-500">Berkas pendaftar masuk yang memerlukan review</p>
                </div>
                <a href="{{ route('admin.applications.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 transition">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/80 text-[10px]">
                        <tr>
                            <th class="px-4 py-3">Pendaftar</th>
                            <th class="px-3 py-3">Program Studi</th>
                            <th class="px-3 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($recentApplicants as $applicant)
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
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-900">{{ $applicant->full_name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $applicant->country_of_origin ?? 'Negara -' }} • {{ $applicant->application_number }}</div>
                                </td>
                                <td class="px-3 py-3 text-slate-600">
                                    {{ $applicant->studyProgram?->name ?? '-' }}
                                </td>
                                <td class="px-3 py-3">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $statusBadges[$applicant->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ strtoupper(str_replace('_', ' ', $applicant->status)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.applications.show', $applicant->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 hover:text-emerald-900 transition">
                                        <span>Review &rarr;</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada data pendaftar mahasiswa baru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kolom Kanan: Pesan Masuk Terbaru (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden flex flex-col justify-between">
            <div>
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-black text-slate-900 tracking-tight">Pesan Tamu Terbaru</h3>
                        <p class="text-xs text-slate-500">Pertanyaan masuk dari formulir Contact Us</p>
                    </div>
                    <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 transition">
                        Semua Pesan &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($recentMessages as $msg)
                        <a href="{{ route('admin.messages.show', $msg->id) }}" class="p-4 block hover:bg-slate-50 transition {{ ! $msg->is_read ? 'bg-emerald-50/20' : '' }}">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-bold text-slate-900">{{ $msg->name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $msg->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-xs font-semibold text-emerald-800 line-clamp-1">{{ $msg->subject }}</div>
                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5 font-normal">{{ $msg->message }}</p>
                        </a>
                    @empty
                        <div class="p-8 text-center text-slate-400 text-xs">Belum ada pesan masuk dari pengunjung.</div>
                    @endforelse
                </div>
            </div>

            <div class="p-4 bg-slate-50 border-t border-slate-100 text-center">
                <a href="{{ route('admin.settings.index') }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-700 flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    <span>Buka Pengaturan Kontak & Teks Hero Website</span>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
