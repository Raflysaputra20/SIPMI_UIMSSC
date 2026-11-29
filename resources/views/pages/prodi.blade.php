@extends('layouts.app')

@section('title', 'Informasi Program Studi Internasional')

@section('content')
<div class="py-12 bg-slate-50 min-h-[calc(100vh-16rem)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-12">
            <span class="text-brand-600 font-bold text-xs uppercase tracking-wider">International Degree Programs</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Program Studi Sarjana Internasional</h1>
            <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                Program sarjana dengan pengantar bahasa Inggris penuh, kurikulum terakreditasi internasional (ABET, AACSB, ASIIN), dan fasilitas laboratorium mutakhir.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($programs as $prog)
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md transition">
                    <div class="flex items-start justify-between gap-4 mb-3">
                        <div>
                            <span class="inline-block px-2.5 py-1 rounded-md text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-200 mb-2">
                                {{ $prog['faculty'] }}
                            </span>
                            <h2 class="text-lg font-bold text-slate-900 leading-snug">{{ $prog['name'] }}</h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs text-slate-600 pt-4 border-t border-slate-100 mt-4">
                        <div>
                            <span class="block text-slate-400">Gelar Kelulusan:</span>
                            <span class="font-semibold text-slate-800">{{ $prog['degree'] }}</span>
                        </div>
                        <div>
                            <span class="block text-slate-400">Masa Studi:</span>
                            <span class="font-semibold text-slate-800">{{ $prog['duration'] }}</span>
                        </div>
                        <div>
                            <span class="block text-slate-400">Bahasa Pengantar:</span>
                            <span class="font-semibold text-slate-800">{{ $prog['language'] }}</span>
                        </div>
                        <div>
                            <span class="block text-slate-400">Kuota Asing:</span>
                            <span class="font-semibold text-brand-600">{{ $prog['quota'] }}</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('public.persyaratan') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700">Lihat Syarat & Berkas &rarr;</a>
                        <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-brand-600 hover:bg-brand-700">Daftar Prodi Ini</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
