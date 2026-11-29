@extends('layouts.admin')

@section('title', 'Manajemen Beasiswa Internasional - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-12 font-sans">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700 transition">Admin</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-500">Data Akademik</span>
                <span class="text-slate-300">/</span>
                <span class="text-emerald-700 font-bold">Beasiswa Internasional</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Manajemen Beasiswa Internasional</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                Kelola skema beasiswa, atur kuota penerima, tetapkan dokumen persyaratan khusus, dan evaluasi pelamar mahasiswa yang telah diterima.
            </p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a
                href="{{ route('public.scholarship') }}"
                target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition shadow-2xs"
            >
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span>Portal Publik (/scholarship)</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- ===================================================================
             PANEL KIRI (lg:col-span-4): FORM TAMBAH SKEMA BEASISWA
             =================================================================== -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sticky top-24">
                <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-black text-xs">+</span>
                            <span>Tambah Skema Beasiswa</span>
                        </h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">Daftarkan skema pendanaan baru untuk mahasiswa.</p>
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.scholarships.store') }}"
                    class="space-y-4"
                    x-data="{
                        items: {{ json_encode(old('required_documents', old('additional_requirements', ['Surat Rekomendasi Kedutaan/Sekolah Asal', 'Bukti Prestasi Internasional', 'Esai Kontribusi']))) }},
                        addItem(val = '') {
                            this.items.push(val);
                        },
                        removeItem(idx) {
                            if (this.items.length > 0) {
                                this.items.splice(idx, 1);
                            }
                        }
                    }"
                >
                    @csrf

                    <!-- Nama Beasiswa -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Skema Beasiswa <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: UINSSC Global Excellence Scholarship"
                            required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition placeholder:text-slate-400"
                        />
                        @error('name')
                            <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tipe Cakupan & Kuota -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Tipe Cakupan <span class="text-rose-500">*</span>
                            </label>
                            <select name="coverage_type" required class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 bg-white">
                                <option value="Full" {{ old('coverage_type') === 'Full' ? 'selected' : '' }}>Full Coverage</option>
                                <option value="Partial" {{ old('coverage_type') === 'Partial' ? 'selected' : '' }}>Partial Grant</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Kuota Kursi <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="number"
                                name="quota"
                                value="{{ old('quota', 10) }}"
                                min="0"
                                required
                                class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"
                            />
                        </div>
                    </div>

                    <!-- Rincian Benefit & Cakupan Beasiswa -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Rincian Benefit & Cakupan <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            name="coverage_details"
                            rows="2"
                            required
                            placeholder="Contoh: Pembebasan 100% uang kuliah (tuition fee), fasilitas asrama mahasiswa internasional..."
                            class="w-full px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 placeholder:text-slate-400"
                        >{{ old('coverage_details', 'Free tuition fee, dormitory accommodation, intensive language training, and visa permit support.') }}</textarea>
                    </div>

                    <!-- Sasaran & Syarat Kelayakan Pendaftar -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Sasaran & Syarat Kelayakan
                        </label>
                        <textarea
                            name="eligibility"
                            rows="2"
                            placeholder="Contoh: Mahasiswa internasional lulusan SMA/sederajat dengan IPK minimal 3.50..."
                            class="w-full px-3.5 py-2 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 placeholder:text-slate-400"
                        >{{ old('eligibility', 'International students with proven academic merit, minimum GPA 3.50 or equivalent, and active English proficiency.') }}</textarea>
                    </div>

                    <!-- Dynamic Repeater: Dokumen Persyaratan Khusus Beasiswa -->
                    <div class="pt-2 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Dokumen Khusus Beasiswa
                            </label>
                            <button
                                type="button"
                                @click="addItem()"
                                class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-800 hover:text-emerald-950 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1 rounded-lg border border-emerald-300 transition"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>Tambah Berkas</span>
                            </button>
                        </div>

                        <!-- Repeater List -->
                        <div class="space-y-2 mb-2 max-h-52 overflow-y-auto pr-1">
                            <template x-for="(item, idx) in items" :key="idx">
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-bold text-slate-400 w-5 text-center shrink-0" x-text="idx + 1"></span>
                                    <input
                                        type="text"
                                        name="required_documents[]"
                                        x-model="items[idx]"
                                        placeholder="Nama berkas, misal: Rekomendasi Kedutaan"
                                        class="flex-1 px-3 py-1.5 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                        required
                                    />
                                    <button
                                        type="button"
                                        @click="removeItem(idx)"
                                        class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition"
                                        title="Hapus baris berkas ini"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <!-- Quick Recommendation Tags -->
                        <div class="flex flex-wrap items-center gap-1.5 pt-1">
                            <span class="text-[10px] text-slate-400 font-medium">Cepat:</span>
                            <button type="button" @click="if(!items.includes('Surat Rekomendasi Kedutaan/Sekolah Asal')) addItem('Surat Rekomendasi Kedutaan/Sekolah Asal')" class="text-[10px] font-semibold text-slate-600 bg-slate-100 hover:bg-emerald-100 hover:text-emerald-800 px-2 py-0.5 rounded transition">+ Rekomendasi Kedutaan</button>
                            <button type="button" @click="if(!items.includes('Bukti Prestasi Internasional')) addItem('Bukti Prestasi Internasional')" class="text-[10px] font-semibold text-slate-600 bg-slate-100 hover:bg-emerald-100 hover:text-emerald-800 px-2 py-0.5 rounded transition">+ Bukti Prestasi</button>
                            <button type="button" @click="if(!items.includes('Esai Kontribusi')) addItem('Esai Kontribusi')" class="text-[10px] font-semibold text-slate-600 bg-slate-100 hover:bg-emerald-100 hover:text-emerald-800 px-2 py-0.5 rounded transition">+ Esai Kontribusi</button>
                        </div>
                    </div>

                    <!-- Dropdown Tahapan Seleksi -->
                    <div class="pt-2 border-t border-slate-100">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Tahapan Seleksi Beasiswa
                        </label>
                        <select name="selection_stages" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 bg-white">
                            <option value="1. Seleksi Berkas -> 2. Wawancara Komite -> 3. Penetapan Penerima" selected>
                                1. Seleksi Berkas &rarr; 2. Wawancara Komite &rarr; 3. Penetapan Penerima
                            </option>
                            <option value="1. Desk Review Dokumen -> 2. Penetapan Langsung">
                                1. Desk Review Dokumen &rarr; 2. Penetapan Langsung (Tanpa Wawancara)
                            </option>
                            <option value="1. Seleksi Berkas -> 2. Uji Kemampuan Bahasa -> 3. Wawancara -> 4. Pengumuman">
                                1. Seleksi Berkas &rarr; 2. Uji Bahasa &rarr; 3. Wawancara &rarr; 4. Pengumuman
                            </option>
                        </select>
                    </div>

                    <!-- Switch Status Buka -->
                    <div class="pt-2 flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                checked
                                class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"
                            />
                            <span class="text-xs text-slate-800 font-bold">Buka Status Pendaftaran Beasiswa</span>
                        </label>
                    </div>

                    <!-- Submit Button (Emerald) -->
                    <button
                        type="submit"
                        class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold text-xs sm:text-sm rounded-xl transition shadow-md shadow-emerald-950/20 flex items-center justify-center gap-2"
                    >
                        <span>Publikasikan Skema Beasiswa</span>
                        <span class="text-base leading-none">&rarr;</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- ===================================================================
             PANEL KANAN (lg:col-span-8): DAFTAR KARTU BEASISWA
             =================================================================== -->
        <div class="lg:col-span-8 space-y-5">
            <!-- Header List -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 flex items-center justify-between flex-wrap gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Daftar Skema Beasiswa Aktif</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Seluruh skema beasiswa yang dapat diajukan oleh mahasiswa berstatus diterima (accepted).</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-emerald-800 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200">
                        {{ $scholarships->total() ?? $scholarships->count() }} Skema Terdaftar
                    </span>
                </div>
            </div>

            <!-- List Cards -->
            <div class="space-y-4">
                @forelse ($scholarships as $sch)
                    @php
                        $reqDocs = $sch->parsed_requirements;
                        $applicantsCount = $sch->total_applicants ?? max($sch->scholarship_applications_count ?? 0, $sch->applications_count ?? 0);
                        $awardedCount = $sch->total_awarded ?? max($sch->awarded_scholarship_count ?? 0, $sch->awarded_legacy_count ?? 0);
                    @endphp

                    <div
                        class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 hover:border-emerald-300 transition duration-150"
                        x-data="{
                            editing: false,
                            openDocs: false,
                            editItems: {{ json_encode($reqDocs) }}
                        }"
                    >
                        <!-- Top Header Row -->
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-4 border-b border-slate-100">
                            <div class="space-y-2 flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">
                                        {{ $sch->name }}
                                    </h3>

                                    <!-- Badges: Coverage & Status -->
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider {{ $sch->coverage_type === 'Full' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-blue-100 text-blue-800 border border-blue-200' }}">
                                        {{ $sch->coverage_type === 'Full' ? 'FULL COVERAGE' : 'PARTIAL GRANT' }}
                                    </span>

                                    @if ($sch->is_active)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            SEDANG DIBUKA
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            DITUTUP
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    <strong class="text-slate-800">Benefit:</strong> {{ $sch->coverage_details }}
                                </p>
                            </div>

                            <!-- Action Group di Kanan Atas -->
                            <div class="flex items-center gap-2 shrink-0">
                                <!-- Tombol Toggle Buka / Tutup -->
                                <form method="POST" action="{{ route('admin.scholarships.toggle-status', $sch->id) }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="px-3 py-1.5 text-xs font-bold rounded-xl border transition {{ $sch->is_active ? 'bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100' }}"
                                        title="{{ $sch->is_active ? 'Tutup Pendaftaran Beasiswa Ini' : 'Buka Pendaftaran Beasiswa Ini' }}"
                                    >
                                        {{ $sch->is_active ? 'Tutup' : 'Buka' }}
                                    </button>
                                </form>

                                <!-- Tombol Kelola Pendaftar / Review Pelamar -->
                                <a
                                    href="{{ route('admin.scholarships.applicants', $sch->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition"
                                    title="Kelola & Verifikasi Pelamar Beasiswa Ini"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <span>Pelamar ({{ $applicantsCount }})</span>
                                </a>

                                <!-- Tombol Edit -->
                                <button
                                    type="button"
                                    @click="editing = !editing"
                                    class="p-2 text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 rounded-xl border border-slate-200 transition"
                                    title="Edit Skema Beasiswa"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>

                                <!-- Tombol Hapus -->
                                <form method="POST" action="{{ route('admin.scholarships.destroy', $sch->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus skema beasiswa ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl border border-slate-200 transition"
                                        title="Hapus Skema Beasiswa Ini"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Metrik Ringkas: Grid 3 Kotak Bersih -->
                        <div class="grid grid-cols-3 gap-3 my-4">
                            <!-- Box 1: Kuota: X Kursi -->
                            <div class="p-3.5 bg-slate-50 border border-slate-200/80 rounded-xl text-center">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Sisa Kuota</span>
                                <div class="text-base sm:text-xl font-black text-slate-900 mt-0.5">
                                    {{ $sch->remaining_quota ?? max(0, ($sch->quota ?? 0) - $awardedCount) }} Kursi
                                </div>
                                <span class="text-[11px] text-slate-500 block mt-0.5">Total Kuota: {{ $sch->quota ?? 0 }} Kursi</span>
                            </div>

                            <!-- Box 2: Total Pelamar: X Mahasiswa -->
                            <div class="p-3.5 bg-emerald-50/70 border border-emerald-200/80 rounded-xl text-center">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 block">Total Pelamar</span>
                                <div class="text-base sm:text-xl font-black text-emerald-950 mt-0.5">
                                    {{ $applicantsCount }} Mahasiswa
                                </div>
                                <span class="text-[11px] text-emerald-700 font-medium block mt-0.5">Total Pelamar: {{ $applicantsCount }} Mahasiswa</span>
                            </div>

                            <!-- Box 3: Penerima Lolos: X Mahasiswa -->
                            <div class="p-3.5 bg-blue-50/70 border border-blue-200/80 rounded-xl text-center">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-blue-800 block">Penerima Lolos</span>
                                <div class="text-base sm:text-xl font-black text-blue-950 mt-0.5">
                                    {{ $awardedCount }} Mahasiswa
                                </div>
                                <span class="text-[11px] text-blue-700 font-medium block mt-0.5">Penerima Lolos: {{ $awardedCount }} Mahasiswa</span>
                            </div>
                        </div>

                        <!-- Tahapan Seleksi & Kriteria Info -->
                        <div class="text-xs text-slate-600 space-y-1.5 pt-1">
                            @if ($sch->selection_stages)
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-400 shrink-0 font-bold">Tahapan:</span>
                                    <span class="font-medium text-slate-800 bg-slate-100 px-2 py-0.5 rounded text-[11px]">
                                        {{ $sch->selection_stages }}
                                    </span>
                                </div>
                            @endif

                            @if ($sch->eligibility)
                                <div class="flex items-start gap-2">
                                    <span class="text-slate-400 shrink-0 font-bold">Sasaran:</span>
                                    <span class="text-slate-700">{{ $sch->eligibility }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Accordion Dokumen Persyaratan Khusus -->
                        <div class="mt-4 pt-3 border-t border-slate-100">
                            <button
                                type="button"
                                @click="openDocs = !openDocs"
                                class="w-full flex items-center justify-between text-xs font-bold text-slate-700 hover:text-emerald-700 transition py-1"
                            >
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span>Dokumen Persyaratan Khusus Beasiswa ({{ count($reqDocs) }} Berkas)</span>
                                </span>
                                <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180': openDocs }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="openDocs" x-cloak class="mt-2.5 pt-2 grid grid-cols-1 sm:grid-cols-2 gap-2">
                                @forelse ($reqDocs as $rDoc)
                                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-[10px] flex items-center justify-center shrink-0">
                                            PDF
                                        </div>
                                        <span class="text-xs font-medium text-slate-800 truncate">{{ $rDoc }}</span>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400 italic col-span-2">Tidak ada dokumen persyaratan khusus tambahan.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Inline Edit Box (Alpine.js) -->
                        <div x-show="editing" x-cloak class="mt-5 p-5 bg-emerald-50/50 rounded-2xl border border-emerald-200/90 shadow-2xs">
                            <div class="flex items-center justify-between pb-3 mb-4 border-b border-emerald-200">
                                <h4 class="text-xs font-black uppercase tracking-wider text-emerald-950">
                                    Edit Skema: {{ $sch->name }}
                                </h4>
                                <button type="button" @click="editing = false" class="text-slate-400 hover:text-slate-700">✕</button>
                            </div>

                            <form method="POST" action="{{ route('admin.scholarships.update', $sch->id) }}" class="space-y-4">
                                @csrf
                                @method('PUT')

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Beasiswa</label>
                                        <input type="text" name="name" value="{{ $sch->name }}" required class="w-full px-3 py-2 text-xs border border-emerald-300 rounded-xl bg-white focus:ring-2 focus:ring-emerald-500" />
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Tipe Cakupan</label>
                                            <select name="coverage_type" required class="w-full px-2.5 py-2 text-xs border border-emerald-300 rounded-xl bg-white focus:ring-2 focus:ring-emerald-500">
                                                <option value="Full" {{ $sch->coverage_type === 'Full' ? 'selected' : '' }}>Full Coverage</option>
                                                <option value="Partial" {{ $sch->coverage_type === 'Partial' ? 'selected' : '' }}>Partial Grant</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Kuota Kursi</label>
                                            <input type="number" name="quota" value="{{ $sch->quota ?? 0 }}" min="0" required class="w-full px-2.5 py-2 text-xs border border-emerald-300 rounded-xl bg-white focus:ring-2 focus:ring-emerald-500" />
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Rincian Benefit & Cakupan</label>
                                    <textarea name="coverage_details" rows="2" required class="w-full px-3 py-2 text-xs border border-emerald-300 rounded-xl bg-white focus:ring-2 focus:ring-emerald-500">{{ $sch->coverage_details }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Sasaran & Syarat Kelayakan</label>
                                    <textarea name="eligibility" rows="2" class="w-full px-3 py-2 text-xs border border-emerald-300 rounded-xl bg-white focus:ring-2 focus:ring-emerald-500">{{ $sch->eligibility }}</textarea>
                                </div>

                                <!-- Edit Repeater Berkas -->
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <label class="block text-[11px] font-bold text-slate-700">Dokumen Khusus Beasiswa (Repeater)</label>
                                        <button type="button" @click="editItems.push('')" class="text-[10px] font-bold text-emerald-800 bg-white border border-emerald-300 px-2 py-0.5 rounded">+ Tambah</button>
                                    </div>
                                    <div class="space-y-1.5">
                                        <template x-for="(doc, dIdx) in editItems" :key="dIdx">
                                            <div class="flex items-center gap-2">
                                                <input type="text" name="required_documents[]" x-model="editItems[dIdx]" class="flex-1 px-3 py-1.5 text-xs border border-emerald-300 rounded-lg bg-white" required />
                                                <button type="button" @click="editItems.splice(dIdx, 1)" class="p-1 text-slate-400 hover:text-rose-600">✕</button>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-3 border-t border-emerald-200">
                                    <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
                                        <input type="checkbox" name="is_active" value="1" {{ $sch->is_active ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500" />
                                        <span>Aktifkan Status Buka di Portal</span>
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="editing = false" class="px-3 py-1.5 text-xs font-semibold text-slate-600 hover:text-slate-800">
                                            Batal
                                        </button>
                                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition shadow-xs">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400 text-xs">
                        Belum ada skema beasiswa yang terdaftar. Tambahkan skema pertama di panel formulir sebelah kiri.
                    </div>
                @endforelse
            </div>

            @if (method_exists($scholarships, 'hasPages') && $scholarships->hasPages())
                <div class="p-4 bg-white rounded-2xl border border-slate-200">
                    {{ $scholarships->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
