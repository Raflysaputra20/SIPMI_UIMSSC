@extends('layouts.admin')

@section('title', 'Review Berkas #' . $application->application_number . ' - Seleksi Mahasiswa')

@section('content')
<div
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 space-y-6"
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
        openRevisionModal(action, title) {
            this.revisionAction = action;
            this.revisionDocTitle = title;
            this.revisionNote = '';
            this.revisionModalOpen = true;
        }
    }"
>

    <!-- TOP BREADCRUMB & HEADER -->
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
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $application->full_name }}</h1>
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
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full border {{ $statusBadges[$application->status] ?? 'bg-slate-100 text-slate-700' }}">
                        {{ strtoupper(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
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

    <!-- NOTIFIKASI ALERT / PESAN -->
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

    <!-- MAIN TWO COLUMN GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- LEFT COLUMN: BIODATA, SISA KUOTA, KOTAK KEPUTUSAN ADMISI (5 cols) -->
        <div class="lg:col-span-5 space-y-6">

            <!-- 1. Card Biodata Pendaftar -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 sm:p-6">
                <div class="flex items-center gap-4 pb-5 border-b border-slate-100">
                    @php
                        $photoDoc = $uploadedDocs['photo'] ?? null;
                    @endphp
                    @if ($photoDoc && $photoDoc->file_path)
                        <img
                            src="{{ route('documents.view', $photoDoc->id) }}"
                            alt="{{ $application->full_name }}"
                            class="w-16 h-20 object-cover rounded-xl border border-slate-200 shadow-2xs cursor-pointer hover:opacity-90 transition"
                            @click="openPreview('{{ route('documents.view', $photoDoc->id) }}', 'Pasfoto Resmi: {{ $application->full_name }}', false)"
                            title="Klik untuk memperbesar foto"
                        />
                    @else
                        <div class="w-16 h-20 rounded-xl bg-emerald-50 text-emerald-800 font-black flex items-center justify-center border border-emerald-200 text-xl uppercase shadow-2xs">
                            {{ substr($application->full_name, 0, 2) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h2 class="text-sm font-bold text-slate-900 leading-snug">{{ $application->full_name }}</h2>
                        <p class="text-xs text-slate-500 truncate">{{ $application->user?->email }}</p>
                        <div class="flex items-center gap-1.5 mt-1.5 flex-wrap">
                            <span class="px-2 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-md">
                                {{ $application->country_of_origin ?? 'Negara belum diisi' }}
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
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Kontak WhatsApp / Telp</span>
                        <span class="font-semibold text-slate-800">{{ $application->phone_number ?? '-' }}</span>
                    </div>

                    <div class="pt-2">
                        <span class="text-slate-400 block font-bold uppercase tracking-wider text-[10px] mb-0.5">Alamat Lengkap</span>
                        <p class="text-slate-700 font-medium leading-relaxed">{{ $application->address ?? '-' }}</p>
                    </div>

                    <div class="pt-2">
                        <span class="text-slate-400 block font-bold uppercase tracking-wider text-[10px] mb-0.5">Gelombang Pendaftaran</span>
                        <span class="font-bold text-slate-800">{{ $application->academicPeriod?->name ?? 'Belum ditentukan' }}</span>
                    </div>
                </div>
            </div>

            <!-- 2. Informasi Program Studi & Sisa Kuota Real-Time -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 sm:p-6">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Program Studi & Kuota</h3>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">
                        Jenjang {{ $application->degree_level ?? 'Bachelor' }}
                    </span>
                </div>

                <div class="mt-3.5 space-y-3">
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Program Studi Pilihan</span>
                        <span class="font-extrabold text-sm text-slate-900 block mt-0.5">
                            {{ $application->studyProgram?->name ?? 'Belum memilih prodi' }}
                        </span>
                        <span class="text-xs text-slate-500 font-medium">Fakultas: {{ $application->studyProgram?->faculty ?? 'UIN Siber Syekh Nurjati Cirebon' }}</span>
                    </div>

                    <!-- Kuota Progress Box -->
                    <div class="p-3.5 rounded-xl border {{ $remainingQuota > 0 ? 'bg-emerald-50/60 border-emerald-200' : 'bg-rose-50/60 border-rose-200' }}">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-bold {{ $remainingQuota > 0 ? 'text-emerald-900' : 'text-rose-900' }}">
                                Sisa Kuota Gelombang Ini:
                            </span>
                            <span class="font-black font-mono text-sm {{ $remainingQuota > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $remainingQuota }} / {{ $programQuota }} Kursi
                            </span>
                        </div>
                        <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                            @php
                                $fillPercent = $programQuota > 0 ? min(100, ($acceptedCount / $programQuota) * 100) : 0;
                            @endphp
                            <div class="h-full rounded-full transition-all {{ $remainingQuota > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}" style="width: {{ $fillPercent }}%"></div>
                        </div>
                        <div class="flex justify-between items-center text-[10px] text-slate-500 mt-1.5">
                            <span>Terisi: {{ $acceptedCount }} Mahasiswa Diterima</span>
                            @if($remainingQuota === 0 && $programQuota > 0)
                                <span class="font-bold text-rose-600">KUOTA PENUH</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. KOTAK KEPUTUSAN AKHIR ADMISI (SELECTION COMMITTEE DECISION HUB) -->
            <div class="bg-white rounded-2xl border-2 border-emerald-600/30 shadow-sm p-5 sm:p-6">
                <div class="flex items-center gap-2 mb-2 pb-3 border-b border-slate-100">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Kotak Keputusan Admisi</h3>
                        <p class="text-[11px] text-slate-500">Tetapkan status seleksi, skema beasiswa, dan catatan komite.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.applications.update.status', $application->id) }}" class="space-y-4">
                    @csrf

                    <!-- Status Admisi -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Status Seleksi Pendaftar</label>
                        <select
                            name="status"
                            id="admission_status_select"
                            class="w-full px-3 py-2 text-xs font-bold border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white"
                        >
                            <option value="submitted" {{ $application->status === 'submitted' ? 'selected' : '' }}>1. Berkas Masuk (Menunggu Verifikasi)</option>
                            <option value="under_review" {{ $application->status === 'under_review' ? 'selected' : '' }}>2. Dalam Tinjauan / Perlu Revisi</option>
                            <option value="interview_scheduled" {{ $application->status === 'interview_scheduled' ? 'selected' : '' }}>3. Lolos Administrasi (Tahap Wawancara/Ujian)</option>
                            <option value="accepted" {{ $application->status === 'accepted' ? 'selected' : '' }}>4. Lolos Seleksi & Terbitkan LoA (Accepted)</option>
                            <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>5. Tolak Pendaftaran (Rejected)</option>
                        </select>
                    </div>

                    <!-- Skema Beasiswa / Jalur Masuk -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Skema Pendanaan / Beasiswa</label>
                        <select
                            name="scholarship_scheme"
                            class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white"
                        >
                            <option value="Self-Funded / Regular International" {{ ($application->scholarship_scheme ?? '') === 'Self-Funded / Regular International' ? 'selected' : '' }}>Mandiri (Self-Funded International)</option>
                            <option value="Full Scholarship UINSSC" {{ ($application->scholarship_scheme ?? '') === 'Full Scholarship UINSSC' ? 'selected' : '' }}>Beasiswa Penuh (Full Scholarship UINSSC)</option>
                            <option value="Partial Scholarship / Tuition Waiver" {{ ($application->scholarship_scheme ?? '') === 'Partial Scholarship / Tuition Waiver' ? 'selected' : '' }}>Beasiswa Parsial / Potongan UKT</option>
                            <option value="Government / Ministry Fellowship" {{ ($application->scholarship_scheme ?? '') === 'Government / Ministry Fellowship' ? 'selected' : '' }}>Beasiswa Kemenag / Mitra Pemerintah</option>
                        </select>
                    </div>

                    <!-- Jadwal Wawancara (Kondisional jika tahap interview) -->
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Tgl Wawancara</label>
                            <input
                                type="date"
                                name="interview_date"
                                value="{{ $application->interview_date ? $application->interview_date->format('Y-m-d') : '' }}"
                                class="w-full px-2.5 py-1.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                            />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Link Wawancara</label>
                            <input
                                type="text"
                                name="interview_link"
                                value="{{ $application->interview_link }}"
                                placeholder="Zoom / GMeet URL"
                                class="w-full px-2.5 py-1.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                            />
                        </div>
                    </div>

                    <!-- Catatan Komite Seleksi -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Komite Seleksi / Pertimbangan</label>
                        <textarea
                            name="admin_notes"
                            rows="2"
                            placeholder="Catatan hasil rapat komite admisi (contoh: Lolos seleksi wawancara nilai 88. Diberikan fasilitas asrama)."
                            class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 placeholder:text-slate-400"
                        >{{ $application->admin_notes }}</textarea>
                    </div>

                    <!-- Override Quota Checkbox (jika kuota penuh) -->
                    @if(session('quota_full') || $remainingQuota <= 0)
                        <div class="p-3 bg-amber-50 border border-amber-300 rounded-xl text-amber-900 text-xs">
                            <label class="flex items-start gap-2 cursor-pointer font-bold">
                                <input type="checkbox" name="override_quota" value="1" class="mt-0.5 rounded text-emerald-600 focus:ring-emerald-500">
                                <span>Konfirmasi Override Kuota (Setujui pendaftar meskipun kuota prodi periode ini telah penuh).</span>
                            </label>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-2xs text-center cursor-pointer flex items-center justify-center gap-2"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Simpan Keputusan Seleksi</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- 4. Upload Manual Letter of Acceptance (LoA) (Opsional jika ingin menimpa PDF auto-generator) -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 sm:p-6">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Upload Salinan Berstempel (Opsional)</h3>
                </div>
                <p class="text-[11px] text-slate-500 mb-3.5">Secara bawaan sistem sudah otomatis men-generate LoA digital resmi. Jika Anda memiliki hasil scan fisik bertandatangan basah, unggah di sini.</p>

                @if ($application->loa_file_path)
                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl mb-3.5 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-emerald-800 block">File LoA Tersimpan</span>
                            <span class="text-[10px] text-emerald-600 font-mono">{{ basename($application->loa_file_path) }}</span>
                        </div>
                        <button
                            type="button"
                            @click="openPreview('{{ asset('storage/' . $application->loa_file_path) }}', 'Letter of Acceptance Resmi', true)"
                            class="px-2.5 py-1 text-xs font-bold text-emerald-700 bg-white border border-emerald-300 rounded-lg hover:bg-emerald-100 transition shadow-2xs"
                        >
                            Preview PDF
                        </button>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.applications.upload.loa', $application->id) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div>
                        <input
                            type="file"
                            name="loa_file"
                            accept="application/pdf"
                            required
                            class="block w-full text-xs text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer"
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full py-2 px-3 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition shadow-2xs"
                    >
                        Unggah & Update File LoA
                    </button>
                </form>
            </div>

        </div>

        <!-- RIGHT COLUMN: 10 PERSYARATAN DOKUMEN PREVIEW & VERIFIKASI (7 cols) -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-black text-slate-900 tracking-tight">Verifikasi 10 Dokumen Persyaratan</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Periksa keabsahan berkas via preview langsung dan tetapkan status verifikasi.</p>
                    </div>
                    <div class="text-right">
                        @php
                            $approvedDocsCount = $application->documents->where('is_verified', true)->count();
                        @endphp
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200/80">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            {{ $approvedDocsCount }} / {{ count($requiredDocs) }} Disetujui
                        </span>
                    </div>
                </div>

                <!-- LIST 10 DOKUMEN PERSYARATAN -->
                <div class="divide-y divide-slate-100">
                    @foreach ($requiredDocs as $docType => $docName)
                        @php
                            $doc = $uploadedDocs[$docType] ?? null;
                            $reqMeta = isset($requirements) ? $requirements->firstWhere('code', $docType) : null;
                            $fileExt = $doc ? strtolower(pathinfo($doc->file_path, PATHINFO_EXTENSION)) : '';
                            $isPdf = in_array($fileExt, ['pdf']);
                            $isImage = in_array($fileExt, ['jpg', 'jpeg', 'png', 'webp']);
                        @endphp
                        <div class="p-5 hover:bg-slate-50/50 transition">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-xl font-bold flex items-center justify-center shrink-0 text-xs {{ $doc ? ($doc->is_verified ? 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-300' : ($doc->verification_status === 'rejected' ? 'bg-rose-100 text-rose-800 ring-1 ring-rose-300' : 'bg-amber-100 text-amber-800 ring-1 ring-amber-300')) : 'bg-slate-100 text-slate-400' }}">
                                        {{ $loop->iteration }}
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="text-sm font-bold text-slate-900 leading-snug">{{ $docName }}</h3>
                                            @if ($reqMeta && ! $reqMeta->is_mandatory)
                                                <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-blue-50 text-blue-700 border border-blue-200 uppercase">Optional</span>
                                            @else
                                                <span class="text-[10px] font-bold px-1.5 py-0.2 rounded bg-rose-50 text-rose-700 border border-rose-200 uppercase">Wajib</span>
                                            @endif
                                        </div>

                                        @if ($doc)
                                            <div class="mt-1 flex items-center gap-3 text-xs text-slate-500 flex-wrap">
                                                <span class="font-mono text-[11px] text-slate-600 truncate max-w-xs">{{ $doc->original_name ?? basename($doc->file_path) }}</span>
                                                <span class="text-[11px] text-slate-400">• {{ $doc->file_size ? $doc->file_size . ' KB' : '-' }}</span>
                                                <span class="text-[11px] text-slate-400">• Diunggah: {{ $doc->updated_at->format('d M Y, H:i') }}</span>
                                            </div>

                                            @if ($doc->admin_note)
                                                <div class="mt-2 text-xs p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-2">
                                                    <svg class="w-4 h-4 shrink-0 mt-0.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    <div>
                                                        <span class="font-bold">Catatan Revisi:</span> {{ $doc->admin_note }}
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            <p class="text-xs text-slate-400 italic mt-1">Pendaftar belum mengunggah dokumen ini.</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Action Buttons per Dokumen -->
                                <div class="flex items-center gap-1.5 shrink-0 self-end sm:self-start">
                                    @if ($doc)
                                        <!-- Tombol Preview Modal Pop-up (Direct Preview) -->
                                        <button
                                            type="button"
                                            @click="openPreview('{{ route('documents.view', $doc->id) }}', '{{ addslashes($docName) }}', {{ $isPdf ? 'true' : 'false' }})"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 hover:text-emerald-700 hover:border-emerald-300 transition shadow-2xs cursor-pointer"
                                            title="Lihat preview dokumen langsung via modal"
                                        >
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span>Preview</span>
                                        </button>

                                        <!-- Form Verifikasi: Approve -->
                                        @if(!$doc->is_verified)
                                            <form method="POST" action="{{ route('admin.applications.verify.document', [$application->id, $doc->id]) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="verification_status" value="approved">
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition shadow-2xs cursor-pointer"
                                                    title="Setujui keabsahan berkas ini"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    <span>Valid</span>
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-bold text-emerald-800 bg-emerald-100 rounded-xl border border-emerald-300">
                                                ✓ Valid
                                            </span>
                                        @endif

                                        <!-- Tombol Trigger Modal Minta Revisi (Invalid) -->
                                        <button
                                            type="button"
                                            @click="openRevisionModal('{{ route('admin.applications.verify.document', [$application->id, $doc->id]) }}', '{{ addslashes($docName) }}')"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-xl transition shadow-2xs cursor-pointer"
                                            title="Tolak dokumen dan minta revisi dari pendaftar"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            <span>Minta Revisi</span>
                                        </button>
                                    @else
                                        <span class="text-[11px] font-bold text-slate-400 px-3 py-1.5 bg-slate-100 rounded-xl">
                                            Kosong
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL 1: PREVIEW FILE POP-UP LANGSUNG (IMAGE & PDF) -->
    <div
        x-show="previewModalOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto"
        style="display: none;"
    >
        <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs transition-opacity" @click="previewModalOpen = false"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div
                @click.stop
                class="relative bg-white rounded-2xl max-w-4xl w-full shadow-2xl border border-slate-200 overflow-hidden"
            >
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/80">
                    <div>
                        <h3 class="text-sm font-black text-slate-900" x-text="previewTitle"></h3>
                        <p class="text-xs text-slate-500">Pratinjau berkas pendaftar langsung tanpa mengunduh</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a
                            :href="previewUrl"
                            target="_blank"
                            class="px-3 py-1.5 text-xs font-bold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition shadow-2xs"
                        >
                            Buka di Tab Baru ↗
                        </a>
                        <button
                            type="button"
                            @click="previewModalOpen = false"
                            class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200 transition"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body: Image or PDF Iframe -->
                <div class="p-4 bg-slate-950 flex items-center justify-center min-h-[500px]">
                    <template x-if="!previewIsPdf">
                        <img :src="previewUrl" :alt="previewTitle" class="max-h-[75vh] w-auto max-w-full object-contain rounded-lg shadow-lg">
                    </template>
                    <template x-if="previewIsPdf">
                        <iframe :src="previewUrl" class="w-full h-[75vh] rounded-lg border-0 bg-white"></iframe>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: MINTA REVISI DOKUMEN (POPUP CATATAN WAJIB) -->
    <div
        x-show="revisionModalOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto"
        style="display: none;"
    >
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="revisionModalOpen = false"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div
                @click.stop
                class="relative bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden"
            >
                <form :action="revisionAction" method="POST">
                    @csrf
                    <input type="hidden" name="verification_status" value="rejected">

                    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-rose-50/50">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold">
                                !
                            </div>
                            <div>
                                <h3 class="text-sm font-black text-slate-900">Minta Revisi Dokumen</h3>
                                <p class="text-xs text-rose-700 font-medium" x-text="revisionDocTitle"></p>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="revisionModalOpen = false"
                            class="text-slate-400 hover:text-slate-700 p-1 rounded-lg"
                        >
                            ✕
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-amber-900 text-xs">
                            <span class="font-bold">Notifikasi Otomatis:</span> Catatan yang Anda tulis di bawah akan otomatis dikirimkan via email kepada pendaftar (<strong>{{ $application->user?->email }}</strong>) beserta tautan untuk mengunggah ulang dokumen revisi.
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Alasan Penolakan / Petunjuk Revisi <span class="text-rose-600">*</span>
                            </label>
                            <textarea
                                name="admin_note"
                                x-model="revisionNote"
                                required
                                rows="4"
                                placeholder="Contoh: Paspor buram / halaman biodata terpotong, silakan unggah ulang scan paspor berwarna dengan resolusi jelas."
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 placeholder:text-slate-400"
                            ></textarea>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button
                            type="button"
                            @click="revisionModalOpen = false"
                            class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-200/70 rounded-xl transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl transition shadow-2xs"
                        >
                            Kirim Permintaan Revisi & Notifikasi Email
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
