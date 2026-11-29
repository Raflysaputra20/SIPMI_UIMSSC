@extends('layouts.app')

@section('title', 'Portal Pendaftar Internasional - UINSSC')

@section('content')
<div class="py-10 bg-slate-100 min-h-[calc(100vh-16rem)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Top Header Card -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 bg-white p-6 sm:p-7 rounded-2xl border border-slate-200/90 shadow-xs">
            <div>
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-0.5 text-xs font-bold text-[#065f46]">
                        <span class="w-2 h-2 rounded-full bg-[#065f46]"></span>
                        Portal Pendaftaran Mahasiswa Asing
                    </span>
                    <span class="text-xs text-slate-400">• Role: Mahasiswa</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Halo, {{ $application->full_name ?? $user->name }}!</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Lengkapi biodata dan unggah 10 dokumen persyaratan resmi untuk proses seleksi beasiswa.</p>
            </div>
            <div class="text-left sm:text-right bg-slate-50 p-3 sm:p-4 rounded-xl border border-slate-200/80">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Nomor Registrasi:</span>
                <span class="font-mono text-base font-black text-[#065f46]">{{ $application->application_number }}</span>
                <div class="mt-1">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold border {{ $application->statusBadgeClass() }}">
                        Status: {{ strtoupper(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>
            </div>
        </div>

        @include('components.alert')

        <!-- LoA Download Banner (If Accepted) -->
        @if ($application->status === 'accepted')
            <div class="mb-8 p-6 rounded-2xl bg-gradient-to-r from-emerald-800 to-teal-900 text-white shadow-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-white text-emerald-900 mb-2">🎉 Selamat! Anda Dinyatakan Lolos Seleksi</span>
                    <h3 class="text-xl font-bold">Letter of Acceptance (LoA) Resmi Siap Diunduh</h3>
                    <p class="text-xs text-emerald-100 mt-1">Gunakan Surat Penerimaan resmi ini untuk pengurusan Visa Pelajar (Study Permit / e-Visa) ke Indonesia.</p>
                </div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    @if ($application->canDownloadLoa())
                        <a href="{{ route('mahasiswa.download.loa') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl font-bold text-xs uppercase tracking-wider bg-white text-[#065f46] hover:bg-emerald-50 shadow-md transition transform active:scale-95">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh Surat Penerimaan (LoA)</span>
                        </a>
                    @else
                        <span class="inline-block px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-700/60 text-emerald-200">
                            Menunggu upload file LoA dari Admin KUI
                        </span>
                    @endif
                    <a href="{{ route('student.scholarships.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl font-bold text-xs uppercase tracking-wider bg-emerald-500 hover:bg-emerald-400 text-white shadow-md transition transform active:scale-95">
                        <span>Ajukan Beasiswa &rarr;</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Progress Tracker Bar -->
        <div class="bg-white p-6 sm:p-7 rounded-2xl border border-slate-200/90 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Kemajuan Berkas Pendaftaran Anda</h2>
                    <p class="text-xs text-slate-500">Unggah ke-10 dokumen persyaratan untuk mempercepat proses review dan seleksi.</p>
                </div>
                <div class="text-sm font-bold text-[#065f46]">
                    {{ $totalUploaded }} dari {{ $totalRequired }} Dokumen Diunggah ({{ $totalApproved }} Terverifikasi)
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden mb-6">
                <div
                    class="h-full bg-gradient-to-r from-[#065f46] to-emerald-500 rounded-full transition-all duration-500"
                    style="width: {{ $application->progressPercentage() }}%"
                ></div>
            </div>

            <!-- Stepper Stages -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50/60">
                    <span class="block text-emerald-800 font-bold">1. Registrasi Akun</span>
                    <span class="text-[11px] text-emerald-600">✓ Selesai</span>
                </div>
                <div class="p-3 rounded-xl border {{ !empty($application->passport_number) ? 'border-emerald-200 bg-emerald-50/60' : 'border-amber-200 bg-amber-50/60' }}">
                    <span class="block {{ !empty($application->passport_number) ? 'text-emerald-800 font-bold' : 'text-amber-800 font-bold' }}">2. Biodata & Prodi</span>
                    <span class="text-[11px] {{ !empty($application->passport_number) ? 'text-emerald-600' : 'text-amber-700 font-semibold' }}">
                        {{ !empty($application->passport_number) ? '✓ Selesai' : 'Sedang Dilengkapi' }}
                    </span>
                </div>
                <div class="p-3 rounded-xl border {{ $totalUploaded >= 5 ? 'border-emerald-200 bg-emerald-50/60' : 'border-slate-200 bg-slate-50' }}">
                    <span class="block font-bold {{ $totalUploaded >= 5 ? 'text-emerald-800' : 'text-slate-700' }}">3. Upload 10 Dokumen</span>
                    <span class="text-[11px] text-slate-500">{{ $totalUploaded }}/{{ $totalRequired }} Berkas</span>
                </div>
                <div class="p-3 rounded-xl border {{ in_array($application->status, ['submitted', 'under_review', 'interview_scheduled', 'accepted']) ? 'border-emerald-200 bg-emerald-50/60' : 'border-slate-200 bg-slate-50' }}">
                    <span class="block font-bold text-slate-700">4. Review & Hasil</span>
                    <span class="text-[11px] text-slate-500 uppercase">{{ $application->status }}</span>
                </div>
            </div>
        </div>

        <!-- 3 Quick Action Portal Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Biodata Card -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-[#1E427B] flex items-center justify-center font-bold mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Biodata Diri & Pilihan Program</h3>
                    <p class="text-xs text-slate-500 mb-4 leading-relaxed">
                        Data paspor, negara asal, nomor telepon kontak, jenjang studi, dan program studi yang dipilih.
                    </p>
                    <div class="text-xs text-slate-700 space-y-1 mb-4 pt-3 border-t border-slate-100">
                        <div><span class="text-slate-400">Prodi:</span> <span class="font-bold">{{ $application->studyProgram?->name ?? 'Belum dipilih' }}</span></div>
                        <div><span class="text-slate-400">Paspor:</span> <span class="font-mono font-medium">{{ $application->passport_number ?? '-' }}</span></div>
                    </div>
                </div>
                <a href="{{ route('mahasiswa.profile') }}" class="w-full py-2.5 px-4 rounded-xl text-center font-bold text-xs text-[#1E427B] bg-blue-50 hover:bg-blue-100 transition">
                    Edit Biodata &rarr;
                </a>
            </div>

            <!-- Documents Upload Card -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-[#065f46] flex items-center justify-center font-bold mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Unggah 10 Dokumen Persyaratan</h3>
                    <p class="text-xs text-slate-500 mb-4 leading-relaxed">
                        Ijazah, Paspor, Pas Foto 4x6, Motivation Letter, CV, Surat Rekomendasi, Surat Pernyataan, Surat Sehat, & Sertifikat Bahasa.
                    </p>
                    <div class="text-xs text-slate-700 space-y-1 mb-4 pt-3 border-t border-slate-100">
                        <div><span class="text-slate-400">Status Unggahan:</span> <span class="font-bold text-[#065f46]">{{ $totalUploaded }} / 10 Berkas</span></div>
                        <div><span class="text-slate-400">Terverifikasi:</span> <span class="font-bold text-emerald-600">{{ $totalApproved }} Berkas</span></div>
                    </div>
                </div>
                <a href="{{ route('mahasiswa.documents') }}" class="w-full py-2.5 px-4 rounded-xl text-center font-bold text-xs text-white bg-[#065f46] hover:bg-[#044e3a] transition shadow-xs">
                    Kelola Dokumen Persyaratan &rarr;
                </a>
            </div>

            <!-- Final Submission Status Card -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold mb-4">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Kirim Berkas Pendaftaran</h3>
                    <p class="text-xs text-slate-500 mb-4 leading-relaxed">
                        Setelah biodata dan dokumen diunggah, lakukan finalisasi agar berkas masuk ke meja verifikasi tim KUI UINSSC.
                    </p>
                    <div class="text-xs text-slate-700 space-y-1 mb-4 pt-3 border-t border-slate-100">
                        <div><span class="text-slate-400">Biaya Pendaftaran:</span> <span class="font-bold text-emerald-700">GRATIS (Beasiswa)</span></div>
                        <div><span class="text-slate-400">Catatan Admin:</span> <span>{{ $application->admin_notes ?? 'Tidak ada catatan.' }}</span></div>
                    </div>
                </div>

                @if ($application->status === 'draft')
                    @php
                        $period = $application->academicPeriod ?? $activePeriod;
                        $isClosed = $period && $period->registration_status === 'closed';
                        $isUpcoming = $period && $period->registration_status === 'upcoming';
                    @endphp

                    @if($isClosed)
                        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs mb-3 space-y-1">
                            <div class="font-bold flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <span>Pendaftaran Telah Ditutup</span>
                            </div>
                            <p class="text-[11px] text-rose-700 leading-relaxed">
                                Mohon maaf, pendaftaran mahasiswa internasional untuk periode ini telah resmi ditutup.
                            </p>
                        </div>
                        <button type="button" disabled class="w-full py-2.5 px-4 rounded-xl text-center font-bold text-xs text-slate-400 bg-slate-100 cursor-not-allowed border border-slate-200">
                            Pendaftaran Ditutup
                        </button>
                    @elseif($isUpcoming)
                        <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs mb-3 space-y-1">
                            <div class="font-bold flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Pendaftaran Belum Dibuka</span>
                            </div>
                            <p class="text-[11px] text-blue-700 leading-relaxed">
                                Pendaftaran dibuka pada {{ $period->start_date ? $period->start_date->translatedFormat('d F Y') : '-' }}.
                            </p>
                        </div>
                        <button type="button" disabled class="w-full py-2.5 px-4 rounded-xl text-center font-bold text-xs text-slate-400 bg-slate-100 cursor-not-allowed border border-slate-200">
                            Menunggu Pembukaan (Akan Datang)
                        </button>
                    @else
                        <form method="POST" action="{{ route('mahasiswa.submit') }}">
                            @csrf
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin mengirim berkas pendaftaran ini untuk diverifikasi?');" class="w-full py-2.5 px-4 rounded-xl text-center font-bold text-xs text-white bg-purple-600 hover:bg-purple-700 transition shadow-xs">
                                Kirim Pendaftaran Final &rarr;
                            </button>
                        </form>
                    @endif
                @else
                    <div class="w-full py-2.5 px-4 rounded-xl text-center font-bold text-xs text-slate-600 bg-slate-100 cursor-not-allowed">
                        Telah Dikirim ({{ strtoupper($application->status) }})
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
