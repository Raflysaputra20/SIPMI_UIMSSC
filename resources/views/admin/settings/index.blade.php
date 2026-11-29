@extends('layouts.admin')

@section('title', 'Pengaturan Website & Kontak Resmi - Admin')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-16">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Admin</a>
                <span>/</span>
                <span class="text-emerald-700">Pengaturan Website</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900">Pengaturan Umum & Kontak Resmi Portal</h1>
            <p class="text-xs text-slate-500 mt-1">Ubah informasi kontak kampus, alamat, nomor WhatsApp, embed Google Maps, serta teks hero secara dinamis.</p>
        </div>
    </div>

    @include('components.alert')

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf

        <!-- Card 1: Informasi Kontak Resmi -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl p-6 sm:p-8 space-y-5">
            <div class="pb-3 border-b border-slate-100 flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Kontak Resmi & Lokasi Kampus</h2>
                    <p class="text-xs text-slate-500">Ditampilkan pada navbar atas, footer, dan halaman Contact Us.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Utama (Primary Email)</label>
                    <input
                        type="email"
                        name="primary_email"
                        value="{{ old('primary_email', $settings['primary_email'] ?? 'international@uinssc.ac.id') }}"
                        required
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Sekunder / Alternatif</label>
                    <input
                        type="email"
                        name="secondary_email"
                        value="{{ old('secondary_email', $settings['secondary_email'] ?? 'iop@syekhnurjati.ac.id') }}"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"
                    />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp Hotline</label>
                    <input
                        type="text"
                        name="whatsapp_number"
                        value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '+62 812 3456 7890') }}"
                        placeholder="+62 8..."
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 font-mono"
                    />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Telepon Kantor (Telephone)</label>
                    <input
                        type="text"
                        name="phone_number"
                        value="{{ old('phone_number', $settings['phone_number'] ?? '+62 231 481264') }}"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 font-mono"
                    />
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Kantor Lengkap</label>
                <textarea
                    name="office_address"
                    rows="2"
                    required
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"
                >{{ old('office_address', $settings['office_address'] ?? 'Jl. Perjuangan By Pass Sunyaragi, Cirebon, West Java 45132, Indonesia') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">URL Iframe Embed Google Maps</label>
                <input
                    type="text"
                    name="google_maps_url"
                    value="{{ old('google_maps_url', $settings['google_maps_url'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.285816922964!2d108.53696747585501!3d-6.747184266000088!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f1df12c0119e7%3A0xdca353e6f9dca12b!2sUIN%20Siber%20Syekh%20Nurjati%20Cirebon!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid') }}"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 font-mono text-slate-600"
                />
            </div>
        </div>

        <!-- Card 2: Pengaturan Hero Banner & Running Announcement -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl p-6 sm:p-8 space-y-5">
            <div class="pb-3 border-b border-slate-100 flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Hero Banner & Pengumuman Halaman Utama</h2>
                    <p class="text-xs text-slate-500">Teks sambutan yang tampil di beranda depan portal.</p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Utama Hero (Main Headline)</label>
                <input
                    type="text"
                    name="hero_headline"
                    value="{{ old('hero_headline', $settings['hero_headline'] ?? 'International Student Admission 2026/2027') }}"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 font-semibold"
                />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sub-judul Hero (Sub-headline)</label>
                <textarea
                    name="hero_subheadline"
                    rows="2"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500"
                >{{ old('hero_subheadline', $settings['hero_subheadline'] ?? 'Pioneer Your Cyber Islamic Studies at Universitas Islam Negeri Siber Syekh Nurjati Cirebon. Connect with global scholarships and world-class digital pedagogy.') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pengumuman Berjalan (Running Announcement)</label>
                <input
                    type="text"
                    name="running_announcement"
                    value="{{ old('running_announcement', $settings['running_announcement'] ?? 'Registration for Global Excellence Scholarship Batch 2026 is officially OPEN until July 25, 2026!') }}"
                    placeholder="Teks pengumuman penting..."
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 text-emerald-800 font-medium"
                />
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end">
            <button
                type="submit"
                class="px-8 py-3 rounded-2xl bg-gradient-to-r from-[#065f46] to-emerald-600 hover:from-[#044e3a] hover:to-emerald-700 text-white font-bold text-xs shadow-lg transition active:scale-95"
            >
                Simpan Semua Perubahan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
