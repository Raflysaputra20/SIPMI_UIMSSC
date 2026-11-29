@extends('layouts.app')

@section('title', 'Penerimaan Mahasiswa Baru Internasional')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-brand-900 via-slate-900 to-slate-900 text-white pt-20 pb-28">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#3490f2_1px,transparent_1px)] [background-size:20px_20px]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-500/20 border border-brand-400/30 text-brand-300 text-xs font-semibold mb-6">
                <span class="w-2 h-2 rounded-full bg-brand-400 animate-pulse"></span>
                International Admissions Portal 2026/2027
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight">
                Raih Gelar Bergengsi Kelas Dunia di Indonesia
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-slate-300 leading-relaxed">
                Gerbang resmi pendaftaran mahasiswa internasional. Nikmati kurikulum berstandar global, fasilitas riset modern, dan kesempatan beasiswa penuh (Full Scholarship).
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-bold text-white bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-500 hover:to-indigo-500 shadow-lg shadow-brand-600/30 transition transform hover:-translate-y-0.5">
                        <span>Daftar Akun Pendaftar</span>
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-bold text-slate-200 bg-white/10 hover:bg-white/20 backdrop-blur-xs border border-white/20 transition">
                        <span>Masuk ke Akun</span>
                    </a>
                @else
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-bold text-white bg-purple-600 hover:bg-purple-700 shadow-lg transition">
                            <span>Buka Dashboard Admin</span>
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @else
                        <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-bold text-white bg-brand-600 hover:bg-brand-700 shadow-lg transition">
                            <span>Lanjutkan Pendaftaran Saya</span>
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @endif
                @endguest
            </div>

            <!-- Fast Highlight Stats -->
            <div class="mt-12 pt-8 border-t border-slate-800 grid grid-cols-2 sm:grid-cols-4 gap-6 text-slate-300">
                <div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-white">45+</div>
                    <div class="text-xs text-slate-400 mt-1">Negara Asal Mahasiswa</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-white">100%</div>
                    <div class="text-xs text-slate-400 mt-1">English Track Program</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-white">Top 500</div>
                    <div class="text-xs text-slate-400 mt-1">QS World Ranking</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-white">3 Skema</div>
                    <div class="text-xs text-slate-400 mt-1">Beasiswa Global</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Admission Flow Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-brand-600 font-bold text-xs uppercase tracking-wider">Tahapan Pendaftaran</span>
            <h2 class="text-3xl font-extrabold text-slate-900 mt-2">Alur Penerimaan yang Mudah & Transparan</h2>
            <p class="text-sm text-slate-600 mt-3">Seluruh proses seleksi dilakukan secara daring melalui sistem portal terpadu.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:shadow-lg transition">
                <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center font-bold text-lg mb-4">1</div>
                <h3 class="font-bold text-slate-900 text-base mb-2">Buat Akun</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Daftarkan email aktif dan lengkapi data profil awal sebagai calon mahasiswa asing.</p>
            </div>
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:shadow-lg transition">
                <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-lg mb-4">2</div>
                <h3 class="font-bold text-slate-900 text-base mb-2">Unggah Berkas</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Unggah scan paspor, ijazah, transkrip nilai, sertifikat bahasa Inggris, dan surat rekomendasi.</p>
            </div>
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:shadow-lg transition">
                <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-lg mb-4">3</div>
                <h3 class="font-bold text-slate-900 text-base mb-2">Verifikasi & Seleksi</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Tim panitia admisi dan dewan program studi memverifikasi kelayakan akademik pendaftar.</p>
            </div>
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:shadow-lg transition">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-lg mb-4">4</div>
                <h3 class="font-bold text-slate-900 text-base mb-2">Unduh LoA Resmi</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Unduh Surat Penerimaan Resmi (Letter of Acceptance) untuk pengurusan visa pelajar Indonesia.</p>
            </div>
        </div>
    </div>
</section>

<!-- Quick Navigation Banner -->
<section class="py-12 bg-slate-100 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Ingin mempelajari program studi dan beasiswa?</h3>
            <p class="text-sm text-slate-600">Telusuri daftar program studi sarjana internasional dan syarat beasiswa penuh.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('public.prodi') }}" class="px-4 py-2.5 bg-white border border-slate-300 hover:bg-slate-50 rounded-xl text-sm font-semibold text-slate-700 transition">
                Lihat Program Studi
            </a>
            <a href="{{ route('public.beasiswa') }}" class="px-4 py-2.5 bg-brand-600 hover:bg-brand-700 rounded-xl text-sm font-semibold text-white transition">
                Info Beasiswa
            </a>
        </div>
    </div>
</section>
@endsection
