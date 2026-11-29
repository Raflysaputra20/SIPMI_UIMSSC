@extends('layouts.admin')

@section('title', 'Detail Pesan Masuk - Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-16">
    <!-- Breadcrumbs & Back -->
    <div class="flex items-center justify-between gap-4 mb-6">
        <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 flex items-center gap-1.5 transition">
            <span>&larr;</span>
            <span>Kembali ke Daftar Pesan Masuk</span>
        </a>

        <div class="flex items-center gap-2">
            @if($message->is_replied)
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                    ✓ Sudah Dibalas
                </span>
            @else
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                    ⏳ Belum Dibalas
                </span>
            @endif
        </div>
    </div>

    @include('components.alert')

    <!-- Message Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl overflow-hidden p-6 sm:p-8 space-y-6">
        <!-- Message Header -->
        <div class="pb-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#102852] to-[#044e3a] text-white font-black text-lg flex items-center justify-center shrink-0 shadow-sm">
                    {{ strtoupper(substr($message->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 leading-snug">{{ $message->subject }}</h1>
                    <div class="text-xs text-slate-500 flex flex-wrap items-center gap-2 mt-1">
                        <span class="font-bold text-slate-800">{{ $message->name }}</span>
                        <span>•</span>
                        <a href="mailto:{{ $message->email }}" class="text-emerald-700 hover:underline">{{ $message->email }}</a>
                        @if($message->country_institution)
                            <span>•</span>
                            <span class="text-slate-600">{{ $message->country_institution }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="text-xs text-slate-400 font-mono sm:text-right shrink-0">
                {{ $message->created_at->format('d F Y') }}<br>
                <span class="text-[11px]">{{ $message->created_at->format('H:i:s') }} WIB</span>
            </div>
        </div>

        <!-- Message Body -->
        <div class="bg-slate-50/70 rounded-2xl p-6 border border-slate-200/70">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Isi Pesan:</div>
            <div class="text-sm text-slate-800 leading-relaxed whitespace-pre-line font-normal">
                {{ $message->message }}
            </div>
        </div>

        <!-- Quick Action: Mailto Link -->
        <div class="flex flex-wrap items-center gap-3 pt-2">
            <a
                href="mailto:{{ $message->email }}?subject=Re: {{ rawurlencode($message->subject) }} - UINSSC International Office"
                class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-sm transition inline-flex items-center gap-2"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>Balas Pengirim via Email Aplikasi</span>
            </a>

            <form method="POST" action="{{ route('admin.messages.destroy', $message->id) }}" onsubmit="return confirm('Hapus pesan ini secara permanen?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2.5 rounded-xl text-xs font-bold text-rose-600 hover:text-rose-800 hover:bg-rose-50 transition border border-rose-200">
                    Hapus Pesan
                </button>
            </form>
        </div>

        <!-- Admin Notes & Status Update Form -->
        <div class="pt-6 border-t border-slate-100">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Catatan Internal Admin & Status Korespondensi
            </h3>

            <form method="POST" action="{{ route('admin.messages.update.status', $message->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <textarea
                        name="admin_note"
                        rows="3"
                        placeholder="Tuliskan catatan tindak lanjut staff admin (misal: Sudah dikonfirmasi melalui email pada tanggal 22 Okt oleh Tim Beasiswa)..."
                        class="w-full px-4 py-3 text-xs border border-slate-300 rounded-2xl focus:ring-2 focus:ring-emerald-500"
                    >{{ old('admin_note', $message->admin_note) }}</textarea>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="checkbox"
                            name="is_replied"
                            value="1"
                            {{ old('is_replied', $message->is_replied) ? 'checked' : '' }}
                            class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500"
                        />
                        <span class="text-xs text-slate-700 font-bold">Tandai pesan ini sudah dibalas / ditindaklanjuti</span>
                    </label>

                    <button
                        type="submit"
                        class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition"
                    >
                        Simpan Catatan & Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
