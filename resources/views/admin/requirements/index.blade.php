@extends('layouts.admin')

@section('title', 'Kelola Persyaratan Pendaftaran - Admin UINSSC')

@section('content')
<div class="space-y-6" x-data="{ deleteModal: false, deleteUrl: '', deleteTitle: '' }">

    <!-- Top Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/90 shadow-2xs">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-extrabold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200">
                    Modul Admisi Mahasiswa
                </span>
                <span class="text-xs text-slate-400">• Full Dynamic CMS</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-1">
                Kelola Persyaratan Pendaftaran
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-3xl">
                Konfigurasi daftar berkas persyaratan pendaftaran mahasiswa asing secara dinamis. Perubahan langsung tercermin di Landing Page, Formulir Unggah Mahasiswa, dan Halaman Review Verifikator.
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a
                href="{{ route('admin.requirements.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-emerald-700 hover:bg-emerald-800 shadow-sm shadow-emerald-900/20 transition active:scale-95"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Persyaratan</span>
            </a>
        </div>
    </div>

    <!-- Stats Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Persyaratan</span>
                <span class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-900">{{ $stats['total'] }}</span>
                <span class="text-[11px] text-slate-400">Berkas</span>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Dokumen Wajib</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-black text-emerald-800">{{ $stats['mandatory'] }}</span>
                <span class="text-[11px] text-emerald-600 font-medium">Mandatory</span>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-blue-700 uppercase tracking-wider">Dokumen Opsional</span>
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-black text-blue-800">{{ $stats['optional'] }}</span>
                <span class="text-[11px] text-blue-600 font-medium">Optional</span>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Status Aktif</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xs">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-black text-emerald-800">{{ $stats['active'] }}</span>
                <span class="text-[11px] text-emerald-600 font-medium">Tampil di portal</span>
            </div>
        </div>
    </div>

    <!-- Modern Requirements Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Daftar Dokumen Persyaratan Admisi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Urutan di bawah ini menentukan posisi tampilan di formulir pendaftaran dan halaman publik.</p>
            </div>
            <span class="text-xs font-mono font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                {{ $requirements->count() }} Data
            </span>
        </div>

        @if ($requirements->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Persyaratan</h4>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Klik tombol di atas untuk menambahkan persyaratan dokumen pertama pendaftaran mahasiswa internasional.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 text-slate-600 border-b border-slate-200/80 uppercase tracking-wider text-[11px] font-bold">
                            <th class="py-3.5 px-4 w-20 text-center">Urutan</th>
                            <th class="py-3.5 px-4">Nama Persyaratan & Keterangan</th>
                            <th class="py-3.5 px-4">Format File</th>
                            <th class="py-3.5 px-4">Maksimal Ukuran</th>
                            <th class="py-3.5 px-4 text-center">Sifat Berkas</th>
                            <th class="py-3.5 px-4 text-center">Status Tampil</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @foreach ($requirements as $req)
                            <tr class="hover:bg-slate-50/60 transition {{ ! $req->is_active ? 'bg-slate-50/40 opacity-75' : '' }}">
                                <!-- Reorder Buttons & Number -->
                                <td class="py-3.5 px-4 text-center">
                                    <div class="inline-flex items-center gap-1">
                                        <div class="flex flex-col gap-0.5">
                                            <form method="POST" action="{{ route('admin.requirements.reorder', [$req->id, 'up']) }}">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    title="Pindah ke Atas"
                                                    class="p-0.5 text-slate-400 hover:text-emerald-700 hover:bg-emerald-50 rounded transition {{ $loop->first ? 'opacity-30 cursor-not-allowed' : '' }}"
                                                    {{ $loop->first ? 'disabled' : '' }}
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.requirements.reorder', [$req->id, 'down']) }}">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    title="Pindah ke Bawah"
                                                    class="p-0.5 text-slate-400 hover:text-emerald-700 hover:bg-emerald-50 rounded transition {{ $loop->last ? 'opacity-30 cursor-not-allowed' : '' }}"
                                                    {{ $loop->last ? 'disabled' : '' }}
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                        <span class="w-7 h-7 rounded-lg bg-slate-100 font-bold text-slate-800 text-xs flex items-center justify-center border border-slate-200">
                                            {{ $req->order_number }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Title & Code & Description -->
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-slate-900 text-sm leading-snug">{{ $req->title }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="font-mono text-[10px] text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200">
                                            key: {{ $req->code }}
                                        </span>
                                    </div>
                                    @if ($req->description)
                                        <p class="text-[11px] text-slate-500 mt-1 line-clamp-1 max-w-md">
                                            {{ $req->description }}
                                        </p>
                                    @endif
                                </td>

                                <!-- Formats -->
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex flex-wrap items-center gap-1">
                                        @foreach ((array) $req->allowed_types as $type)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ in_array(strtolower($type), ['pdf']) ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                                {{ $type }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>

                                <!-- Max Size -->
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono text-slate-600">
                                    {{ $req->getFormattedMaxSize() }}
                                    <span class="text-[10px] text-slate-400 block font-sans">({{ $req->max_size_kb }} KB)</span>
                                </td>

                                <!-- Mandatory / Optional Badge -->
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($req->is_mandatory)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                            Mandatory
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                            Optional
                                        </span>
                                    @endif
                                </td>

                                <!-- Active Toggle -->
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.requirements.toggle', $req->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold transition {{ $req->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}"
                                            title="Klik untuk mengubah status aktif"
                                        >
                                            <span class="w-2 h-2 rounded-full {{ $req->is_active ? 'bg-emerald-600' : 'bg-slate-400' }}"></span>
                                            <span>{{ $req->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                        </button>
                                    </form>
                                </td>

                                <!-- Actions -->
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a
                                            href="{{ route('admin.requirements.edit', $req->id) }}"
                                            class="p-1.5 text-slate-600 hover:text-emerald-700 bg-slate-100 hover:bg-emerald-50 rounded-lg transition"
                                            title="Edit Persyaratan"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <button
                                            type="button"
                                            @click="deleteModal = true; deleteUrl = '{{ route('admin.requirements.destroy', $req->id) }}'; deleteTitle = '{{ addslashes($req->title) }}'"
                                            class="p-1.5 text-slate-400 hover:text-rose-600 bg-slate-100 hover:bg-rose-50 rounded-lg transition"
                                            title="Hapus Persyaratan"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal -->
    <div
        x-show="deleteModal"
        style="display: none;"
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div
            @click.away="deleteModal = false"
            class="bg-white rounded-2xl max-w-md w-full p-6 text-center shadow-xl border border-slate-200"
        >
            <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-base font-black text-slate-900">Hapus Persyaratan Dokumen?</h3>
            <p class="text-xs text-slate-500 mt-2">
                Apakah Anda yakin ingin menghapus persyaratan <strong class="text-slate-800" x-text="deleteTitle"></strong>?
                Data dokumen mahasiswa yang pernah diunggah tetap aman diarsipkan dalam sistem.
            </p>
            <div class="mt-6 flex items-center justify-center gap-3">
                <button
                    type="button"
                    @click="deleteModal = false"
                    class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition"
                >
                    Batal
                </button>
                <form :action="deleteUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-sm"
                    >
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
