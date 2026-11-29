@extends('layouts.admin')

@section('title', 'Review & Verifikasi Dokumen #' . $application->application_number . ' - Seleksi Mahasiswa')

@section('content')
<div
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-12 space-y-6"
    x-data="{
        previewModalOpen: false,
        previewUrl: '',
        previewTitle: '',
        previewIsPdf: false,
        openPreview(url, title, isPdf) {
            this.previewUrl = url;
            this.previewTitle = title;
            this.previewIsPdf = isPdf;
            this.previewModalOpen = true;
        },
        revisionModalOpen: false,
        revisionAction: '',
        revisionDocTitle: '',
        revisionNote: '',
        openRevisionModal(action, title, currentNote) {
            this.revisionAction = action;
            this.revisionDocTitle = title;
            this.revisionNote = currentNote || '';
            this.revisionModalOpen = true;
        },
        interviewModalOpen: false,
        evaluationModalOpen: false,
        acceptModalOpen: false,
        rejectModalOpen: false,
    }"
>

    <!-- 1. BREADCRUMB & HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-2xs">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('admin.applications.index', $application->academic_period_id ? ['academic_period_id' => $application->academic_period_id] : []) }}"
                class="p-2.5 text-slate-500 hover:text-emerald-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition shadow-2xs"
                title="Kembali ke Daftar Seleksi Mahasiswa"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-400 mb-0.5">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('admin.applications.index') }}" class="hover:text-emerald-700 transition">Seleksi Mahasiswa</a>
                    <span>/</span>
                    <span class="text-slate-700 font-semibold font-mono">{{ $application->application_number }}</span>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">{{ $application->full_name }}</h1>
                    @php
                        $statusBadges = [
                            'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                            'submitted' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'under_review' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'action_required' => 'bg-rose-50 text-rose-700 border-rose-200',
                            'passed_document_screening' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                            'interview_scheduled' => 'bg-purple-50 text-purple-700 border-purple-200',
                            'accepted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                        ];
                        $statusLabels = [
                            'draft' => 'DRAFT',
                            'submitted' => 'MENUNGGU VERIFIKASI',
                            'under_review' => 'SEDANG DITINJAU',
                            'action_required' => 'PERLU REVISI BERKAS',
                            'passed_document_screening' => 'LOLOS ADMINISTRASI',
                            'interview_scheduled' => 'WAWANCARA DIJADWALKAN',
                            'accepted' => 'RESMI DITERIMA',
                            'rejected' => 'DITOLAK',
                        ];
                    @endphp
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full border {{ $statusBadges[$application->status] ?? 'bg-slate-100 text-slate-700' }}">
                        {{ $statusLabels[$application->status] ?? strtoupper(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs font-mono font-semibold text-slate-600 bg-slate-50 px-3 py-2 rounded-xl border border-slate-200 shadow-2xs">
                No. Registrasi: <strong class="text-slate-900">{{ $application->application_number }}</strong>
            </span>
            @if ($application->status === 'accepted')
                <a
                    href="{{ route('admin.applications.loa.download', $application->id) }}"
                    class="px-3.5 py-2 text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl transition shadow-2xs inline-flex items-center gap-1.5"
                    title="Unduh Letter of Acceptance Resmi (PDF)"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Unduh LoA PDF</span>
                </a>
            @endif
        </div>
    </div>

    <!-- 2. NOTIFIKASI FLASH ALERT -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold">✕</button>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-rose-500 hover:text-rose-700 font-bold">✕</button>
        </div>
    @endif

    <!-- 3. MAIN REVIEW GRID (2 KOLOM: lg:grid-cols-12) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- ======================================================== -->
        <!-- KOLOM KIRI (lg:col-span-4): PROFIL & KEPUTUSAN ADMISI    -->
        <!-- ======================================================== -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Card Profil Pendaftar -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 sm:p-6">
                <div class="flex items-center gap-4 pb-5 border-b border-slate-100">
                    @php
                        $photoDoc = $uploadedDocs['photo'] ?? null;
                    @endphp
                    @if ($photoDoc && $photoDoc->file_path)
                        <img
                            src="{{ route('documents.view', $photoDoc->id) }}"
                            alt="{{ $application->full_name }}"
                            class="w-16 h-20 object-cover rounded-xl border border-slate-200 shadow-2xs cursor-pointer hover:opacity-90 transition shrink-0"
                            @click="openPreview('{{ route('documents.view', $photoDoc->id) }}', 'Pasfoto Resmi: {{ $application->full_name }}', false)"
                            title="Klik untuk melihat pasfoto ukuran penuh"
                        />
                    @else
                        <div class="w-16 h-20 rounded-xl bg-emerald-50 text-emerald-800 font-black flex items-center justify-center border border-emerald-200 text-xl uppercase shadow-2xs shrink-0">
                            {{ substr($application->full_name, 0, 2) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h2 class="text-sm font-bold text-slate-900 leading-snug truncate">{{ $application->full_name }}</h2>
                        <p class="text-xs text-slate-500 truncate">{{ $application->user?->email }}</p>
                        <div class="flex items-center gap-1.5 mt-1.5 flex-wrap">
                            <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-md">
                                {{ $application->country_of_origin ?? 'Negara Asal -' }}
                            </span>
                            @if($application->gender)
                                <span class="px-2 py-0.5 text-[10px] font-medium bg-slate-100 text-slate-700 rounded-md">
                                    {{ ucfirst($application->gender) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="space-y-3 pt-4 text-xs divide-y divide-slate-100">
                    <div class="pt-2 flex justify-between">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Nomor Paspor</span>
                        <span class="font-mono font-bold text-slate-900">{{ $application->passport_number ?? '-' }}</span>
                    </div>

                    <div class="pt-2 flex justify-between">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Tanggal Lahir</span>
                        <span class="font-semibold text-slate-800">
                            {{ $application->date_of_birth ? $application->date_of_birth->translatedFormat('d F Y') : '-' }}
                        </span>
                    </div>

                    <div class="pt-2 flex justify-between">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Kontak WhatsApp</span>
                        <span class="font-semibold text-slate-800">{{ $application->phone_number ?? '-' }}</span>
                    </div>

                    <div class="pt-2 flex justify-between">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Tanggal Submit</span>
                        <span class="font-semibold text-slate-800">
                            {{ $application->submitted_at ? $application->submitted_at->format('d M Y H:i') : ($application->created_at ? $application->created_at->format('d M Y') : '-') }}
                        </span>
                    </div>

                    <div class="pt-2">
                        <span class="text-slate-400 block font-bold uppercase tracking-wider text-[10px] mb-0.5">Program Studi Pilihan</span>
                        <span class="font-bold text-slate-900 block">{{ $application->studyProgram?->name ?? 'Belum Memilih' }}</span>
                        <span class="text-[11px] text-slate-500">Jenjang: {{ $application->degree_level ?? 'Bachelor (S1)' }} &bull; {{ $application->studyProgram?->faculty ?? 'FTIK' }}</span>
                    </div>

                    <div class="pt-2">
                        <span class="text-slate-400 block font-bold uppercase tracking-wider text-[10px] mb-0.5">Gelombang Masuk</span>
                        <span class="font-bold text-slate-800">{{ $period?->name ?? 'Gelombang Berjalan' }}</span>
                    </div>

                    <!-- Skema Pendanaan & Beasiswa -->
                    <div class="pt-2">
                        <span class="text-slate-400 block font-bold uppercase tracking-wider text-[10px] mb-1">Skema Pendanaan & Beasiswa</span>
                        @if($application->scholarship_id && $application->scholarship)
                            <div class="p-2.5 rounded-xl bg-amber-50/70 border border-amber-200">
                                <div class="flex items-center justify-between gap-1 mb-1">
                                    <span class="font-bold text-slate-900 text-xs truncate">{{ $application->scholarship->name }}</span>
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-black {{ $application->scholarship->coverage_type === 'Full' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $application->scholarship->coverage_type }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-[11px] pt-1.5 border-t border-amber-100">
                                    <span class="text-slate-500 font-medium">Status Beasiswa:</span>
                                    @php
                                        $schStatus = $application->scholarship_status ?? 'proposed';
                                        $statusClass = match($schStatus) {
                                            'granted' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                            'rejected' => 'bg-rose-100 text-rose-800 border-rose-300',
                                            'proposed' => 'bg-amber-100 text-amber-800 border-amber-300',
                                            default => 'bg-slate-100 text-slate-700 border-slate-300'
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black border {{ $statusClass }}">
                                        {{ strtoupper($schStatus) }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <span class="font-semibold text-slate-800 block text-xs">
                                {{ $application->scholarship_scheme ?? 'Self-Funded / Private (Biaya Mandiri)' }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Info Kuota Prodi Real-Time -->
                @if ($period && $application->studyProgram)
                    <div class="mt-4 p-3 rounded-xl border {{ $remainingQuota > 0 ? 'bg-emerald-50/50 border-emerald-200' : 'bg-rose-50/50 border-rose-200' }} text-xs">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-[11px] {{ $remainingQuota > 0 ? 'text-emerald-900' : 'text-rose-900' }}">Sisa Kuota Prodi:</span>
                            <span class="font-black font-mono {{ $remainingQuota > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $remainingQuota }} / {{ $programQuota }} Kursi
                            </span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden">
                            @php
                                $fillPercent = $programQuota > 0 ? min(100, ($acceptedCount / $programQuota) * 100) : 0;
                            @endphp
                            <div class="h-full rounded-full {{ $remainingQuota > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}" style="width: {{ $fillPercent }}%"></div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Card Keputusan Admisi (4-Stage Progressive Workflow) -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 sm:p-6 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Alur Seleksi Admisi</h3>
                        <p class="text-[11px] text-slate-400 font-medium">4 Tahapan Seleksi Bertahap</p>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full border {{ $statusBadges[$application->status] ?? 'bg-slate-100 text-slate-700' }}">
                        {{ $statusLabels[$application->status] ?? strtoupper(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>

                <!-- 4-STEP VISUAL PROGRESS STEPPER -->
                <div class="grid grid-cols-4 gap-1.5 pb-2">
                    <!-- Step 1: Berkas -->
                    <div class="text-center">
                        <div class="w-7 h-7 mx-auto rounded-full flex items-center justify-center text-xs font-bold transition {{ $verifiedCount >= $totalRequirements ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-amber-100 text-amber-800 ring-2 ring-amber-400' }}">
                            @if($verifiedCount >= $totalRequirements)
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @else
                                1
                            @endif
                        </div>
                        <span class="text-[9px] font-bold block mt-1 {{ $verifiedCount >= $totalRequirements ? 'text-emerald-700' : 'text-amber-800' }}">1. Berkas</span>
                    </div>

                    <!-- Step 2: Jadwal -->
                    <div class="text-center">
                        <div class="w-7 h-7 mx-auto rounded-full flex items-center justify-center text-xs font-bold transition {{ !empty($application->interview_date) || in_array($application->status, ['interview_scheduled', 'accepted', 'rejected']) ? 'bg-emerald-600 text-white shadow-2xs' : ($verifiedCount >= $totalRequirements ? 'bg-cyan-100 text-cyan-800 ring-2 ring-cyan-400' : 'bg-slate-100 text-slate-400') }}">
                            @if(!empty($application->interview_date) || in_array($application->status, ['accepted', 'rejected']))
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @else
                                2
                            @endif
                        </div>
                        <span class="text-[9px] font-bold block mt-1 {{ !empty($application->interview_date) ? 'text-emerald-700' : ($verifiedCount >= $totalRequirements ? 'text-cyan-800' : 'text-slate-400') }}">2. Jadwal</span>
                    </div>

                    <!-- Step 3: Nilai -->
                    <div class="text-center">
                        <div class="w-7 h-7 mx-auto rounded-full flex items-center justify-center text-xs font-bold transition {{ $hasInterviewEvaluation || in_array($application->status, ['accepted', 'rejected']) ? 'bg-emerald-600 text-white shadow-2xs' : (!empty($application->interview_date) ? 'bg-purple-100 text-purple-800 ring-2 ring-purple-400' : 'bg-slate-100 text-slate-400') }}">
                            @if($hasInterviewEvaluation || in_array($application->status, ['accepted', 'rejected']))
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @else
                                3
                            @endif
                        </div>
                        <span class="text-[9px] font-bold block mt-1 {{ $hasInterviewEvaluation ? 'text-emerald-700' : (!empty($application->interview_date) ? 'text-purple-800' : 'text-slate-400') }}">3. Nilai</span>
                    </div>

                    <!-- Step 4: LoA -->
                    <div class="text-center">
                        <div class="w-7 h-7 mx-auto rounded-full flex items-center justify-center text-xs font-bold transition {{ $application->status === 'accepted' ? 'bg-emerald-600 text-white shadow-2xs' : ($application->status === 'rejected' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-400') }}">
                            @if($application->status === 'accepted')
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @elseif($application->status === 'rejected')
                                ✕
                            @else
                                4
                            @endif
                        </div>
                        <span class="text-[9px] font-bold block mt-1 {{ $application->status === 'accepted' ? 'text-emerald-700 font-extrabold' : ($application->status === 'rejected' ? 'text-rose-700' : 'text-slate-400') }}">4. LoA</span>
                    </div>
                </div>

                <!-- TAMPILAN DINAMIS SESUAI TAHAP -->

                {{-- TAHAP 1: VERIFIKASI 10 BERKAS BELUM LENGKAP --}}
                @if ($verifiedCount < $totalRequirements && !in_array($application->status, ['accepted', 'rejected']))
                    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-1.5">
                        <div class="flex items-center gap-1.5 font-bold">
                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>Tahap 1: Verifikasi Berkas ({{ $verifiedCount }}/{{ $totalRequirements }})</span>
                        </div>
                        <p class="text-[11px] text-amber-800 leading-relaxed">
                            Ke-10 dokumen persyaratan pendaftaran wajib diverifikasi valid terlebih dahulu sebelum dapat menjadwalkan wawancara atau menerbitkan LoA.
                        </p>
                    </div>

                    <div class="space-y-2 pt-1">
                        <button
                            type="button"
                            disabled
                            class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-slate-100 text-slate-400 cursor-not-allowed flex items-center justify-center gap-2 border border-slate-200"
                            title="Lengkapi verifikasi 10 berkas terlebih dahulu"
                        >
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <span>Jadwal Wawancara (Terkunci)</span>
                        </button>

                        <button
                            type="button"
                            @click="rejectModalOpen = true"
                            class="w-full py-2 px-4 rounded-xl text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 transition flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Tolak Pendaftaran</span>
                        </button>
                    </div>

                {{-- TAHAP 2: 10 BERKAS VALID, SIAP MASUK TAHAP WAWANCARA --}}
                @elseif (empty($application->interview_date) && !in_array($application->status, ['accepted', 'rejected']))
                    <div class="p-3.5 rounded-xl bg-cyan-50 border border-cyan-200 text-cyan-950 text-xs space-y-1.5">
                        <div class="flex items-center gap-1.5 font-bold text-cyan-900">
                            <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Tahap 2: Lolos Administrasi (10/10 Berkas Valid)</span>
                        </div>
                        <p class="text-[11px] text-cyan-800 leading-relaxed">
                            Pendaftar memenuhi seluruh persyaratan administrasi. Silakan tentukan jadwal dan tautan wawancara daring untuk melanjutkan seleksi.
                        </p>
                    </div>

                    <div class="space-y-2 pt-1">
                        <button
                            type="button"
                            @click="interviewModalOpen = true"
                            class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white transition flex items-center justify-center gap-2 shadow-xs cursor-pointer active:scale-98"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Jadwalkan Wawancara Daring</span>
                        </button>

                        <button
                            type="button"
                            @click="rejectModalOpen = true"
                            class="w-full py-2 px-4 rounded-xl text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 transition flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Tolak Pendaftaran</span>
                        </button>
                    </div>

                {{-- TAHAP 3: WAWANCARA DIJADWALKAN & PENILAIAN EVALUASI --}}
                @elseif (!empty($application->interview_date) && !in_array($application->status, ['accepted', 'rejected']))
                    <!-- Kartu Rincian Jadwal Wawancara -->
                    <div class="p-3.5 rounded-xl bg-purple-50 border border-purple-200 text-purple-950 text-xs space-y-2">
                        <div class="flex items-center justify-between pb-1.5 border-b border-purple-200/70">
                            <div class="flex items-center gap-1.5 font-bold text-purple-900">
                                <span class="w-2 h-2 rounded-full bg-purple-600 animate-pulse"></span>
                                <span>Wawancara Daring Terjadwal</span>
                            </div>
                            <button
                                type="button"
                                @click="interviewModalOpen = true"
                                class="text-[10px] font-bold text-purple-700 hover:text-purple-900 underline"
                            >
                                Ubah Jadwal
                            </button>
                        </div>

                        <div class="space-y-1 text-[11px] text-purple-900 leading-tight">
                            <div><strong class="text-purple-950">Waktu:</strong> {{ $application->interview_date->translatedFormat('l, d F Y - H:i') }} WIB</div>
                            <div><strong class="text-purple-950">Media:</strong> {{ $application->interview_platform ?? 'Google Meet / Zoom' }}</div>
                            <div><strong class="text-purple-950">Penguji:</strong> {{ $application->interview_interviewer ?? 'Tim Seleksi IOP' }}</div>
                            <div class="pt-1">
                                <strong class="text-purple-950 block mb-0.5">Tautan Meeting:</strong>
                                <a
                                    href="{{ $application->interview_link }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 font-bold text-indigo-700 hover:text-indigo-900 bg-white px-2 py-1 rounded-md border border-purple-200 truncate max-w-full"
                                >
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    <span class="truncate">{{ $application->interview_link }}</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Nilai Wawancara jika sudah diisi -->
                    @if ($hasInterviewEvaluation)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                            <div class="flex items-center justify-between pb-1 border-b border-slate-200">
                                <span class="font-bold text-slate-900">Hasil Evaluasi Wawancara:</span>
                                <button
                                    type="button"
                                    @click="evaluationModalOpen = true"
                                    class="text-[10px] font-bold text-indigo-600 hover:text-indigo-900 underline"
                                >
                                    Perbarui Nilai
                                </button>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-center">
                                <div class="p-2 rounded-lg bg-white border border-slate-200">
                                    <span class="text-[10px] text-slate-500 block">Kemampuan Bahasa</span>
                                    <span class="text-sm font-black text-slate-900">{{ $application->interview_language_score ?? '-' }}/100</span>
                                </div>
                                <div class="p-2 rounded-lg bg-white border border-slate-200">
                                    <span class="text-[10px] text-slate-500 block">Akademik &amp; Motivasi</span>
                                    <span class="text-sm font-black text-slate-900">{{ $application->interview_academic_score ?? '-' }}/100</span>
                                </div>
                            </div>
                            @if ($application->interview_recommendation)
                                <div class="text-[11px] text-slate-700">
                                    <strong>Rekomendasi:</strong>
                                    <span class="font-bold px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] ml-1">
                                        {{ $application->interview_recommendation }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Tombol Aksi Tahap 3 & 4 -->
                    <div class="space-y-2 pt-1">
                        <!-- Tombol Input / Edit Evaluasi Nilai -->
                        <button
                            type="button"
                            @click="evaluationModalOpen = true"
                            class="w-full py-2.5 px-4 rounded-xl text-xs font-bold {{ $hasInterviewEvaluation ? 'bg-white hover:bg-slate-50 text-indigo-700 border border-indigo-200' : 'bg-purple-600 hover:bg-purple-700 text-white shadow-xs' }} transition flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span>{{ $hasInterviewEvaluation ? 'Ubah Nilai & Evaluasi' : 'Input Hasil Nilai Wawancara' }}</span>
                        </button>

                        <!-- Tombol Aksi Final Tahap 4: Aktif setelah wawancara dijadwalkan -->
                        <div class="pt-2 border-t border-slate-100 space-y-2">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block text-center">Keputusan Akhir Admisi</span>

                            <button
                                type="button"
                                @click="acceptModalOpen = true"
                                class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition flex items-center justify-center gap-2 shadow-xs cursor-pointer active:scale-98"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Lulus Wawancara &amp; Terbitkan LoA</span>
                            </button>

                            <button
                                type="button"
                                @click="rejectModalOpen = true"
                                class="w-full py-2 px-4 rounded-xl text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 transition flex items-center justify-center gap-2 cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Tolak Pendaftaran</span>
                            </button>
                        </div>
                    </div>

                {{-- TAHAP 4: KEPUTUSAN FINAL SELESAI (ACCEPTED / REJECTED) --}}
                @elseif ($application->status === 'accepted')
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-950 text-xs space-y-2">
                        <div class="flex items-center gap-2 font-black text-emerald-900 text-sm">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Resmi Diterima (Accepted)</span>
                        </div>
                        <p class="text-[11px] text-emerald-800 leading-relaxed">
                            Pendaftar telah dinyatakan lolos seluruh tahapan seleksi (administrasi &amp; wawancara). Letter of Acceptance resmi telah diterbitkan.
                        </p>
                        @if ($application->loa_number)
                            <div class="p-2 rounded-lg bg-white/90 border border-emerald-200 font-mono text-[11px] text-emerald-900">
                                <strong>No. LoA:</strong> {{ $application->loa_number }}
                            </div>
                        @endif
                    </div>

                    <!-- Tombol Unduh LoA PDF Resmi -->
                    <div class="pt-2">
                        <a
                            href="{{ route('admin.applications.loa.download', $application->id) }}"
                            class="w-full py-3 px-4 rounded-xl text-xs font-black bg-emerald-600 hover:bg-emerald-700 text-white transition flex items-center justify-center gap-2 shadow-md shadow-emerald-600/20 active:scale-98"
                            title="Unduh Letter of Acceptance Resmi (PDF)"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Unduh Surat Keputusan / LoA (PDF)</span>
                        </a>
                    </div>

                @elseif ($application->status === 'rejected')
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-300 text-rose-950 text-xs space-y-2">
                        <div class="flex items-center gap-2 font-black text-rose-900 text-sm">
                            <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Pendaftaran Ditolak</span>
                        </div>
                        <p class="text-[11px] text-rose-800 leading-relaxed">
                            Pendaftar tidak lolos tahapan seleksi admisi mahasiswa internasional.
                        </p>
                        @if ($application->rejection_reason)
                            <div class="p-2.5 rounded-lg bg-white/90 border border-rose-200 text-[11px] text-rose-900">
                                <strong>Alasan Penolakan:</strong>
                                <p class="mt-0.5">{{ $application->rejection_reason }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($application->admin_notes && $application->status !== 'rejected')
                    <div class="mt-3 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <span class="font-bold text-slate-700 block mb-0.5">Catatan Admisi:</span>
                        <p class="text-slate-600 leading-relaxed text-[11px]">{{ $application->admin_notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Card Keputusan Beasiswa Independen -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Keputusan Beasiswa Mahasiswa</span>
                    </h3>
                    @php
                        $schStatus = $application->scholarship_status ?? 'proposed';
                        $statusClass = match($schStatus) {
                            'granted' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                            'rejected' => 'bg-rose-100 text-rose-800 border-rose-300',
                            'proposed' => 'bg-amber-100 text-amber-800 border-amber-300',
                            default => 'bg-slate-100 text-slate-700 border-slate-300'
                        };
                        $allDocsFullyVerified = ($verifiedCount >= $totalRequirements);
                    @endphp
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black border {{ $statusClass }}">
                        {{ strtoupper($schStatus) }}
                    </span>
                </div>

                @if(! $allDocsFullyVerified)
                    <div class="p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-[11px] leading-relaxed">
                        <strong class="font-bold block text-amber-950 mb-0.5">⚠️ Syarat Keputusan Beasiswa:</strong>
                        Status beasiswa <strong>Granted</strong> baru dapat disetujui jika seluruh berkas admisi dan dokumen khusus beasiswa telah berstatus <strong>Valid (Verified)</strong>.
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.applications.scholarship_decision', $application->id) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Skema Beasiswa Pilihan</label>
                        <select name="scholarship_id" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-amber-500 bg-white">
                            <option value="">-- Tanpa Beasiswa (Self-Funded / Private) --</option>
                            @foreach($scholarships as $sch)
                                <option value="{{ $sch->id }}" {{ (int) old('scholarship_id', $application->scholarship_id) === $sch->id ? 'selected' : '' }}>
                                    {{ $sch->name }} ({{ $sch->coverage_type }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Keputusan Status Beasiswa</label>
                        <select name="scholarship_status" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-amber-500 bg-white font-semibold">
                            <option value="none" {{ ($application->scholarship_status ?? '') === 'none' ? 'selected' : '' }}>None (Biaya Mandiri / Non-Beasiswa)</option>
                            <option value="proposed" {{ ($application->scholarship_status ?? '') === 'proposed' ? 'selected' : '' }}>Proposed (Sedang Diajukan / Review)</option>
                            <option value="granted" {{ ($application->scholarship_status ?? '') === 'granted' ? 'selected' : '' }}>Granted (Lolos & Diberikan Beasiswa)</option>
                            <option value="rejected" {{ ($application->scholarship_status ?? '') === 'rejected' ? 'selected' : '' }}>Rejected (Pengajuan Beasiswa Ditolak)</option>
                        </select>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-2.5 px-3 bg-amber-600 hover:bg-amber-700 active:bg-amber-800 text-white rounded-xl text-xs font-bold transition shadow-xs flex items-center justify-center gap-1.5"
                    >
                        <span>Simpan Keputusan Beasiswa</span>
                        <span>&rarr;</span>
                    </button>
                </form>
            </div>

        </div>

        <!-- ======================================================== -->
        <!-- KOLOM KANAN (lg:col-span-8): VERIFIKASI 10 DOKUMEN       -->
        <!-- ======================================================== -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Card Header & Progress Bar Dokumen -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Verifikasi 10 Dokumen Persyaratan</h2>
                        <p class="text-xs text-slate-500">Periksa keabsahan berkas calon mahasiswa internasional satu per satu.</p>
                    </div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        @if ($uploadedDocs->isNotEmpty() && $verifiedCount < $uploadedDocs->count())
                            <form method="POST" action="{{ route('admin.applications.verify.all', $application->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui dan memverifikasi seluruh berkas yang telah diunggah oleh pendaftar ini sekaligus?');">
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition active:scale-95 cursor-pointer"
                                    title="Setujui seluruh berkas yang telah diunggah sekaligus"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Setujui Semua Berkas</span>
                                </button>
                            </form>
                        @elseif ($uploadedDocs->isNotEmpty() && $verifiedCount === $uploadedDocs->count())
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Semua Berkas Terverifikasi</span>
                            </span>
                        @endif

                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold {{ $verifiedCount === $totalRequirements ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                            <span class="w-2 h-2 rounded-full {{ $verifiedCount === $totalRequirements ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            {{ $verifiedCount }} dari {{ $totalRequirements }} Berkas Terverifikasi
                        </span>
                    </div>
                </div>

                <!-- Progress Bar Emerald -->
                <div class="space-y-1.5">
                    @php
                        $docPercent = $totalRequirements > 0 ? round(($verifiedCount / $totalRequirements) * 100) : 0;
                    @endphp
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden border border-slate-200">
                        <div
                            class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full transition-all duration-300"
                            style="width: {{ $docPercent }}%"
                        ></div>
                    </div>
                    <div class="flex justify-between text-[11px] font-medium text-slate-500">
                        <span>Kelengkapan Dokumen</span>
                        <span class="font-bold text-slate-800">{{ $docPercent }}%</span>
                    </div>
                </div>
            </div>

            @php
                $stdRequiredDocs = collect($requiredDocs)->reject(fn($v, $k) => str_starts_with($k, 'scholarship_'));
                $schRequiredDocs = collect($requiredDocs)->filter(fn($v, $k) => str_starts_with($k, 'scholarship_'));
            @endphp

            <!-- SECTION 1: DOKUMEN PERSYARATAN ADMISI STANDAR -->
            <div class="space-y-3.5">
                <div class="flex items-center justify-between pb-1">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-700 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">1</span>
                        <span>Dokumen Persyaratan Admisi Standar ({{ $stdRequiredDocs->count() }} Berkas)</span>
                    </h3>
                </div>

                @php $docIndex = 1; @endphp
                @foreach ($stdRequiredDocs as $typeCode => $typeName)
                    @php
                        $doc = $uploadedDocs[$typeCode] ?? null;
                        $hasDoc = $doc && $doc->file_path;
                        $isVerified = $hasDoc && ($doc->is_verified || in_array($doc->verification_status, ['approved', 'verified']));
                        $isRejected = $hasDoc && $doc->verification_status === 'rejected';
                        $isPending = $hasDoc && ! $isVerified && ! $isRejected;
                        $isPdf = $hasDoc && (str_ends_with(strtolower($doc->file_path), '.pdf') || str_ends_with(strtolower($doc->original_name ?? ''), '.pdf'));
                    @endphp

                    <div class="bg-white rounded-2xl border transition-all p-5 shadow-2xs {{ $isVerified ? 'border-emerald-200/90 bg-emerald-50/10' : ($isRejected ? 'border-rose-200 bg-rose-50/20' : 'border-slate-200/90') }}">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <!-- Left: Nomor & Info Dokumen -->
                            <div class="flex items-start gap-3.5 min-w-0">
                                <div class="w-8 h-8 rounded-xl font-bold text-xs flex items-center justify-center shrink-0 {{ $isVerified ? 'bg-emerald-600 text-white shadow-xs' : ($isRejected ? 'bg-rose-100 text-rose-700' : ($hasDoc ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-400')) }}">
                                    {{ $docIndex++ }}
                                </div>
                                <div class="min-w-0 space-y-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="text-xs sm:text-sm font-bold text-slate-900 leading-snug">{{ $typeName }}</h4>
                                        <!-- Badge Status -->
                                        @if ($isVerified)
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 inline-flex items-center gap-1">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                Verified / Valid
                                            </span>
                                        @elseif ($isRejected)
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200 inline-flex items-center gap-1">
                                                <svg class="w-3 h-3 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                Minta Revisi / Ditolak
                                            </span>
                                        @elseif ($hasDoc)
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 inline-flex items-center gap-1">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Pending / Menunggu
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-100 text-slate-500">
                                                Belum Diunggah
                                            </span>
                                        @endif
                                    </div>

                                    @if ($hasDoc)
                                        <div class="flex items-center gap-2 text-[11px] text-slate-500 flex-wrap">
                                            <span class="font-mono text-slate-700 truncate max-w-xs">{{ $doc->original_name ?? basename($doc->file_path) }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $doc->file_size ? number_format($doc->file_size / 1024, 1) . ' KB' : 'PDF/Image' }}</span>
                                            <span>&bull;</span>
                                            <span>Diunggah {{ $doc->updated_at ? $doc->updated_at->format('d M Y H:i') : '-' }}</span>
                                        </div>
                                    @else
                                        <p class="text-[11px] text-slate-400">Pendaftar belum mengunggah dokumen persyaratan ini.</p>
                                    @endif

                                    <!-- Catatan Penolakan / Feedback Admin -->
                                    @if ($isRejected && $doc->admin_note)
                                        <div class="mt-2 p-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                                            <strong class="block font-semibold text-[11px] text-rose-900">Alasan Penolakan / Catatan Revisi:</strong>
                                            <span class="text-[11px]">{{ $doc->admin_note }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Right: Tombol Pratinjau & Aksi Verifikasi -->
                            @if ($hasDoc)
                                <div class="flex items-center gap-1.5 shrink-0 self-end sm:self-center">
                                    <!-- Tombol Pratinjau Cepat -->
                                    <button
                                        type="button"
                                        @click="openPreview('{{ route('documents.view', $doc->id) }}', '{{ addslashes($typeName) }}', {{ $isPdf ? 'true' : 'false' }})"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 hover:text-emerald-700 transition shadow-2xs inline-flex items-center gap-1 cursor-pointer"
                                        title="Buka pratinjau dokumen"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <span>Lihat</span>
                                    </button>

                                    <!-- Tombol Setujui (Approve / Verify) -->
                                    <form method="POST" action="{{ route('admin.applications.verify.document', [$application->id, $doc->id]) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="approved">
                                        <input type="hidden" name="verification_status" value="approved">
                                        <button
                                            type="submit"
                                            class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition shadow-2xs inline-flex items-center gap-1 cursor-pointer {{ $isVerified ? 'bg-emerald-100 text-emerald-800 border border-emerald-300 hover:bg-emerald-200' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}"
                                            title="Verifikasi dokumen ini sah"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span>{{ $isVerified ? 'Valid ✓' : 'Setujui' }}</span>
                                        </button>
                                    </form>

                                    <!-- Tombol Minta Revisi / Tolak -->
                                    <button
                                        type="button"
                                        @click="openRevisionModal('{{ route('admin.applications.verify.document', [$application->id, $doc->id]) }}', '{{ addslashes($typeName) }}', '{{ addslashes($doc->admin_note ?? '') }}')"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition shadow-2xs inline-flex items-center gap-1 cursor-pointer {{ $isRejected ? 'bg-rose-100 text-rose-800 border border-rose-300' : 'bg-white border border-rose-200 text-rose-700 hover:bg-rose-50' }}"
                                        title="Minta mahasiswa mengunggah ulang dokumen"
                                    >
                                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        <span>{{ $isRejected ? 'Revisi ✕' : 'Tolak' }}</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- SECTION 2: DOKUMEN PERSYARATAN KHUSUS BEASISWA -->
            @if($schRequiredDocs->isNotEmpty() || ($application->scholarship_id && $application->scholarship))
                <div class="space-y-3.5 pt-4">
                    <div class="flex items-center justify-between pb-1 border-t border-amber-200 pt-5">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-amber-200 text-amber-900 flex items-center justify-center font-bold text-xs">2</span>
                            <div>
                                <h3 class="text-xs font-black uppercase tracking-wider text-amber-950">
                                    Dokumen Persyaratan Khusus Beasiswa
                                </h3>
                                <p class="text-[11px] text-amber-800">Skema: {{ $application->scholarship->name ?? 'Beasiswa Terpilih' }}</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 border border-amber-300">
                            {{ $schRequiredDocs->count() }} Berkas Khusus
                        </span>
                    </div>

                    @php $schDocIndex = 1; @endphp
                    @forelse ($schRequiredDocs as $typeCode => $typeName)
                        @php
                            $doc = $uploadedDocs[$typeCode] ?? null;
                            $hasDoc = $doc && $doc->file_path;
                            $isVerified = $hasDoc && ($doc->is_verified || in_array($doc->verification_status, ['approved', 'verified']));
                            $isRejected = $hasDoc && $doc->verification_status === 'rejected';
                            $isPending = $hasDoc && ! $isVerified && ! $isRejected;
                            $isPdf = $hasDoc && (str_ends_with(strtolower($doc->file_path), '.pdf') || str_ends_with(strtolower($doc->original_name ?? ''), '.pdf'));
                        @endphp

                        <div class="bg-white rounded-2xl border transition-all p-5 shadow-2xs {{ $isVerified ? 'border-emerald-200/90 bg-emerald-50/10' : ($isRejected ? 'border-rose-200 bg-rose-50/20' : 'border-amber-200/90') }}">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <!-- Left: Nomor & Info Dokumen -->
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <div class="w-8 h-8 rounded-xl font-bold text-xs flex items-center justify-center shrink-0 {{ $isVerified ? 'bg-emerald-600 text-white shadow-xs' : ($isRejected ? 'bg-rose-100 text-rose-700' : ($hasDoc ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-400')) }}">
                                        {{ $schDocIndex++ }}
                                    </div>
                                    <div class="min-w-0 space-y-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h4 class="text-xs sm:text-sm font-bold text-slate-900 leading-snug">{{ $typeName }}</h4>
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                                Khusus Beasiswa (PDF)
                                            </span>
                                            <!-- Badge Status -->
                                            @if ($isVerified)
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 inline-flex items-center gap-1">
                                                    <svg class="w-3 h-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                    Verified / Valid
                                                </span>
                                            @elseif ($isRejected)
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200 inline-flex items-center gap-1">
                                                    <svg class="w-3 h-3 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    Minta Revisi / Ditolak
                                                </span>
                                            @elseif ($hasDoc)
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 inline-flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                    Pending / Menunggu
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-100 text-slate-500">
                                                    Belum Diunggah
                                                </span>
                                            @endif
                                        </div>

                                        @if ($hasDoc)
                                            <div class="flex items-center gap-2 text-[11px] text-slate-500 flex-wrap">
                                                <span class="font-mono text-slate-700 truncate max-w-xs">{{ $doc->original_name ?? basename($doc->file_path) }}</span>
                                                <span>&bull;</span>
                                                <span>{{ $doc->file_size ? number_format($doc->file_size / 1024, 1) . ' KB' : 'PDF' }}</span>
                                                <span>&bull;</span>
                                                <span>Diunggah {{ $doc->updated_at ? $doc->updated_at->format('d M Y H:i') : '-' }}</span>
                                            </div>
                                        @else
                                            <p class="text-[11px] text-slate-400">Pendaftar belum mengunggah berkas khusus beasiswa ini.</p>
                                        @endif

                                        <!-- Catatan Penolakan / Feedback Admin -->
                                        @if ($isRejected && $doc->admin_note)
                                            <div class="mt-2 p-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                                                <strong class="block font-semibold text-[11px] text-rose-900">Alasan Penolakan / Catatan Revisi:</strong>
                                                <span class="text-[11px]">{{ $doc->admin_note }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Right: Tombol Pratinjau & Aksi Verifikasi -->
                                @if ($hasDoc)
                                    <div class="flex items-center gap-1.5 shrink-0 self-end sm:self-center">
                                        <!-- Tombol Pratinjau Cepat -->
                                        <button
                                            type="button"
                                            @click="openPreview('{{ route('documents.view', $doc->id) }}', '{{ addslashes($typeName) }}', {{ $isPdf ? 'true' : 'false' }})"
                                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 hover:text-emerald-700 transition shadow-2xs inline-flex items-center gap-1 cursor-pointer"
                                            title="Buka pratinjau dokumen"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span>Lihat</span>
                                        </button>

                                        <!-- Tombol Setujui (Approve / Verify) -->
                                        <form method="POST" action="{{ route('admin.applications.verify.document', [$application->id, $doc->id]) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <input type="hidden" name="verification_status" value="approved">
                                            <button
                                                type="submit"
                                                class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition shadow-2xs inline-flex items-center gap-1 cursor-pointer {{ $isVerified ? 'bg-emerald-100 text-emerald-800 border border-emerald-300 hover:bg-emerald-200' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}"
                                                title="Verifikasi dokumen ini sah"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                <span>{{ $isVerified ? 'Valid ✓' : 'Setujui' }}</span>
                                            </button>
                                        </form>

                                        <!-- Tombol Minta Revisi / Tolak -->
                                        <button
                                            type="button"
                                            @click="openRevisionModal('{{ route('admin.applications.verify.document', [$application->id, $doc->id]) }}', '{{ addslashes($typeName) }}', '{{ addslashes($doc->admin_note ?? '') }}')"
                                            class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition shadow-2xs inline-flex items-center gap-1 cursor-pointer {{ $isRejected ? 'bg-rose-100 text-rose-800 border border-rose-300' : 'bg-white border border-rose-200 text-rose-700 hover:bg-rose-50' }}"
                                            title="Minta mahasiswa mengunggah ulang dokumen"
                                        >
                                            <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            <span>{{ $isRejected ? 'Revisi ✕' : 'Tolak' }}</span>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center text-xs text-slate-400">
                            Skema beasiswa ini tidak mensyaratkan dokumen khusus tambahan.
                        </div>
                    @endforelse
                </div>
            @endif

        </div>

    </div>

    <!-- ============================================================= -->
    <!-- MODAL 1: PRATINJAU DOKUMEN CEPAT (PDF / GAMBAR)               -->
    <!-- ============================================================= -->
    <div
        x-show="previewModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div
                x-show="previewModalOpen"
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
                @click="previewModalOpen = false"
            ></div>

            <div
                x-show="previewModalOpen"
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                class="inline-block w-full max-w-4xl bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all my-8 relative z-10"
            >
                <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3 class="text-sm font-bold truncate max-w-lg" x-text="previewTitle"></h3>
                    </div>
                    <div class="flex items-center gap-2">
                        <a
                            :href="previewUrl"
                            target="_blank"
                            class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition inline-flex items-center gap-1"
                        >
                            <span>Buka Tab Baru</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                        <button
                            type="button"
                            @click="previewModalOpen = false"
                            class="p-1 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition"
                        >
                            ✕
                        </button>
                    </div>
                </div>

                <div class="p-4 bg-slate-100 flex items-center justify-center min-h-[500px] max-h-[80vh] overflow-auto">
                    <template x-if="previewIsPdf">
                        <iframe :src="previewUrl" class="w-full h-[650px] rounded-xl border border-slate-200 shadow-inner bg-white"></iframe>
                    </template>
                    <template x-if="!previewIsPdf">
                        <img :src="previewUrl" class="max-h-[650px] max-w-full rounded-xl object-contain shadow-md" alt="Dokumen Pratinjau">
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- MODAL 2: MINTA REVISI DOKUMEN (INPUT ALASAN PENOLAKAN)        -->
    <!-- ============================================================= -->
    <div
        x-show="revisionModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <div class="flex items-center justify-center min-h-screen px-4 p-4 text-center">
            <div
                x-show="revisionModalOpen"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
                @click="revisionModalOpen = false"
            ></div>

            <div
                x-show="revisionModalOpen"
                class="inline-block w-full max-w-md bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all my-8 relative z-10 p-6 space-y-4"
            >
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 leading-tight">Minta Revisi Dokumen</h3>
                        <p class="text-xs text-slate-500 mt-0.5" x-text="revisionDocTitle"></p>
                    </div>
                </div>

                <form :action="revisionAction" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="status" value="rejected">
                    <input type="hidden" name="verification_status" value="rejected">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alasan Penolakan / Catatan Revisi <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            name="admin_feedback"
                            x-model="revisionNote"
                            rows="4"
                            required
                            placeholder="Contoh: The passport scan is blurry, please provide a clear high-resolution PDF document."
                            class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 placeholder:text-slate-400"
                        ></textarea>
                        <p class="text-[11px] text-slate-400 mt-1">
                            <strong>Catatan:</strong> Disarankan menuliskan instruksi revisi dalam <strong>Bahasa Inggris</strong> agar pendaftar internasional dapat memahami perbaikan yang diminta. Berkas revisi wajib berformat PDF (maks. 2MB).
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button
                            type="button"
                            @click="revisionModalOpen = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl transition shadow-xs"
                        >
                            Kirim Instruksi Revisi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- MODAL: PENJADWALAN WAWANCARA DARING (INTERVIEW SCHEDULING)    -->
    <!-- ============================================================= -->
    <div
        x-show="interviewModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <div class="flex items-center justify-center min-h-screen px-4 p-4 text-center">
            <div
                x-show="interviewModalOpen"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
                @click="interviewModalOpen = false"
            ></div>

            <div
                x-show="interviewModalOpen"
                class="inline-block w-full max-w-lg bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all my-8 relative z-10 p-6 space-y-4"
            >
                <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Jadwalkan Wawancara Daring</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Tetapkan jadwal wawancara untuk {{ $application->full_name }} (#{{ $application->application_number }}).</p>
                    </div>
                </div>

                <form action="{{ route('admin.applications.interview.schedule', $application->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Tanggal & Jam Wawancara -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Tanggal &amp; Waktu (WIB) <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="datetime-local"
                                name="interview_date"
                                required
                                value="{{ $application->interview_date ? $application->interview_date->format('Y-m-d\TH:i') : '' }}"
                                class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            >
                        </div>

                        <!-- Media Platform Wawancara -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Platform Media <span class="text-rose-500">*</span>
                            </label>
                            <select
                                name="interview_platform"
                                required
                                class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 bg-white"
                            >
                                <option value="Google Meet" {{ ($application->interview_platform ?? 'Google Meet') === 'Google Meet' ? 'selected' : '' }}>Google Meet</option>
                                <option value="Zoom Meeting" {{ ($application->interview_platform ?? '') === 'Zoom Meeting' ? 'selected' : '' }}>Zoom Meeting</option>
                                <option value="Microsoft Teams" {{ ($application->interview_platform ?? '') === 'Microsoft Teams' ? 'selected' : '' }}>Microsoft Teams</option>
                                <option value="WhatsApp Video Call" {{ ($application->interview_platform ?? '') === 'WhatsApp Video Call' ? 'selected' : '' }}>WhatsApp Video Call</option>
                                <option value="Other / Webex" {{ ($application->interview_platform ?? '') === 'Other / Webex' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tautan URL Meeting -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Tautan URL Meeting (Meeting Link) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="interview_link"
                            required
                            value="{{ old('interview_link', $application->interview_link) }}"
                            placeholder="Contoh: https://meet.google.com/abc-defg-hij atau https://zoom.us/j/..."
                            class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 placeholder:text-slate-400"
                        >
                    </div>

                    <!-- Nama Pewawancara / Dosen Penguji -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Pewawancara / Tim Penguji <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="interview_interviewer"
                            required
                            value="{{ old('interview_interviewer', $application->interview_interviewer ?? auth()->user()->name) }}"
                            placeholder="Contoh: Dr. H. Ahmad Fauzi, M.Ag. / Tim Seleksi IOP"
                            class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        >
                    </div>

                    <!-- Catatan Tambahan Wawancara -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan Tambahan untuk Mahasiswa (Opsional)
                        </label>
                        <textarea
                            name="interview_notes"
                            rows="2"
                            placeholder="Contoh: Harap hadir 10 menit sebelum jadwal dan siapkan paspor asli untuk verifikasi identitas..."
                            class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 placeholder:text-slate-400"
                        >{{ $application->interview_notes }}</textarea>
                    </div>

                    <div class="p-3 bg-indigo-50 rounded-xl text-xs text-indigo-900 space-y-1">
                        <strong class="font-bold block">Sinkronisasi Portal Mahasiswa:</strong>
                        <p class="text-[11px] text-indigo-800 leading-relaxed">
                            Undangan wawancara beserta tautan meeting ini akan otomatis muncul sebagai banner penting pada Dashboard Mandiri Mahasiswa (Full English).
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button
                            type="button"
                            @click="interviewModalOpen = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition shadow-xs"
                        >
                            Simpan &amp; Kirim Undangan Wawancara
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- MODAL: EVALUASI & PENILAIAN WAWANCARA (SCORING & FEEDBACK)   -->
    <!-- ============================================================= -->
    <div
        x-show="evaluationModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <div class="flex items-center justify-center min-h-screen px-4 p-4 text-center">
            <div
                x-show="evaluationModalOpen"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
                @click="evaluationModalOpen = false"
            ></div>

            <div
                x-show="evaluationModalOpen"
                class="inline-block w-full max-w-lg bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all my-8 relative z-10 p-6 space-y-4"
            >
                <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Form Evaluasi &amp; Penilaian Wawancara</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Input hasil asesmen wawancara untuk {{ $application->full_name }}.</p>
                    </div>
                </div>

                <form action="{{ route('admin.applications.interview.evaluation', $application->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nilai Kemampuan Bahasa -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Nilai Bahasa (Skala 0-100) <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="number"
                                name="interview_language_score"
                                min="0"
                                max="100"
                                required
                                value="{{ old('interview_language_score', $application->interview_language_score) }}"
                                placeholder="e.g. 85"
                                class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 font-bold text-slate-900"
                            >
                            <span class="text-[10px] text-slate-400 mt-1 block">Kemampuan Bahasa Inggris / Arab / Indonesia</span>
                        </div>

                        <!-- Nilai Kesiapan Akademik & Motivasi -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Nilai Akademik &amp; Motivasi <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="number"
                                name="interview_academic_score"
                                min="0"
                                max="100"
                                required
                                value="{{ old('interview_academic_score', $application->interview_academic_score) }}"
                                placeholder="e.g. 90"
                                class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 font-bold text-slate-900"
                            >
                            <span class="text-[10px] text-slate-400 mt-1 block">Skala 0-100 (Relevansi &amp; Komitmen Studi)</span>
                        </div>
                    </div>

                    <!-- Rekomendasi Pewawancara -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Rekomendasi Tim Penguji <span class="text-rose-500">*</span>
                        </label>
                        <select
                            name="interview_recommendation"
                            required
                            class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 bg-white font-semibold text-slate-800"
                        >
                            <option value="Sangat Direkomendasikan" {{ ($application->interview_recommendation ?? '') === 'Sangat Direkomendasikan' ? 'selected' : '' }}>Sangat Direkomendasikan (Highly Recommended)</option>
                            <option value="Dipertimbangkan" {{ ($application->interview_recommendation ?? '') === 'Dipertimbangkan' ? 'selected' : '' }}>Dipertimbangkan (Considered / Reserve)</option>
                            <option value="Tidak Direkomendasikan" {{ ($application->interview_recommendation ?? '') === 'Tidak Direkomendasikan' ? 'selected' : '' }}>Tidak Direkomendasikan (Not Recommended)</option>
                        </select>
                    </div>

                    <!-- Catatan Tambahan Penguji -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan Kualitatif Penguji (Opsional)
                        </label>
                        <textarea
                            name="interview_notes"
                            rows="3"
                            placeholder="Catatan kelebihan, potensi riset, atau pertimbangan beasiswa mahasiswa..."
                            class="w-full text-xs p-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 placeholder:text-slate-400"
                        >{{ $application->interview_notes }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button
                            type="button"
                            @click="evaluationModalOpen = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-purple-600 hover:bg-purple-700 rounded-xl transition shadow-xs"
                        >
                            Simpan Hasil Evaluasi Wawancara
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- MODAL 3: LOLOS SELEKSI & TERBITKAN LoA                        -->
    <!-- ============================================================= -->
    <div
        x-show="acceptModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <div class="flex items-center justify-center min-h-screen px-4 p-4 text-center">
            <div
                x-show="acceptModalOpen"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
                @click="acceptModalOpen = false"
            ></div>

            <div
                x-show="acceptModalOpen"
                class="inline-block w-full max-w-lg bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all my-8 relative z-10 p-6 space-y-4"
            >
                <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Lolos Seleksi & Terbitkan LoA</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Konfirmasi penerimaan untuk {{ $application->full_name }} (#{{ $application->application_number }}).</p>
                    </div>
                </div>

                <form action="{{ route('admin.applications.decide', $application->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="decision" value="accepted">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Skema Beasiswa / Finansial</label>
                        <select name="scholarship_scheme" class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 bg-white">
                            <option value="Full International Excellence Scholarship" {{ ($application->scholarship_scheme ?? '') === 'Full International Excellence Scholarship' ? 'selected' : '' }}>Full International Excellence Scholarship (SNGS)</option>
                            <option value="Partial Tuition Waiver" {{ ($application->scholarship_scheme ?? '') === 'Partial Tuition Waiver' ? 'selected' : '' }}>Partial Tuition Waiver Scholarship</option>
                            <option value="Self-Funded / Regular International" {{ ($application->scholarship_scheme ?? '') === 'Self-Funded / Regular International' ? 'selected' : '' }}>Self-Funded / Regular International</option>
                            <option value="Partner Institution Fellowship" {{ ($application->scholarship_scheme ?? '') === 'Partner Institution Fellowship' ? 'selected' : '' }}>Partner Institution Fellowship (MoU)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Catatan Tambahan Keputusan (Opsional)</label>
                        <textarea
                            name="admin_notes"
                            rows="3"
                            placeholder="Catatan selamat atau instruksi lanjutan registrasi ulang..."
                            class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"
                        >{{ $application->admin_notes }}</textarea>
                    </div>

                    <div class="p-3 bg-emerald-50 rounded-xl text-xs text-emerald-900 space-y-1">
                        <strong class="font-bold block">Otomasi Sistem:</strong>
                        <ul class="list-disc list-inside text-[11px] text-emerald-800 space-y-0.5">
                            <li>Letter of Acceptance (LoA) PDF resmi akan di-generate otomatis lengkap dengan QR Code otentikasi.</li>
                            <li>Email pengumuman penerimaan akan dikirim ke <strong>{{ $application->user?->email }}</strong>.</li>
                        </ul>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button
                            type="button"
                            @click="acceptModalOpen = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 rounded-xl transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition shadow-xs"
                        >
                            Terbitkan LoA Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- MODAL 4: TOLAK PENDAFTARAN                                    -->
    <!-- ============================================================= -->
    <div
        x-show="rejectModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <div class="flex items-center justify-center min-h-screen px-4 p-4 text-center">
            <div
                x-show="rejectModalOpen"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
                @click="rejectModalOpen = false"
            ></div>

            <div
                x-show="rejectModalOpen"
                class="inline-block w-full max-w-md bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all my-8 relative z-10 p-6 space-y-4"
            >
                <div class="flex items-start gap-3 pb-3 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Tolak Pendaftaran</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Konfirmasi penolakan untuk {{ $application->full_name }}.</p>
                    </div>
                </div>

                <form action="{{ route('admin.applications.decide', $application->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="decision" value="rejected">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alasan Resmi Penolakan <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            name="rejection_reason"
                            rows="4"
                            required
                            placeholder="Alasan penolakan seleksi admisi, misal: Dokumen persyaratan tidak memenuhi kualifikasi atau kuota terbatas..."
                            class="w-full text-xs p-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500 placeholder:text-slate-400"
                        ></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button
                            type="button"
                            @click="rejectModalOpen = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 rounded-xl transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl transition shadow-xs"
                        >
                            Konfirmasi Penolakan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
