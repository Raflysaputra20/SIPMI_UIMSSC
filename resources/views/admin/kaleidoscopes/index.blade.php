@extends('layouts.admin')

@section('title', 'Kelola Galeri Kaleidoscope & Laporan Tahunan - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-16">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Admin</a>
                <span>/</span>
                <span class="text-emerald-700">Kaleidoscope</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900">Galeri Kilas Balik & Arsip Laporan Tahunan</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola dokumentasi visual peristiwa penting, capaian internasional kampus, dan berkas unduhan Annual Report PDF.</p>
        </div>
    </div>

    @include('components.alert')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Form Tambah Dokumentasi (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sticky top-24">
            <h2 class="text-sm font-bold text-slate-900 mb-1 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Tambah Dokumentasi Peristiwa
            </h2>
            <p class="text-xs text-slate-500 mb-5">Tambahkan foto dan catatan capaian penting ke galeri kilas balik publik.</p>

            <form method="POST" action="{{ route('admin.kaleidoscopes.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Peristiwa <span class="text-rose-500">*</span></label>
                        <input type="text" name="year" value="{{ old('year', date('Y')) }}" maxlength="4" required placeholder="2025" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 font-mono font-bold"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                        <select name="category" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
                            <option value="Delegations">Delegations</option>
                            <option value="Cultural Events">Cultural Events</option>
                            <option value="MoUs">MoUs</option>
                            <option value="Academic">Academic</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Peristiwa / Capaian <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Welcoming Inbound Foreign Students Batch 2025" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"/>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Foto Kegiatan (Maks. 5 MB)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100"/>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Ringkas (1-2 Kalimat)</label>
                    <textarea name="description" rows="2" placeholder="Jelaskan ringkasan peristiwa capaian internasional..." class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Poin Capaian Utama (Highlights)</label>
                    <input type="text" name="highlights" value="{{ old('highlights') }}" placeholder="Contoh: 42 mahasiswa asing, 14 negara mitra..." class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"/>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Lampiran Buku Laporan PDF (Opsional)</label>
                    <input type="file" name="pdf_report" accept=".pdf" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                </div>

                <div class="pt-2 border-t border-slate-100">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" checked class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"/>
                        <span class="text-xs text-slate-700 font-medium">Langsung Terbitkan di Galeri Publik</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition shadow-xs">
                    Simpan ke Kaleidoscope
                </button>
            </form>
        </div>

        <!-- Tabel Daftar Dokumentasi (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <span class="font-bold text-xs text-slate-800">Dokumentasi Terdaftar ({{ $items->count() }})</span>
                <a href="{{ route('kaleidoscope.index') }}" target="_blank" class="text-xs text-emerald-700 hover:underline font-semibold flex items-center gap-1">
                    <span>Lihat Halaman Publik</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Foto & Judul</th>
                            <th class="py-3 px-3">Tahun</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($items as $item)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-12 h-9 rounded-lg object-cover bg-slate-100 border border-slate-200 shrink-0"/>
                                        <div class="max-w-xs">
                                            <div class="font-bold text-slate-900 leading-snug line-clamp-1">{{ $item->title }}</div>
                                            <div class="text-[11px] text-slate-500 line-clamp-1">{{ $item->description }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3 font-mono font-bold text-amber-800 whitespace-nowrap">
                                    {{ $item->year }}
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $item->category === 'Delegations' ? 'bg-blue-100 text-blue-800' : ($item->category === 'MoUs' ? 'bg-emerald-100 text-emerald-800' : 'bg-purple-100 text-purple-800') }}">
                                        {{ $item->category }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    @if($item->is_published)
                                        <span class="text-emerald-600 font-bold text-[11px]">Terbit</span>
                                    @else
                                        <span class="text-slate-400 font-medium text-[11px]">Draft</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.kaleidoscopes.destroy', $item->id) }}" onsubmit="return confirm('Hapus dokumentasi {{ $item->title }}?')" class="inline">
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
                                    Belum ada data dokumentasi kilas balik di database. (Halaman publik saat ini menggunakan data kurasi fallback beresolusi tinggi).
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
