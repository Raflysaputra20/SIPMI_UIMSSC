@extends('layouts.app')

@section('title', 'Berita & Pengumuman Penerimaan')

@section('content')
<div class="py-12 bg-slate-50 min-h-[calc(100vh-16rem)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-12">
            <span class="text-brand-600 font-bold text-xs uppercase tracking-wider">News & Updates</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Berita & Informasi Terkini</h1>
            <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                Kabar terbaru seputar kehidupan kampus internasional, panduan visa, dan informasi kebijakan imigrasi Indonesia bagi mahasiswa asing.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition">
                <div class="h-44 bg-gradient-to-tr from-brand-600 to-indigo-700 p-6 flex flex-col justify-end text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-brand-200">Pengumuman Resmi</span>
                    <h2 class="text-base font-bold mt-1">Pembukaan Pendaftaran Mahasiswa Asing Gelombang 2</h2>
                </div>
                <div class="p-6">
                    <p class="text-xs text-slate-500 mb-3">15 Maret 2026 • Tim Admisi Internasional</p>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Pendaftaran gelombang reguler tahun akademik 2026/2027 resmi dibuka secara online untuk seluruh program studi sarjana.
                    </p>
                </div>
            </article>

            <article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition">
                <div class="h-44 bg-gradient-to-tr from-purple-600 to-brand-700 p-6 flex flex-col justify-end text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-purple-200">Panduan Imigrasi</span>
                    <h2 class="text-base font-bold mt-1">Panduan Pengurusan Visa Pelajar (C316) Tahun 2026</h2>
                </div>
                <div class="p-6">
                    <p class="text-xs text-slate-500 mb-3">02 Maret 2026 • Kantor Urusan Internasional</p>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        KUI memfasilitasi rekomendasi Study Permit dari Kemendikbudristek dan e-Visa tinggal terbatas bagi mahasiswa baru.
                    </p>
                </div>
            </article>

            <article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition">
                <div class="h-44 bg-gradient-to-tr from-emerald-600 to-teal-700 p-6 flex flex-col justify-end text-white">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-200">Kehidupan Kampus</span>
                    <h2 class="text-base font-bold mt-1">International Student Cultural Camp & Festival</h2>
                </div>
                <div class="p-6">
                    <p class="text-xs text-slate-500 mb-3">20 Februari 2026 • Asosiasi Mahasiswa Asing</p>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Rangkaian pengenalan budaya Indonesia dan kehangatan komunitas multikultural di lingkungan universitas.
                    </p>
                </div>
            </article>
        </div>
    </div>
</div>
@endsection
