@extends('layouts.admin')

@section('title', 'Kelola Program Studi Internasional - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-purple-700">Admin</a>
                    <span>/</span>
                    <span class="text-purple-700">Program Studi</span>
                </div>
                <h1 class="text-2xl font-black text-slate-900">Kelola Program Studi Internasional</h1>
                <p class="text-xs text-slate-500 mt-1">Daftar jurusan sarjana, magister, doktoral, dan PJJ Siber yang dibuka untuk mahasiswa asing.</p>
            </div>
        </div>

        @include('components.alert')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Add New Program Card (4 cols) -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sticky top-24">
                    <h2 class="text-sm font-bold text-slate-900 mb-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Tambah Program Studi
                    </h2>
                    <p class="text-xs text-slate-500 mb-5">Buka jurusan baru untuk pendaftar internasional.</p>

                    <form method="POST" action="{{ route('admin.programs.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kode Prodi</label>
                            <input
                                type="text"
                                name="code"
                                value="{{ old('code') }}"
                                placeholder="Contoh: SI-CYBER, PAI-S1..."
                                required
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 font-mono uppercase"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Program Studi</label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Sistem Informasi Siber..."
                                required
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Fakultas</label>
                            <input
                                type="text"
                                name="faculty"
                                value="{{ old('faculty') }}"
                                placeholder="Contoh: Fakultas Sains & Teknologi Siber..."
                                required
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                            />
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Jenjang</label>
                                <select name="degree_level" required class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500">
                                    <option value="Bachelor">Bachelor (S1)</option>
                                    <option value="Master">Master (S2)</option>
                                    <option value="Doctorate">Doctorate (S3)</option>
                                    <option value="Cyber PJJ">Cyber PJJ</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Gelar (Degree)</label>
                                <input
                                    type="text"
                                    name="degree_title"
                                    value="{{ old('degree_title', 'S.Kom') }}"
                                    required
                                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Durasi</label>
                                <input
                                    type="text"
                                    name="duration"
                                    value="{{ old('duration', '4 Years (8 Semesters)') }}"
                                    required
                                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                                />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Bahasa Pengantar</label>
                                <input
                                    type="text"
                                    name="language"
                                    value="{{ old('language', 'English & Indonesian') }}"
                                    required
                                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kuota Mahasiswa Asing</label>
                            <input
                                type="number"
                                name="quota"
                                value="{{ old('quota', 20) }}"
                                min="1"
                                required
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 font-mono"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat</label>
                            <textarea
                                name="description"
                                rows="3"
                                placeholder="Profil singkat program studi..."
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                            >{{ old('description') }}</textarea>
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    checked
                                    class="w-4 h-4 text-purple-600 rounded border-slate-300 focus:ring-purple-500"
                                />
                                <span class="text-xs text-slate-700 font-medium">Buka Pendaftaran (Aktif)</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="w-full py-2.5 px-4 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl transition shadow-xs"
                        >
                            Simpan Program Studi
                        </button>
                    </form>
                </div>
            </div>

            <!-- Programs Table (8 cols) -->
            <div class="lg:col-span-8">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Daftar Program Studi Internasional</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Jurusan yang dapat dipilih mahasiswa asing pada formulir registrasi.</p>
                        </div>
                        <span class="text-xs font-bold text-purple-700 bg-purple-50 px-3 py-1.5 rounded-xl border border-purple-200">
                            {{ $programs->count() }} Program Studi
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200 text-[10px]">
                                <tr>
                                    <th class="px-5 py-4">Kode & Nama Prodi</th>
                                    <th class="px-5 py-4">Jenjang & Gelar</th>
                                    <th class="px-5 py-4">Fakultas</th>
                                    <th class="px-5 py-4 text-center">Pendaftar / Kuota</th>
                                    <th class="px-5 py-4 text-center">Status</th>
                                    <th class="px-5 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse ($programs as $prog)
                                    <tr class="hover:bg-slate-50/80 transition" x-data="{ editing: false }">
                                        <td class="px-5 py-4 align-top">
                                            <span class="font-mono font-bold text-purple-700 block">{{ $prog->code }}</span>
                                            <span class="font-bold text-slate-900 text-sm block">{{ $prog->name }}</span>
                                            <span class="text-[11px] text-slate-400">{{ $prog->duration }} • {{ $prog->language }}</span>
                                        </td>
                                        <td class="px-5 py-4 align-top">
                                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-800">
                                                {{ $prog->degree_level }}
                                            </span>
                                            <span class="block text-slate-500 text-[11px] mt-1">{{ $prog->degree_title }}</span>
                                        </td>
                                        <td class="px-5 py-4 align-top font-medium text-slate-600">
                                            {{ $prog->faculty }}
                                        </td>
                                        <td class="px-5 py-4 align-top text-center">
                                            <span class="font-black text-slate-900">{{ $prog->applications_count }}</span>
                                            <span class="text-slate-400">/ {{ $prog->quota }}</span>
                                        </td>
                                        <td class="px-5 py-4 align-top text-center">
                                            @if ($prog->is_active)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Tutup</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 align-top text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <button
                                                    type="button"
                                                    @click="editing = !editing"
                                                    class="p-1.5 text-slate-500 hover:text-purple-700 hover:bg-slate-100 rounded-lg transition"
                                                    title="Edit"
                                                >
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                </button>

                                                <form method="POST" action="{{ route('admin.programs.destroy', $prog->id) }}" onsubmit="return confirm('Hapus program studi ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition"
                                                        title="Hapus"
                                                    >
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            </div>

                                            <!-- Inline Edit Box -->
                                            <div x-show="editing" x-cloak class="mt-3 p-4 bg-purple-50/60 rounded-xl border border-purple-200 text-left">
                                                <form method="POST" action="{{ route('admin.programs.update', $prog->id) }}" class="space-y-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Kode Prodi</label>
                                                            <input type="text" name="code" value="{{ $prog->code }}" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white font-mono uppercase" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Nama Prodi</label>
                                                            <input type="text" name="name" value="{{ $prog->name }}" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white" />
                                                        </div>
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Fakultas</label>
                                                            <input type="text" name="faculty" value="{{ $prog->faculty }}" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Jenjang</label>
                                                            <select name="degree_level" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white">
                                                                <option value="Bachelor" {{ $prog->degree_level === 'Bachelor' ? 'selected' : '' }}>Bachelor</option>
                                                                <option value="Master" {{ $prog->degree_level === 'Master' ? 'selected' : '' }}>Master</option>
                                                                <option value="Doctorate" {{ $prog->degree_level === 'Doctorate' ? 'selected' : '' }}>Doctorate</option>
                                                                <option value="Cyber PJJ" {{ $prog->degree_level === 'Cyber PJJ' ? 'selected' : '' }}>Cyber PJJ</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="grid grid-cols-3 gap-2">
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Gelar</label>
                                                            <input type="text" name="degree_title" value="{{ $prog->degree_title }}" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Durasi</label>
                                                            <input type="text" name="duration" value="{{ $prog->duration }}" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Bahasa</label>
                                                            <input type="text" name="language" value="{{ $prog->language }}" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white" />
                                                        </div>
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Kuota</label>
                                                            <input type="number" name="quota" value="{{ $prog->quota }}" min="1" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white" />
                                                        </div>
                                                        <div class="flex items-center pt-4">
                                                            <label class="flex items-center gap-1.5 text-xs text-purple-900">
                                                                <input type="checkbox" name="is_active" value="1" {{ $prog->is_active ? 'checked' : '' }} class="rounded text-purple-600" />
                                                                <span>Aktif / Dibuka</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center justify-end gap-2 pt-2">
                                                        <button type="button" @click="editing = false" class="px-2.5 py-1 text-xs text-slate-500 hover:text-slate-700">Batal</button>
                                                        <button type="submit" class="px-3 py-1 bg-purple-700 text-white rounded-lg text-xs font-bold hover:bg-purple-800">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada program studi internasional.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
    </div>
</div>
@endsection
