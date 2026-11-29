@extends('layouts.admin')

@section('title', 'Pelamar Beasiswa: ' . $scholarship->name . ' - Admin')

@section('content')
<div
    x-data="{
        pdfModalOpen: false,
        pdfUrl: '',
        pdfTitle: '',
        rejectModalOpen: false,
        rejectActionUrl: '',
        rejectDocName: '',
        rejectNotes: '',
        openPdf(url, title) {
            this.pdfUrl = url;
            this.pdfTitle = title;
            this.pdfModalOpen = true;
        },
        openReject(actionUrl, docName, currentNotes = '') {
            this.rejectActionUrl = actionUrl;
            this.rejectDocName = docName;
            this.rejectNotes = currentNotes;
            this.rejectModalOpen = true;
        }
    }"
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-12 font-sans"
>
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-2">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700 transition">Admin</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('admin.scholarships.index') }}" class="hover:text-emerald-700 transition">Info Beasiswa</a>
            <span class="text-slate-300">/</span>
            <span class="text-emerald-700 font-bold">Daftar Pelamar</span>
        </div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        {{ $scholarship->name }}
                    </h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-black uppercase tracking-wider {{ $scholarship->coverage_type === 'Full' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-blue-100 text-blue-800 border border-blue-200' }}">
                        {{ $scholarship->coverage_type === 'Full' ? 'FULL COVERAGE' : 'PARTIAL GRANT' }}
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $scholarship->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-300' }}">
                        {{ $scholarship->is_active ? '● Pendaftaran Dibuka' : '● Pendaftaran Ditutup' }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Alur Seleksi Bertahap: <strong>1. Desk Review Dokumen</strong> &rarr; <strong>2. Wawancara & Penilaian</strong> &rarr; <strong>3. Keputusan Final</strong>
                </p>
            </div>

            <a
                href="{{ route('admin.scholarships.index') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 shadow-2xs transition self-start md:self-auto"
            >
                <span>&larr; Kembali ke Kelola Beasiswa</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    <!-- ===================================================================
         1. LOGIKA KARTU PIPELINE ATAS (DYNAMIC COUNTER & FILTER)
         =================================================================== -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3.5 mb-6">
        <!-- TOTAL PELAMAR -->
        <a
            href="{{ route('admin.scholarships.applicants', $scholarship->id) }}"
            class="p-4 rounded-2xl border transition {{ !request('status') ? 'bg-slate-900 text-white border-slate-900 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300' }}"
        >
            <span class="text-[10px] font-bold uppercase tracking-wider block {{ !request('status') ? 'text-slate-300' : 'text-slate-400' }}">Total Pelamar</span>
            <div class="text-2xl font-black mt-1">{{ $stats['total'] }}</div>
            <span class="text-[11px] {{ !request('status') ? 'text-slate-300' : 'text-slate-500' }}">Semua Pendaftar</span>
        </a>

        <!-- DESK REVIEW -->
        <a
            href="{{ route('admin.scholarships.applicants', [$scholarship->id, 'status' => 'desk_review']) }}"
            class="p-4 rounded-2xl border transition {{ in_array(request('status'), ['desk_review', 'submitted']) ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-blue-300' }}"
        >
            <span class="text-[10px] font-bold uppercase tracking-wider block {{ in_array(request('status'), ['desk_review', 'submitted']) ? 'text-blue-100' : 'text-slate-400' }}">Desk Review</span>
            <div class="text-2xl font-black mt-1">{{ $stats['desk_review'] }}</div>
            <span class="text-[11px] {{ in_array(request('status'), ['desk_review', 'submitted']) ? 'text-blue-100' : 'text-slate-500' }}">Verifikasi Berkas</span>
        </a>

        <!-- WAWANCARA -->
        <a
            href="{{ route('admin.scholarships.applicants', [$scholarship->id, 'status' => 'interview']) }}"
            class="p-4 rounded-2xl border transition {{ request('status') === 'interview' ? 'bg-purple-600 text-white border-purple-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-purple-300' }}">
            <span class="text-[10px] font-bold uppercase tracking-wider block {{ request('status') === 'interview' ? 'text-purple-100' : 'text-slate-400' }}">Wawancara</span>
            <div class="text-2xl font-black mt-1">{{ $stats['interview'] }}</div>
            <span class="text-[11px] {{ request('status') === 'interview' ? 'text-purple-100' : 'text-slate-500' }}">Penilaian & Skor</span>
        </a>

        <!-- DITERIMA (AWARDED) -->
        <a
            href="{{ route('admin.scholarships.applicants', [$scholarship->id, 'status' => 'awarded']) }}"
            class="p-4 rounded-2xl border transition {{ request('status') === 'awarded' ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-emerald-300' }}"
        >
            <span class="text-[10px] font-bold uppercase tracking-wider block {{ request('status') === 'awarded' ? 'text-emerald-100' : 'text-slate-400' }}">Diterima (Awarded)</span>
            <div class="text-2xl font-black mt-1">{{ $stats['awarded'] }} / {{ $scholarship->quota }}</div>
            <span class="text-[11px] {{ request('status') === 'awarded' ? 'text-emerald-100' : 'text-slate-500' }}">Lolos Beasiswa</span>
        </a>

        <!-- TIDAK LOLOS -->
        <a
            href="{{ route('admin.scholarships.applicants', [$scholarship->id, 'status' => 'rejected']) }}"
            class="p-4 rounded-2xl border transition {{ request('status') === 'rejected' ? 'bg-rose-600 text-white border-rose-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-rose-300' }}"
        >
            <span class="text-[10px] font-bold uppercase tracking-wider block {{ request('status') === 'rejected' ? 'text-rose-100' : 'text-slate-400' }}">Tidak Lolos</span>
            <div class="text-2xl font-black mt-1">{{ $stats['rejected'] }}</div>
            <span class="text-[11px] {{ request('status') === 'rejected' ? 'text-rose-100' : 'text-slate-500' }}">Ditolak</span>
        </a>
    </div>

    <!-- Applicants List -->
    <div class="space-y-4">
        @forelse ($applicants as $app)
            @php
                $mainApp = $app->application;
                $user = $mainApp?->user;
                $badge = $app->status_badge;
                $totalDocs = $app->documents->count();
                $verifiedDocs = $app->documents->where('status', 'verified')->count();
                $allDocsVerified = $totalDocs > 0 && $verifiedDocs === $totalDocs;
                $remainingQuota = max(0, ($scholarship->quota ?? 0) - ($stats['awarded'] ?? 0));
                $isDeskReview = in_array($app->status, ['submitted', 'under_review']);
                $isInterview = $app->status === 'interview';
                $isFinal = in_array($app->status, ['awarded', 'rejected']);
            @endphp

            <div
                class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6"
                x-data="{ openDecision: false, openReevaluate: false }"
            >
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5">
                    <!-- Biodata Pelamar -->
                    <div class="flex items-start gap-4 flex-1 min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 font-black text-sm flex items-center justify-center shrink-0 border border-emerald-200">
                            {{ strtoupper(substr($mainApp->full_name ?? 'M', 0, 2)) }}
                        </div>
                        <div class="space-y-1 min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-base font-black text-slate-900 truncate">
                                    {{ $mainApp->full_name ?? 'Mahasiswa Pendaftar' }}
                                </h3>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badge['bg'] }}">
                                    {{ $badge['label'] }}
                                </span>
                                <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold uppercase">
                                    Admisi: DITERIMA (ACCEPTED)
                                </span>
                            </div>

                            <div class="flex items-center gap-3 text-xs text-slate-500 flex-wrap">
                                <span><strong>No. Paspor:</strong> {{ $mainApp->passport_number ?? '-' }}</span>
                                <span>&bull;</span>
                                <span><strong>Asal Negara:</strong> {{ $mainApp->country_of_origin ?? '-' }}</span>
                                <span>&bull;</span>
                                <span><strong>Prodi:</strong> {{ $mainApp->studyProgram->name ?? 'Bachelor Degree' }}</span>
                                <span>&bull;</span>
                                <span><strong>Tanggal Diajukan:</strong> {{ $app->created_at->translatedFormat('d M Y H:i') }}</span>
                            </div>

                            @if ($app->score)
                                <div class="pt-1 flex items-center gap-2 text-xs">
                                    <span class="font-bold text-slate-700">Skor Seleksi / Wawancara:</span>
                                    <span class="px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 font-extrabold border border-purple-200">
                                        {{ number_format((float)$app->score, 1) }} / 100
                                    </span>
                                </div>
                            @endif

                            @if ($app->interviewer_notes)
                                <p class="text-xs text-slate-600 bg-slate-50 p-2.5 rounded-xl border border-slate-200 mt-2">
                                    <strong class="text-slate-800">Catatan Penguji / Wawancara:</strong> {{ $app->interviewer_notes }}
                                </p>
                            @endif

                            @if ($app->admin_feedback)
                                <p class="text-xs text-emerald-800 bg-emerald-50/70 p-2.5 rounded-xl border border-emerald-200 mt-2">
                                    <strong class="text-emerald-900">Umpan Balik Mahasiswa:</strong> {{ $app->admin_feedback }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Action Trigger (Disesuaikan dengan Tahapan) -->
                    <div class="flex items-center gap-2 shrink-0">
                        @if ($isDeskReview)
                            <button
                                type="button"
                                @click="openDecision = !openDecision"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 transition shadow-xs flex items-center gap-1.5"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Desk Review Berkas</span>
                                <span class="text-xs transition-transform duration-200" :class="{ 'rotate-180': openDecision }">&darr;</span>
                            </button>
                        @elseif ($isInterview)
                            <button
                                type="button"
                                @click="openDecision = !openDecision"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-purple-600 hover:bg-purple-700 transition shadow-xs flex items-center gap-1.5"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                <span>Nilai Wawancara & Putusan</span>
                                <span class="text-xs transition-transform duration-200" :class="{ 'rotate-180': openDecision }">&darr;</span>
                            </button>
                        @elseif ($app->status === 'awarded')
                            <button
                                type="button"
                                @click="openDecision = !openDecision"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-300 transition shadow-xs flex items-center gap-1.5"
                            >
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Hasil Keputusan (Diterima)</span>
                                <span class="text-xs transition-transform duration-200" :class="{ 'rotate-180': openDecision }">&darr;</span>
                            </button>
                        @else
                            <button
                                type="button"
                                @click="openDecision = !openDecision"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold text-rose-800 bg-rose-50 hover:bg-rose-100 border border-rose-300 transition shadow-xs flex items-center gap-1.5"
                            >
                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Hasil Keputusan (Ditolak)</span>
                                <span class="text-xs transition-transform duration-200" :class="{ 'rotate-180': openDecision }">&darr;</span>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Dokumen Khusus Beasiswa yang Diunggah (Desk Review Area) -->
                <div class="mt-5 pt-4 border-t border-slate-100">
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <span class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                            <span>DOKUMEN KHUSUS BEASISWA</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $allDocsVerified ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                {{ $verifiedDocs }} / {{ $totalDocs }} Valid
                            </span>
                        </span>
                        @if ($totalDocs > 0 && ! $allDocsVerified)
                            <span class="text-[11px] font-semibold text-amber-600">
                                Harap periksa dan verifikasi seluruh dokumen di bawah ini.
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @forelse ($app->documents as $doc)
                            <div class="p-3.5 rounded-xl border {{ $doc->status === 'verified' ? 'border-emerald-200 bg-emerald-50/30' : ($doc->status === 'rejected' ? 'border-rose-200 bg-rose-50/30' : 'border-slate-200 bg-slate-50') }} flex flex-col justify-between gap-3">
                                <div class="space-y-1.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-800 font-black text-[10px] flex items-center justify-center shrink-0 border border-emerald-200">
                                                PDF
                                            </span>
                                            <div class="min-w-0">
                                                <h5 class="text-xs font-bold text-slate-900 truncate" title="{{ $doc->document_name }}">
                                                    {{ $doc->document_name }}
                                                </h5>
                                                <span class="text-[10px] text-slate-400 block">
                                                    {{ $doc->created_at ? $doc->created_at->format('d M Y H:i') : 'Terunggah' }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Badge Status Dokumen -->
                                        @if ($doc->status === 'verified')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200 shrink-0">
                                                Valid &check;
                                            </span>
                                        @elseif ($doc->status === 'rejected')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-800 border border-rose-200 shrink-0">
                                                Revisi &cross;
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200 shrink-0">
                                                Pending
                                            </span>
                                        @endif
                                    </div>

                                    @if ($doc->notes)
                                        <div class="text-[11px] text-rose-700 bg-rose-50 p-2 rounded-lg border border-rose-200">
                                            <strong>Catatan Revisi:</strong> {{ $doc->notes }}
                                        </div>
                                    @endif
                                </div>

                                <!-- 3 Tombol Aksi per Berkas (Lihat, Valid, Revisi) -->
                                <div class="flex items-center gap-1.5 pt-2 border-t border-slate-200/60">
                                    <!-- 1. Pratinjau / Preview PDF -->
                                    <button
                                        type="button"
                                        @click="openPdf('{{ route('admin.scholarships.documents.view', $doc->id) }}', '{{ addslashes($doc->document_name) }}')"
                                        class="flex-1 py-1 px-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold flex items-center justify-center gap-1 transition"
                                        title="Pratinjau Dokumen PDF"
                                    >
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Lihat</span>
                                    </button>

                                    <!-- 2. Valid Button -->
                                    <form method="POST" action="{{ route('admin.scholarships.documents.verify', $doc->id) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="verified">
                                        <button
                                            type="submit"
                                            class="py-1 px-2.5 rounded-lg text-[11px] font-bold transition flex items-center gap-1 {{ $doc->status === 'verified' ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300' }}"
                                            title="Tandai Berkas Valid"
                                        >
                                            <span>&check;</span>
                                            <span>Valid</span>
                                        </button>
                                    </form>

                                    <!-- 3. Tolak / Revisi Button -->
                                    <button
                                        type="button"
                                        @click="openReject('{{ route('admin.scholarships.documents.verify', $doc->id) }}', '{{ addslashes($doc->document_name) }}', '{{ addslashes($doc->notes ?? '') }}')"
                                        class="py-1 px-2.5 rounded-lg text-[11px] font-bold transition flex items-center gap-1 {{ $doc->status === 'rejected' ? 'bg-rose-600 text-white shadow-2xs' : 'bg-rose-50 hover:bg-rose-100 text-rose-800 border border-rose-300' }}"
                                        title="Tolak dan Minta Revisi Berkas"
                                    >
                                        <span>&cross;</span>
                                        <span>Revisi</span>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic col-span-3 py-2">Belum ada dokumen beasiswa yang tersimpan.</p>
                        @endforelse
                    </div>
                </div>

                <!-- ===================================================================
                     2. PEMISAHAN LOGIKA PADA FORM KEPUTUSAN / EVALUASI (BLADE)
                     =================================================================== -->
                <div x-show="openDecision" x-cloak class="mt-5 p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">

                    <!-- =======================================================
                         KONDISI A: JIKA STATUS PELAMAR MASIH 'submitted' (DESK REVIEW)
                         ======================================================= -->
                    @if ($isDeskReview)
                        <div class="flex items-center justify-between flex-wrap gap-2 pb-3 border-b border-slate-200">
                            <div>
                                <h4 class="text-sm font-black uppercase tracking-tight text-blue-900 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                    Tahap 1: Desk Review Dokumen Beasiswa
                                </h4>
                                <p class="text-xs text-slate-500">Mahasiswa: <strong class="text-slate-800">{{ $mainApp->full_name }}</strong></p>
                            </div>
                            <span class="px-2.5 py-1 rounded-xl text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                Status: Menunggu Verifikasi Berkas
                            </span>
                        </div>

                        @if (! $allDocsVerified)
                            <!-- Instruksi jika ada berkas belum valid -->
                            <div class="p-4 rounded-xl border border-amber-200 bg-amber-50/80 text-amber-900">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    <div>
                                        <h5 class="text-xs font-bold text-amber-950 uppercase tracking-wide">
                                            Periksa & Validasi Seluruh Berkas Khusus
                                        </h5>
                                        <p class="text-xs text-amber-800 mt-1">
                                            Periksa dan validasi seluruh dokumen khusus di atas sebelum melanjutkan ke tahap wawancara.
                                            Saat ini baru <strong>{{ $verifiedDocs }} dari {{ $totalDocs }}</strong> berkas yang dinyatakan Valid.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-2">
                                <button type="button" @click="openDecision = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800">
                                    Tutup
                                </button>
                                <button
                                    type="button"
                                    disabled
                                    class="px-5 py-2.5 bg-slate-200 text-slate-400 font-bold text-xs rounded-xl cursor-not-allowed flex items-center gap-1.5"
                                >
                                    <span>⏳ Menunggu Validasi Seluruh Dokumen ({{ $totalDocs - $verifiedDocs }} Berkas Tersisa)</span>
                                </button>
                            </div>
                        @else
                            <!-- Banner Hijau: Seluruh berkas Valid -->
                            <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-900">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <div>
                                        <h5 class="text-xs font-bold text-emerald-950 uppercase tracking-wide">
                                            Seluruh Berkas Persyaratan Telah Terverifikasi Valid
                                        </h5>
                                        <p class="text-xs text-emerald-800 mt-1">
                                            Ke-{{ $totalDocs }} dokumen khusus telah diverifikasi Valid. Pelamar ini memenuhi kualifikasi administrasi dan siap diloloskan ke tahap wawancara komite.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Tunggal yang Jelas: Loloskan ke Tahap Wawancara -->
                            <div class="flex items-center justify-between pt-2">
                                <button type="button" @click="openDecision = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800">
                                    Tutup
                                </button>
                                <form method="POST" action="{{ route('admin.scholarships.applicants.pass-desk-review', $app->id) }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs sm:text-sm rounded-xl transition shadow-md shadow-blue-900/10 flex items-center gap-2"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>&check; Loloskan ke Tahap Wawancara</span>
                                    </button>
                                </form>
                            </div>
                        @endif

                    <!-- =======================================================
                         KONDISI B: JIKA STATUS PELAMAR 'interview' (WAWANCARA & PENILAIAN)
                         ======================================================= -->
                    @elseif ($isInterview)
                        <div class="flex items-center justify-between flex-wrap gap-2 pb-3 border-b border-slate-200">
                            <div>
                                <h4 class="text-sm font-black uppercase tracking-tight text-purple-900 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                                    Tahap 2: Penilaian Wawancara & Keputusan Final
                                </h4>
                                <p class="text-xs text-slate-500">Mahasiswa: <strong class="text-slate-800">{{ $mainApp->full_name }}</strong></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-purple-100 text-purple-800 border border-purple-200">
                                    Tahap Wawancara & Evaluasi
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold {{ $remainingQuota > 0 ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                    Sisa Kuota: {{ $remainingQuota }} Kursi
                                </span>
                            </div>
                        </div>

                        <!-- Form Penilaian Wawancara -->
                        <form method="POST" action="{{ route('admin.scholarships.applicants.interview-score', $app->id) }}" class="space-y-4">
                            @csrf

                            <!-- Skor Wawancara -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Nilai Seleksi / Skor Wawancara (0 - 100) <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="number"
                                    step="0.1"
                                    min="0"
                                    max="100"
                                    name="score"
                                    required
                                    value="{{ old('score', $app->score) }}"
                                    placeholder="Contoh: 88.5"
                                    class="w-full sm:w-1/2 px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white focus:ring-2 focus:ring-purple-500 font-bold text-slate-800"
                                />
                                <span class="text-[11px] text-slate-400 block mt-1">Masukkan skor hasil tes / wawancara komite seleksi (rentang 0.0 sampai 100.0).</span>
                            </div>

                            <!-- Catatan Evaluasi Wawancara -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Catatan Evaluasi / Komite Wawancara (Internal Admin)
                                </label>
                                <textarea
                                    name="interviewer_notes"
                                    rows="2"
                                    placeholder="Catatan penguji mengenai kesiapan akademik, motivasi, dan kecakapan bahasa..."
                                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white focus:ring-2 focus:ring-purple-500"
                                >{{ old('interviewer_notes', $app->interviewer_notes) }}</textarea>
                            </div>

                            <!-- Umpan Balik Mahasiswa -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Umpan Balik Resmi untuk Mahasiswa (Tampil di Dashboard Mahasiswa)
                                </label>
                                <textarea
                                    name="admin_feedback"
                                    rows="2"
                                    placeholder="Pesan resmi yang akan dibaca oleh mahasiswa di portal akun mereka..."
                                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white focus:ring-2 focus:ring-purple-500"
                                >{{ old('admin_feedback', $app->admin_feedback) }}</textarea>
                            </div>

                            <!-- Tombol Aksi Final (Awarded / Rejected) -->
                            <div class="flex items-center justify-between gap-3 pt-3 border-t border-slate-200 flex-wrap">
                                <button type="button" @click="openDecision = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800">
                                    Tutup
                                </button>

                                <div class="flex items-center gap-2 flex-wrap">
                                    <!-- 1. Tombol Merah: Nyatakan Tidak Lolos -->
                                    <button
                                        type="submit"
                                        name="decision"
                                        value="rejected"
                                        onclick="return confirm('Apakah Anda yakin ingin menyatakan pelamar ini Tidak Lolos Beasiswa (Rejected)?')"
                                        class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl transition shadow-xs flex items-center gap-1.5"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>&cross; Nyatakan Tidak Lolos (Rejected)</span>
                                    </button>

                                    <!-- 2. Tombol Hijau: Tetapkan Penerima Beasiswa -->
                                    <button
                                        type="submit"
                                        name="decision"
                                        value="awarded"
                                        {{ $remainingQuota <= 0 ? 'disabled' : '' }}
                                        class="px-5 py-2.5 {{ $remainingQuota > 0 ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs' : 'bg-slate-300 text-slate-500 cursor-not-allowed' }} font-bold text-xs rounded-xl transition flex items-center gap-1.5"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>&check; Tetapkan Penerima Beasiswa (Awarded)</span>
                                    </button>
                                </div>
                            </div>
                        </form>

                    <!-- =======================================================
                         KONDISI C: JIKA STATUS PELAMAR SUDAH 'awarded' / 'rejected'
                         ======================================================= -->
                    @else
                        <div class="flex items-center justify-between flex-wrap gap-2 pb-3 border-b border-slate-200">
                            <div>
                                <h4 class="text-sm font-black uppercase tracking-tight text-slate-900 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ $app->status === 'awarded' ? 'bg-emerald-600' : 'bg-rose-600' }}"></span>
                                    Keputusan Akhir Seleksi Beasiswa
                                </h4>
                                <p class="text-xs text-slate-500">Mahasiswa: <strong class="text-slate-800">{{ $mainApp->full_name }}</strong></p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $app->status === 'awarded' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                {{ $app->status === 'awarded' ? 'DITERIMA BEASISWA (AWARDED)' : 'TIDAK LOLOS (REJECTED)' }}
                            </span>
                        </div>

                        <div class="p-4 rounded-xl {{ $app->status === 'awarded' ? 'bg-emerald-50/70 border border-emerald-200' : 'bg-rose-50/70 border border-rose-200' }} space-y-2">
                            <div class="flex items-center gap-2 text-xs">
                                <span class="font-bold text-slate-700">Skor Akhir Wawancara:</span>
                                <span class="px-2 py-0.5 rounded font-black {{ $app->status === 'awarded' ? 'bg-emerald-100 text-emerald-900' : 'bg-rose-100 text-rose-900' }}">
                                    {{ number_format((float)$app->score, 1) }} / 100
                                </span>
                            </div>
                            @if ($app->interviewer_notes)
                                <div class="text-xs text-slate-700">
                                    <strong>Catatan Komite:</strong> {{ $app->interviewer_notes }}
                                </div>
                            @endif
                            @if ($app->admin_feedback)
                                <div class="text-xs text-slate-700">
                                    <strong>Umpan Balik Mahasiswa:</strong> {{ $app->admin_feedback }}
                                </div>
                            @endif
                        </div>

                        <!-- Toggle Tinjau Ulang / Revisi Keputusan jika diperlukan -->
                        <div class="pt-2">
                            <button
                                type="button"
                                @click="openReevaluate = !openReevaluate"
                                class="text-xs font-bold text-slate-600 hover:text-slate-900 underline flex items-center gap-1"
                            >
                                <span x-text="openReevaluate ? '▲ Sembunyikan Form Penilaian Ulang' : '▼ Tinjau Ulang / Edit Penilaian Pelamar'"></span>
                            </button>

                            <div x-show="openReevaluate" x-cloak class="mt-4 pt-4 border-t border-slate-200">
                                <form method="POST" action="{{ route('admin.scholarships.applicants.interview-score', $app->id) }}" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Perbarui Skor Wawancara (0 - 100) *</label>
                                        <input
                                            type="number"
                                            step="0.1"
                                            min="0"
                                            max="100"
                                            name="score"
                                            required
                                            value="{{ old('score', $app->score) }}"
                                            class="w-full sm:w-1/2 px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white focus:ring-2 focus:ring-purple-500 font-bold"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Perbarui Catatan Penguji</label>
                                        <textarea name="interviewer_notes" rows="2" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white">{{ old('interviewer_notes', $app->interviewer_notes) }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Perbarui Umpan Balik Mahasiswa</label>
                                        <textarea name="admin_feedback" rows="2" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white">{{ old('admin_feedback', $app->admin_feedback) }}</textarea>
                                    </div>
                                    <div class="flex items-center justify-end gap-2 pt-2">
                                        <button
                                            type="submit"
                                            name="decision"
                                            value="rejected"
                                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl"
                                        >
                                            Simpan Sebagai Ditolak
                                        </button>
                                        <button
                                            type="submit"
                                            name="decision"
                                            value="awarded"
                                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl"
                                        >
                                            Simpan Sebagai Diterima (Awarded)
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400 text-xs">
                Belum ada pelamar pada kategori filter ini.
            </div>
        @endforelse
    </div>

    @if ($applicants->hasPages())
        <div class="mt-6">
            {{ $applicants->links() }}
        </div>
    @endif

    <!-- ===================================================================
         MODAL 1: PREVIEW DOKUMEN BEASISWA (PDF VIEWER)
         =================================================================== -->
    <div
        x-show="pdfModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
        @keydown.escape.window="pdfModalOpen = false"
    >
        <div
            @click.away="pdfModalOpen = false"
            class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full flex flex-col overflow-hidden max-h-[92vh] border border-slate-200 animate-in fade-in zoom-in-95 duration-150"
        >
            <!-- Modal Header -->
            <div class="px-5 py-3.5 bg-slate-900 text-white flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-6 h-6 rounded bg-emerald-500/20 text-emerald-400 font-bold text-xs flex items-center justify-center shrink-0">PDF</span>
                    <h3 class="text-sm font-bold truncate text-white" x-text="pdfTitle || 'Pratinjau Dokumen Beasiswa'"></h3>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a
                        :href="pdfUrl"
                        target="_blank"
                        class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-semibold flex items-center gap-1 transition"
                    >
                        <span>Buka di Tab Baru</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    <button
                        type="button"
                        @click="pdfModalOpen = false"
                        class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center transition"
                    >
                        &times;
                    </button>
                </div>
            </div>

            <!-- Modal Body (Iframe) -->
            <div class="p-2 bg-slate-100 flex-1 min-h-[500px]">
                <iframe
                    :src="pdfUrl"
                    class="w-full h-[75vh] rounded-xl border border-slate-200 bg-white"
                ></iframe>
            </div>
        </div>
    </div>

    <!-- ===================================================================
         MODAL 2: CATATAN REVISI / PENOLAKAN DOKUMEN
         =================================================================== -->
    <div
        x-show="rejectModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
        @keydown.escape.window="rejectModalOpen = false"
    >
        <div
            @click.away="rejectModalOpen = false"
            class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-slate-200 animate-in fade-in zoom-in-95 duration-150"
        >
            <div class="flex items-center gap-2.5 mb-4 text-rose-600">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <h3 class="text-base font-bold text-slate-900">Minta Revisi Dokumen</h3>
            </div>

            <p class="text-xs text-slate-600 mb-4">
                Dokumen: <strong class="text-slate-900" x-text="rejectDocName"></strong>. Berikan catatan detail mengenai bagian yang perlu diperbaiki oleh mahasiswa.
            </p>

            <form :action="rejectActionUrl" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="status" value="rejected">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Revisi / Alasan Penolakan <span class="text-rose-500">*</span></label>
                    <textarea
                        name="notes"
                        x-model="rejectNotes"
                        rows="3"
                        required
                        placeholder="Contoh: Surat rekomendasi belum memiliki cap basah kedutaan/sekolah asal atau tanda tangan resmi."
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500 bg-white"
                    ></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button
                        type="button"
                        @click="rejectModalOpen = false"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 transition"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl transition shadow-xs"
                    >
                        Tandai Perlu Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
