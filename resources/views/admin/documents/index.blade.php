@extends('layouts.admin')

@section('title', 'Kelola Dokumen Unduhan & Template - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-16">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Admin</a>
                <span>/</span>
                <span class="text-emerald-700">Dokumen Unduhan</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900">Pusat Dokumen & Template Surat Resmi</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola berkas template surat pernyataan, buku panduan admisi, dan draf MoU yang dapat diunduh di menu "Other &rarr; Downloads".</p>
        </div>
    </div>

    @include('components.alert')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Form Tambah Dokumen (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sticky top-24">
            <h2 class="text-sm font-bold text-slate-900 mb-1 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Unggah Dokumen Baru
            </h2>
            <p class="text-xs text-slate-500 mb-5">Tambahkan file PDF atau DOCX untuk diunduh calon mahasiswa atau mitra.</p>

            <form method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumen <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Statement Letter of Not Getting Married" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"/>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                        <select name="category" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
                            <option value="Admission Templates">Admission Templates</option>
                            <option value="Guidelines & Policies">Guidelines & Policies</option>
                            <option value="Partnership & Mobility">Partnership & Mobility</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Format Berkas <span class="text-rose-500">*</span></label>
                        <select name="file_type" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
                            <option value="PDF">PDF</option>
                            <option value="DOCX">DOCX</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih File (Maks. 20 MB)</label>
                    <input type="file" name="file" accept=".pdf,.doc,.docx" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100"/>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Petunjuk Pengisian</label>
                    <textarea name="description" rows="2" placeholder="Petunjuk pengisian dokumen bagi pendaftar..." class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500">{{ old('description') }}</textarea>
                </div>

                <div class="pt-2 border-t border-slate-100">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"/>
                        <span class="text-xs text-slate-700 font-medium">Tampilkan di Halaman Downloads (Aktif)</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition shadow-xs">
                    Publikasikan Dokumen
                </button>
            </form>
        </div>

        <!-- Tabel Daftar Dokumen (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <span class="font-bold text-xs text-slate-800">Daftar Dokumen Terbit ({{ $documents->count() }})</span>
                <a href="{{ route('pages.downloads') }}" target="_blank" class="text-xs text-emerald-700 hover:underline font-semibold flex items-center gap-1">
                    <span>Lihat Halaman Downloads</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Nama Dokumen</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3">Format</th>
                            <th class="py-3 px-3">Unduhan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($documents as $doc)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 px-4 font-bold text-slate-900">
                                    {{ $doc->title }}
                                    <div class="text-[11px] text-slate-400 font-normal mt-0.5">{{ $doc->file_size }} • {{ $doc->description }}</div>
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap text-slate-600">
                                    {{ $doc->category }}
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $doc->file_type === 'DOCX' ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $doc->file_type }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 font-mono text-slate-600 whitespace-nowrap">
                                    {{ $doc->download_count }}x
                                </td>
                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.documents.destroy', $doc->id) }}" onsubmit="return confirm('Hapus dokumen {{ $doc->title }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2 py-1 text-[11px] font-semibold text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400 text-xs">
                                    Belum ada data dokumen kustom yang diunggah. (Halaman publik saat ini menyajikan 4 template bawaan resmi).
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
