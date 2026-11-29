@extends('layouts.app')

@section('title', 'Persyaratan Pendaftaran Mahasiswa Asing')

@section('content')
<div class="py-12 bg-slate-50 min-h-[calc(100vh-16rem)]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <span class="text-brand-600 font-bold text-xs uppercase tracking-wider">Admission Requirements</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Persyaratan & Dokumen Pendaftaran</h1>
            <p class="text-sm text-slate-600 mt-2">Pastikan seluruh dokumen telah diterjemahkan ke dalam Bahasa Inggris atau Bahasa Indonesia oleh penerjemah tersumpah (Sworn Translator).</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Academic Requirements -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold">1</span>
                    <h2 class="text-lg font-bold text-slate-900">Persyaratan Akademik</h2>
                </div>
                <ul class="space-y-3 text-xs text-slate-600 leading-relaxed list-disc list-inside">
                    <li>Ijazah SMA / High School Certificate atau sederajat yang telah dilegalisasi.</li>
                    <li>Transkrip nilai akademik 3 tahun terakhir (min. rata-rata IPK 3.00 dari skala 4.00 atau setara 80%).</li>
                    <li>Sertifikat kemampuan bahasa Inggris: TOEFL iBT min. 75, IELTS min. 6.0, atau Duolingo English Test min. 100.</li>
                    <li>Surat motivasi (Motivation Letter / Statement of Purpose) maksimal 500 kata.</li>
                    <li>Surat rekomendasi akademik dari kepala sekolah atau guru pembimbing (1 buah).</li>
                </ul>
            </div>

            <!-- Immigration Requirements -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold">2</span>
                    <h2 class="text-lg font-bold text-slate-900">Dokumen Imigrasi & Finansial</h2>
                </div>
                <ul class="space-y-3 text-xs text-slate-600 leading-relaxed list-disc list-inside">
                    <li>Scan Paspor Berwarna (Halaman biodata) dengan masa berlaku minimal 18 bulan ke depan.</li>
                    <li>Pas foto resmi terbaru berlatar belakang merah (format JPG/PNG maks. 2MB).</li>
                    <li>Surat Keterangan Sehat (Health Certificate) bebas penyakit menular.</li>
                    <li>Bukti Rekening Koran (Financial Statement) atau surat penjaminan sponsor min. USD 2.000.</li>
                    <li>Surat pernyataan tidak bekerja selama studi dan taat hukum Indonesia.</li>
                </ul>
            </div>
        </div>

        <div class="mt-8 p-6 bg-brand-50 border border-brand-200 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-brand-900 text-sm">Sudah menyiapkan seluruh dokumen di atas?</h3>
                <p class="text-xs text-brand-700 mt-0.5">Segera buat akun pendaftaran Anda sebelum batas waktu gelombang berakhir.</p>
            </div>
            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl font-bold text-xs text-white bg-brand-600 hover:bg-brand-700 transition">
                Daftar Sekarang
            </a>
        </div>
    </div>
</div>
@endsection
