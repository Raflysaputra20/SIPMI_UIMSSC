@extends('layouts.admin')

@section('title', 'Ubah Periode Akademik - IOP UINSSC')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.periods.index') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-slate-800 font-semibold transition">
            ← Kembali ke Daftar Periode
        </a>
        <a href="{{ route('admin.periods.configure', $period->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">
            ⚙ Buka Konfigurasi Lengkap
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-base font-bold text-slate-900">Ubah Data Periode Akademik</h1>
                    <p class="text-xs text-slate-500">{{ $period->name }}</p>
                </div>
            </div>
            @if($period->is_active)
                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black border border-emerald-300">
                    AKTIF SAAT INI
                </span>
            @endif
        </div>

        <form action="{{ route('admin.periods.update', $period->id) }}" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            @method('PUT')

            <!-- 1. Nama Periode -->
            <div>
                <label for="name" class="block font-semibold text-slate-700 mb-1.5">
                    Nama Periode <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $period->name) }}"
                    placeholder="Contoh: Tahun Akademik 2026/2027"
                    required
                    maxlength="100"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition shadow-xs"
                >
                @error('name')
                    <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Rentang Tanggal Pendaftaran -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="start_date" class="block font-semibold text-slate-700 mb-1.5">
                        Tanggal Mulai (Buka) <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="{{ old('start_date', $period->start_date ? $period->start_date->format('Y-m-d') : '') }}"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition shadow-xs"
                    >
                    @error('start_date')
                        <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="end_date" class="block font-semibold text-slate-700 mb-1.5">
                        Tanggal Selesai (Tutup) <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="{{ old('end_date', $period->end_date ? $period->end_date->format('Y-m-d') : '') }}"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition shadow-xs"
                    >
                    @error('end_date')
                        <p class="mt-1 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- 3. Status Periode (Toggle Switch / Checkbox) -->
            <div class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 bg-slate-50/70">
                <div class="pr-3">
                    <span class="block text-xs font-semibold text-slate-800">Set sebagai Periode Aktif</span>
                    <span class="block text-[11px] text-slate-500 mt-0.5">Hanya satu periode yang aktif dalam satu waktu.</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input 
                        type="checkbox" 
                        name="is_active" 
                        value="1" 
                        {{ old('is_active', $period->is_active) ? 'checked' : '' }}
                        class="sr-only peer"
                    >
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                </label>
            </div>

            <!-- 4. Footer Action -->
            <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-slate-100">
                <a href="{{ route('admin.periods.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium text-xs transition">
                    Batal
                </a>
                <button
                    type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-xl text-xs transition shadow-sm"
                >
                    Simpan Periode
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
