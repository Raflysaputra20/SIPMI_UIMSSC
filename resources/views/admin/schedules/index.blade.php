@extends('layouts.admin')

@section('title', 'Kelola Jadwal & Timeline Seleksi - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-purple-700">Admin</a>
                    <span>/</span>
                    <span class="text-purple-700">Jadwal Seleksi</span>
                </div>
                <h1 class="text-2xl font-black text-slate-900">Jadwal & Timeline Seleksi Internasional</h1>
                <p class="text-xs text-slate-500 mt-1">Kelola tanggal tahapan seleksi dinamis yang tampil pada kartu jadwal di halaman publik dan portal.</p>
            </div>
        </div>

        @include('components.alert')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Add New Schedule Card (4 cols) -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sticky top-24">
                    <h2 class="text-sm font-bold text-slate-900 mb-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Tambah Tahapan Seleksi
                    </h2>
                    <p class="text-xs text-slate-500 mb-5">Tambahkan poin tahapan seleksi baru ke dalam urutan timeline.</p>

                    <form method="POST" action="{{ route('admin.schedules.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Tahapan Seleksi</label>
                            <input
                                type="text"
                                name="stage_name"
                                value="{{ old('stage_name') }}"
                                placeholder="Contoh: Registration, Portfolio & Interview..."
                                required
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Label Tanggal / Periode</label>
                            <input
                                type="text"
                                name="date_label"
                                value="{{ old('date_label') }}"
                                placeholder="Contoh: TBA, 10 - 25 Juli 2026..."
                                required
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500"
                            />
                            <span class="text-[11px] text-slate-400 mt-1 block">Tulis "TBA" jika tanggal belum ditentukan.</span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Urutan (Order)</label>
                            <input
                                type="number"
                                name="order_index"
                                value="{{ old('order_index', $schedules->count() + 1) }}"
                                min="0"
                                required
                                class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-purple-500 font-mono"
                            />
                        </div>

                        <div class="space-y-2 pt-2 border-t border-slate-100">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="is_highlighted"
                                    value="1"
                                    {{ old('is_highlighted') ? 'checked' : '' }}
                                    class="w-4 h-4 text-purple-600 rounded border-slate-300 focus:ring-purple-500"
                                />
                                <span class="text-xs text-slate-700 font-medium">Beri highlight hijau (tahapan saat ini)</span>
                            </label>

                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    checked
                                    class="w-4 h-4 text-purple-600 rounded border-slate-300 focus:ring-purple-500"
                                />
                                <span class="text-xs text-slate-700 font-medium">Tampilkan di website (Aktif)</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="w-full py-2.5 px-4 bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs rounded-xl transition shadow-xs"
                        >
                            Simpan Tahapan Seleksi
                        </button>
                    </form>
                </div>
            </div>

            <!-- Schedules Table / List (8 cols) -->
            <div class="lg:col-span-8">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Daftar Tahapan Seleksi (Aktif & TBA)</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Urutan tampil pada Card Jadwal di halaman International Admission.</p>
                        </div>
                        <span class="text-xs font-bold text-purple-700 bg-purple-50 px-3 py-1.5 rounded-xl border border-purple-200">
                            {{ $schedules->count() }} Tahapan Terdaftar
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200 text-[10px]">
                                <tr>
                                    <th class="px-5 py-4 w-12 text-center">Urutan</th>
                                    <th class="px-5 py-4">Tahapan Seleksi</th>
                                    <th class="px-5 py-4">Tanggal / Waktu</th>
                                    <th class="px-5 py-4 text-center">Highlight</th>
                                    <th class="px-5 py-4 text-center">Status</th>
                                    <th class="px-5 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @forelse ($schedules as $schedule)
                                    <tr class="hover:bg-slate-50/80 transition" x-data="{ editing: false }">
                                        <td class="px-5 py-4 text-center font-mono font-bold text-slate-400">
                                            {{ $schedule->order_index }}
                                        </td>
                                        <td class="px-5 py-4 font-bold text-slate-900">
                                            {{ $schedule->stage_name }}
                                        </td>
                                        <td class="px-5 py-4 font-mono">
                                            <span class="inline-block px-2 py-0.5 rounded text-xs {{ $schedule->date_label === 'TBA' ? 'bg-amber-100 text-amber-800 font-bold' : 'bg-slate-100 text-slate-800' }}">
                                                {{ $schedule->date_label }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-4 text-center">
                                            @if ($schedule->is_highlighted)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                    ✓ Highlight
                                                </span>
                                            @else
                                                <span class="text-slate-300 text-xs">-</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 text-center">
                                            @if ($schedule->is_active)
                                                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500" title="Aktif"></span>
                                            @else
                                                <span class="inline-block w-2 h-2 rounded-full bg-slate-300" title="Non-aktif"></span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <!-- Edit Form Trigger (Details / Inline update) -->
                                                <button
                                                    type="button"
                                                    @click="editing = !editing"
                                                    class="p-1.5 text-slate-500 hover:text-purple-700 hover:bg-slate-100 rounded-lg transition"
                                                    title="Edit"
                                                >
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                </button>

                                                <!-- Delete Form -->
                                                <form method="POST" action="{{ route('admin.schedules.destroy', $schedule->id) }}" onsubmit="return confirm('Hapus tahapan ini?')">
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
                                                <form method="POST" action="{{ route('admin.schedules.update', $schedule->id) }}" class="space-y-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <div>
                                                        <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Nama Tahapan</label>
                                                        <input type="text" name="stage_name" value="{{ $schedule->stage_name }}" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white" />
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Label Tanggal</label>
                                                            <input type="text" name="date_label" value="{{ $schedule->date_label }}" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white" />
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] font-bold text-purple-900 mb-0.5">Nomor Urutan</label>
                                                            <input type="number" name="order_index" value="{{ $schedule->order_index }}" required class="w-full px-2 py-1 text-xs border border-purple-300 rounded-lg bg-white" />
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-4 text-xs">
                                                        <label class="flex items-center gap-1.5">
                                                            <input type="checkbox" name="is_highlighted" value="1" {{ $schedule->is_highlighted ? 'checked' : '' }} class="rounded text-purple-600" />
                                                            <span>Highlight</span>
                                                        </label>
                                                        <label class="flex items-center gap-1.5">
                                                            <input type="checkbox" name="is_active" value="1" {{ $schedule->is_active ? 'checked' : '' }} class="rounded text-purple-600" />
                                                            <span>Aktif</span>
                                                        </label>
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
                                        <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada tahapan seleksi yang ditambahkan.</td>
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
