@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Persyaratan: ' . $requirement->title : 'Tambah Persyaratan Baru') . ' - Admin UINSSC')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Breadcrumb & Title -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-2xs">
        <div class="flex items-center gap-2 mb-2">
            <a href="{{ route('admin.requirements.index') }}" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1">
                &larr; Kembali ke Daftar Persyaratan
            </a>
        </div>
        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
            {{ $isEdit ? 'Edit Persyaratan Dokumen' : 'Tambah Persyaratan Dokumen Baru' }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            {{ $isEdit ? 'Perbarui informasi persyaratan, batas ukuran, dan format file yang diterima.' : 'Tambahkan berkas baru yang wajib atau opsional diunggah oleh pendaftar internasional.' }}
        </p>
    </div>

    <!-- Main Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 sm:p-8">
        <form
            method="POST"
            action="{{ $isEdit ? route('admin.requirements.update', $requirement->id) : route('admin.requirements.store') }}"
            class="space-y-6"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <!-- Row 1: Judul Persyaratan -->
            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Judul Persyaratan Dokumen <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $requirement->title) }}"
                    required
                    placeholder="Contoh: Certificate & Academic Transcript of Senior High School"
                    class="w-full px-4 py-2.5 text-sm border @error('title') border-rose-300 ring-2 ring-rose-100 @else border-slate-300 @enderror rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                />
                @error('title')
                    <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
                <p class="text-[11px] text-slate-400 mt-1">Gunakan bahasa Inggris atau bilingual yang mudah dipahami calon pendaftar asing.</p>
            </div>

            <!-- Row 2: Kode Berkas & Nomor Urut -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="code" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kode Identifikasi Berkas (Key) <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code', $requirement->code) }}"
                        placeholder="Contoh: high_school_certificate"
                        class="w-full px-4 py-2.5 font-mono text-xs border @error('code') border-rose-300 ring-2 ring-rose-100 @else border-slate-300 @enderror rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                    />
                    @error('code')
                        <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-slate-400 mt-1">Digunakan sebagai key internal sistem database (huruf kecil & underscore).</p>
                </div>

                <div>
                    <label for="order_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nomor Urut Tampil <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="number"
                        id="order_number"
                        name="order_number"
                        value="{{ old('order_number', $requirement->order_number ?? 1) }}"
                        min="1"
                        required
                        class="w-full px-4 py-2.5 text-sm border @error('order_number') border-rose-300 ring-2 ring-rose-100 @else border-slate-300 @enderror rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                    />
                    @error('order_number')
                        <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-slate-400 mt-1">Urutan posisi dalam tabel dan form unggah dokumen.</p>
                </div>
            </div>

            <!-- Row 3: Petunjuk / Deskripsi Pengunggahan -->
            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Petunjuk Pengunggahan untuk Mahasiswa (Deskripsi)
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Contoh: Berkas ijazah dan transkrip resmi. Jika dokumen asli tidak berbahasa Inggris/Indonesia, lampirkan terjemahan tersumpah (Sworn Translation)."
                    class="w-full px-4 py-2.5 text-xs border @error('description') border-rose-300 ring-2 ring-rose-100 @else border-slate-300 @enderror rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                >{{ old('description', $requirement->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Row 4: Format File & Batas Ukuran -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-5 rounded-2xl bg-slate-50 border border-slate-200">
                <!-- Format File Checkboxes -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Format File yang Diizinkan <span class="text-rose-500">*</span>
                    </label>
                    @php
                        $selectedTypes = old('allowed_types', $requirement->allowed_types ?? ['pdf', 'jpg', 'png']);
                        if (!is_array($selectedTypes)) {
                            $selectedTypes = (array) $selectedTypes;
                        }
                    @endphp
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="flex items-center gap-2 p-2.5 bg-white rounded-xl border border-slate-200 hover:border-emerald-400 cursor-pointer transition text-xs font-bold text-slate-700">
                            <input
                                type="checkbox"
                                name="allowed_types[]"
                                value="pdf"
                                {{ in_array('pdf', $selectedTypes) ? 'checked' : '' }}
                                class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"
                            />
                            <span>PDF (.pdf)</span>
                        </label>

                        <label class="flex items-center gap-2 p-2.5 bg-white rounded-xl border border-slate-200 hover:border-emerald-400 cursor-pointer transition text-xs font-bold text-slate-700">
                            <input
                                type="checkbox"
                                name="allowed_types[]"
                                value="jpg"
                                {{ in_array('jpg', $selectedTypes) ? 'checked' : '' }}
                                class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"
                            />
                            <span>JPG / JPEG</span>
                        </label>

                        <label class="flex items-center gap-2 p-2.5 bg-white rounded-xl border border-slate-200 hover:border-emerald-400 cursor-pointer transition text-xs font-bold text-slate-700">
                            <input
                                type="checkbox"
                                name="allowed_types[]"
                                value="png"
                                {{ in_array('png', $selectedTypes) ? 'checked' : '' }}
                                class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"
                            />
                            <span>PNG (.png)</span>
                        </label>

                        <label class="flex items-center gap-2 p-2.5 bg-white rounded-xl border border-slate-200 hover:border-emerald-400 cursor-pointer transition text-xs font-bold text-slate-700">
                            <input
                                type="checkbox"
                                name="allowed_types[]"
                                value="docx"
                                {{ in_array('docx', $selectedTypes) ? 'checked' : '' }}
                                class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"
                            />
                            <span>DOCX / Word</span>
                        </label>
                    </div>
                    @error('allowed_types')
                        <p class="text-xs text-rose-600 mt-2 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Batas Ukuran File -->
                <div>
                    <label for="max_size_kb" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Batas Maksimal Ukuran (KB) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="number"
                            id="max_size_kb"
                            name="max_size_kb"
                            value="{{ old('max_size_kb', $requirement->max_size_kb ?? 2048) }}"
                            min="200"
                            max="20480"
                            step="100"
                            required
                            class="w-full px-4 py-2.5 text-sm border @error('max_size_kb') border-rose-300 ring-2 ring-rose-100 @else border-slate-300 @enderror rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                        />
                    </div>
                    @error('max_size_kb')
                        <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                    <div class="mt-2 flex items-center gap-2 text-[11px] text-slate-500">
                        <span>Pilihan Cepat:</span>
                        <button type="button" onclick="document.getElementById('max_size_kb').value=2048" class="text-emerald-700 hover:underline font-bold">2 MB (2048 KB)</button>
                        <span>•</span>
                        <button type="button" onclick="document.getElementById('max_size_kb').value=5120" class="text-emerald-700 hover:underline font-bold">5 MB (5120 KB)</button>
                        <span>•</span>
                        <button type="button" onclick="document.getElementById('max_size_kb').value=10240" class="text-emerald-700 hover:underline font-bold">10 MB</button>
                    </div>
                </div>
            </div>

            <!-- Row 5: Switches (Wajib & Aktif) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <!-- Is Mandatory -->
                <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-white hover:border-emerald-300 cursor-pointer transition">
                    <input
                        type="checkbox"
                        name="is_mandatory"
                        value="1"
                        {{ old('is_mandatory', $requirement->is_mandatory ?? true) ? 'checked' : '' }}
                        class="w-5 h-5 mt-0.5 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"
                    />
                    <div>
                        <span class="text-xs font-bold text-slate-900 block">Wajib Diunggah (Mandatory)</span>
                        <span class="text-[11px] text-slate-500 block mt-0.5">Pendaftar tidak dapat mengirim pendaftaran sebelum mengunggah dokumen ini.</span>
                    </div>
                </label>

                <!-- Is Active -->
                <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-white hover:border-emerald-300 cursor-pointer transition">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $requirement->is_active ?? true) ? 'checked' : '' }}
                        class="w-5 h-5 mt-0.5 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"
                    />
                    <div>
                        <span class="text-xs font-bold text-slate-900 block">Tampilkan di Website & Formulir (Is Active)</span>
                        <span class="text-[11px] text-slate-500 block mt-0.5">Jika dinonaktifkan, dokumen ini disembunyikan sementara dari pendaftar.</span>
                    </div>
                </label>
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-between gap-4">
                <a
                    href="{{ route('admin.requirements.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-emerald-700 hover:bg-emerald-800 shadow-md shadow-emerald-900/20 transition active:scale-95"
                >
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Persyaratan' }}
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
