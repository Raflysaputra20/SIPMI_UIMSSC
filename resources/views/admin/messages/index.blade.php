@extends('layouts.admin')

@section('title', 'Pesan Masuk & Pertanyaan Tamu - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-16">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Admin</a>
                <span>/</span>
                <span class="text-emerald-700">Pesan Masuk</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900">Pusat Pesan & Pertanyaan Tamu</h1>
            <p class="text-xs text-slate-500 mt-1">Daftar pertanyaan dan korespondensi masuk dari formulir halaman "Contact Us".</p>
        </div>

        <!-- Filter Status Tabs -->
        <div class="flex items-center gap-2 bg-white p-1 rounded-xl border border-slate-200 text-xs">
            <a href="{{ route('admin.messages.index') }}" class="px-3 py-1.5 rounded-lg font-semibold {{ !request('status') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}">
                Semua Pesan
            </a>
            <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}" class="px-3 py-1.5 rounded-lg font-semibold {{ request('status') === 'unread' ? 'bg-rose-600 text-white' : 'text-slate-600 hover:text-slate-900' }}">
                Belum Dibaca ({{ $unreadCount }})
            </a>
            <a href="{{ route('admin.messages.index', ['status' => 'unreplied']) }}" class="px-3 py-1.5 rounded-lg font-semibold {{ request('status') === 'unreplied' ? 'bg-amber-600 text-white' : 'text-slate-600 hover:text-slate-900' }}">
                Belum Dibalas
            </a>
        </div>
    </div>

    @include('components.alert')

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Pengirim</th>
                        <th class="py-3 px-4">Subjek & Cuplikan Pesan</th>
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($messages as $msg)
                        <tr class="hover:bg-slate-50/70 transition {{ ! $msg->is_read ? 'bg-emerald-50/30 font-semibold' : '' }}">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $msg->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $msg->email }}</div>
                                @if($msg->country_institution)
                                    <div class="text-[10px] text-slate-400 font-medium">{{ $msg->country_institution }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900 leading-snug line-clamp-1">{{ $msg->subject }}</div>
                                <div class="text-[11px] text-slate-500 line-clamp-1 font-normal mt-0.5">{{ $msg->message }}</div>
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap text-slate-500 text-[11px]">
                                {{ $msg->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    @if(! $msg->is_read)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-rose-100 text-rose-800">
                                            Baru
                                        </span>
                                    @endif
                                    @if($msg->is_replied)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                                            Dibalas
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-100 text-amber-800">
                                            Menunggu Balasan
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('admin.messages.show', $msg->id) }}" class="px-2.5 py-1 text-xs font-bold text-emerald-700 hover:text-emerald-900 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition inline-block">
                                    Buka Pesan &rarr;
                                </a>
                                <form method="POST" action="{{ route('admin.messages.destroy', $msg->id) }}" onsubmit="return confirm('Hapus pesan dari {{ $msg->name }}?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 text-xs font-semibold text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 text-xs">
                                Tidak ada pesan masuk yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($messages->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
