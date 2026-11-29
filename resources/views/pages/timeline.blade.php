@extends('layouts.app')

@section('title', 'Jadwal & Timeline Penerimaan Mahasiswa Asing')

@section('content')
<div class="py-12 lg:py-16 bg-gray-50 min-h-[calc(100vh-16rem)] overflow-x-hidden w-full">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10 text-center max-w-3xl mx-auto">
            <span class="text-[#065f46] font-bold text-xs uppercase tracking-wider bg-emerald-100 px-3 py-1 rounded-full">
                Academic Year 2026/2027
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3 tracking-tight">
                Timeline & Jadwal Penerimaan Mahasiswa Internasional
            </h1>
            <p class="text-sm text-slate-600 mt-2">
                Perhatikan tahapan penting proses seleksi, pengunggahan dokumen persyaratan, dan batas akhir pendaftaran.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start w-full">
            <!-- Timeline Process Card (7 cols) -->
            <div class="lg:col-span-7 w-full bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-xs space-y-8">
                <h2 class="text-base font-extrabold text-[#1e3a5f] uppercase tracking-wider pb-3 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#065f46]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Tahapan Seleksi Gelombang</span>
                </h2>

                <!-- Timeline Item 1 -->
                <div class="flex gap-4 sm:gap-6">
                    <div class="flex flex-col items-center">
                        <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs ring-4 ring-emerald-50">✓</span>
                        <span class="w-0.5 flex-1 bg-slate-200 my-2"></span>
                    </div>
                    <div class="pb-6 flex-1 min-w-0">
                        <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Selesai</span>
                        <h3 class="text-base font-bold text-slate-900 mt-0.5">Pendaftaran Gelombang 1 (Early Bird)</h3>
                        <p class="text-xs text-slate-500 mt-1">1 Januari 2026 – 28 Februari 2026</p>
                        <p class="text-xs text-slate-600 mt-2">Pendaftaran jalur awal untuk program beasiswa penuh Global Excellence Scholarship.</p>
                    </div>
                </div>

                <!-- Timeline Item 2 -->
                <div class="flex gap-4 sm:gap-6">
                    <div class="flex flex-col items-center">
                        <span class="w-8 h-8 rounded-full bg-[#065f46] text-white flex items-center justify-center font-bold text-xs ring-4 ring-emerald-100 animate-pulse">2</span>
                        <span class="w-0.5 flex-1 bg-slate-200 my-2"></span>
                    </div>
                    <div class="pb-6 flex-1 min-w-0">
                        <span class="text-xs font-bold text-[#065f46] uppercase tracking-wider">Sedang Berlangsung</span>
                        <h3 class="text-base font-bold text-slate-900 mt-0.5">Pendaftaran Gelombang 2 (Reguler & Beasiswa)</h3>
                        <p class="text-xs text-slate-500 mt-1">1 Maret 2026 – 31 Mei 2026</p>
                        <p class="text-xs text-slate-600 mt-2">Pendaftaran reguler dan beasiswa untuk seluruh program studi sarjana internasional.</p>
                    </div>
                </div>

                <!-- Timeline Item 3 -->
                <div class="flex gap-4 sm:gap-6">
                    <div class="flex flex-col items-center">
                        <span class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs">3</span>
                        <span class="w-0.5 flex-1 bg-slate-200 my-2"></span>
                    </div>
                    <div class="pb-6 flex-1 min-w-0">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Akan Datang</span>
                        <h3 class="text-base font-bold text-slate-900 mt-0.5">Wawancara Online & Evaluasi Portofolio</h3>
                        <p class="text-xs text-slate-500 mt-1">10 Juni 2026 – 20 Juni 2026</p>
                        <p class="text-xs text-slate-600 mt-2">Sesi wawancara daring untuk calon mahasiswa yang lolos seleksi berkas.</p>
                    </div>
                </div>

                <!-- Timeline Item 4 -->
                <div class="flex gap-4 sm:gap-6">
                    <div class="flex flex-col items-center">
                        <span class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs">4</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Akan Datang</span>
                        <h3 class="text-base font-bold text-slate-900 mt-0.5">Pengumuman & Penerbitan LoA Resmi</h3>
                        <p class="text-xs text-slate-500 mt-1">1 Juli 2026</p>
                        <p class="text-xs text-slate-600 mt-2">Penerbitan surat penerimaan (Letter of Acceptance) untuk proses pengurusan izin tinggal belajar (Study Permit).</p>
                    </div>
                </div>
            </div>

            <!-- Schedule Card (5 cols) with border border-emerald-600 -->
            <div class="lg:col-span-5 w-full space-y-6 lg:sticky lg:top-28">
                <div class="bg-white rounded-2xl border border-emerald-600 overflow-hidden shadow-sm w-full">
                    <div class="bg-gradient-to-r from-[#065f46] to-emerald-800 px-5 py-3.5 text-white flex items-center justify-between w-full">
                        <span class="text-xs font-bold uppercase tracking-wider">Tahapan / Stage</span>
                        <span class="text-xs font-bold uppercase tracking-wider">Jadwal / Status</span>
                    </div>

                    <div class="divide-y divide-emerald-100 w-full text-xs">
                        <div class="p-3.5 flex items-center justify-between gap-3 bg-emerald-50/60">
                            <span class="font-semibold text-[#065f46] min-w-0 flex-1">Registration</span>
                            <span class="px-2.5 py-1 rounded-md font-bold bg-[#065f46] text-white shrink-0">TBA</span>
                        </div>
                        <div class="p-3.5 flex items-center justify-between gap-3 bg-white hover:bg-slate-50">
                            <span class="font-semibold text-slate-800 min-w-0 flex-1">Portfolio and Interview</span>
                            <span class="px-2.5 py-1 rounded-md font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0">TBA</span>
                        </div>
                        <div class="p-3.5 flex items-center justify-between gap-3 bg-white hover:bg-slate-50">
                            <span class="font-semibold text-slate-800 min-w-0 flex-1">Announcement</span>
                            <span class="px-2.5 py-1 rounded-md font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0">TBA</span>
                        </div>
                        <div class="p-3.5 flex items-center justify-between gap-3 bg-white hover:bg-slate-50">
                            <span class="font-semibold text-slate-800 min-w-0 flex-1">Sending & Printing LoA</span>
                            <span class="px-2.5 py-1 rounded-md font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0">TBA</span>
                        </div>
                        <div class="p-3.5 flex items-center justify-between gap-3 bg-white hover:bg-slate-50">
                            <span class="font-semibold text-slate-800 min-w-0 flex-1">Personal Data & Upload</span>
                            <span class="px-2.5 py-1 rounded-md font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0">TBA</span>
                        </div>
                        <div class="p-3.5 flex items-center justify-between gap-3 bg-white hover:bg-slate-50">
                            <span class="font-semibold text-slate-800 min-w-0 flex-1">Language Courses</span>
                            <span class="px-2.5 py-1 rounded-md font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0">TBA</span>
                        </div>
                        <div class="p-3.5 flex items-center justify-between gap-3 bg-white hover:bg-slate-50">
                            <span class="font-semibold text-slate-800 min-w-0 flex-1">Introduction & Orientation (PBAK)</span>
                            <span class="px-2.5 py-1 rounded-md font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0">TBA</span>
                        </div>
                    </div>
                </div>

                <a
                    href="{{ route('register') }}"
                    class="w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl text-base font-bold text-white bg-[#065f46] hover:bg-[#044e3a] active:bg-[#003d33] shadow-md hover:shadow-lg transition text-center"
                >
                    <span>APPLY NOW</span>
                    <span class="text-xl leading-none">&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
