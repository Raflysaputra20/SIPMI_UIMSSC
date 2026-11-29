@extends('layouts.app')

@section('title', 'Lengkapi Formulir Biodata - Portal Mahasiswa')

@section('content')
<div class="py-10 bg-slate-100 min-h-[calc(100vh-16rem)]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb & Title -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#065f46] hover:underline mb-1">
                    &larr; Kembali ke Dashboard Portal
                </a>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Formulir Biodata Calon Mahasiswa Asing</h1>
                <p class="text-xs text-slate-500">Pastikan penulisan nama dan nomor paspor identik dengan dokumen paspor resmi Anda.</p>
            </div>
            <span class="text-xs font-mono font-bold px-3 py-1 bg-white border border-slate-200 rounded-lg text-[#065f46]">
                {{ $application->application_number }}
            </span>
        </div>

        @include('components.alert')

        <!-- Profile Form Card -->
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 shadow-xs">
            <form method="POST" action="{{ route('mahasiswa.profile.update') }}" class="space-y-6">
                @csrf

                <!-- Section 1: Data Identitas Pribadi -->
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-[#065f46] pb-2 border-b border-slate-100 mb-4 flex items-center gap-2">
                        <span>1. Data Identitas Sesuai Paspor</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Full Name -->
                        <div class="sm:col-span-2">
                            <label for="full_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nama Lengkap (Full Name as in Passport) <span class="text-rose-500">*</span>
                            </label>
                            <input
                                id="full_name"
                                name="full_name"
                                type="text"
                                required
                                value="{{ old('full_name', $application->full_name) }}"
                                placeholder="e.g. Ahmad Al-Mansoor"
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-[#065f46] transition"
                            >
                        </div>

                        <!-- Passport Number -->
                        <div>
                            <label for="passport_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nomor Paspor (Passport Number) <span class="text-rose-500">*</span>
                            </label>
                            <input
                                id="passport_number"
                                name="passport_number"
                                type="text"
                                required
                                value="{{ old('passport_number', $application->passport_number) }}"
                                placeholder="e.g. A12345678"
                                class="w-full px-3.5 py-2.5 text-sm font-mono rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-[#065f46] transition uppercase"
                            >
                        </div>

                        <!-- Country of Origin (ISO Country List Dropdown) -->
                        <div>
                            <label for="country_of_origin" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Negara Asal / Kewarganegaraan (Nationality) <span class="text-rose-500">*</span>
                            </label>
                            <select
                                id="country_of_origin"
                                name="country_of_origin"
                                required
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-[#065f46] transition bg-white"
                            >
                                <option value="">-- Pilih Negara Asal (Select Country) --</option>
                                @foreach(\App\Models\Application::COUNTRIES as $countryName)
                                    <option
                                        value="{{ $countryName }}"
                                        {{ old('country_of_origin', $application->country_of_origin) === $countryName ? 'selected' : '' }}
                                    >
                                        {{ $countryName }}
                                    </option>
                                @endforeach
                            </select>
                            @error('country_of_origin')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date of Birth -->
                        <div>
                            <label for="date_of_birth" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Tanggal Lahir (Date of Birth) <span class="text-rose-500">*</span>
                            </label>
                            <input
                                id="date_of_birth"
                                name="date_of_birth"
                                type="date"
                                required
                                value="{{ old('date_of_birth', optional($application->date_of_birth)->format('Y-m-d')) }}"
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-[#065f46] transition"
                            >
                        </div>

                        <!-- Gender -->
                        <div>
                            <label for="gender" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Jenis Kelamin (Gender) <span class="text-rose-500">*</span>
                            </label>
                            <select
                                id="gender"
                                name="gender"
                                required
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-[#065f46] transition bg-white"
                            >
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="male" {{ old('gender', $application->gender) === 'male' ? 'selected' : '' }}>Laki-laki (Male)</option>
                                <option value="female" {{ old('gender', $application->gender) === 'female' ? 'selected' : '' }}>Perempuan (Female)</option>
                            </select>
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label for="phone_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nomor Telepon / WhatsApp (Aktif) <span class="text-rose-500">*</span>
                            </label>
                            <input
                                id="phone_number"
                                name="phone_number"
                                type="text"
                                required
                                value="{{ old('phone_number', $application->phone_number) }}"
                                placeholder="+20 100 123 4567"
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-[#065f46] transition"
                            >
                        </div>

                        <!-- Residential Address in Home Country -->
                        <div class="sm:col-span-2">
                            <label for="address" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Alamat Asal di Negara Asal (Home Country Address) <span class="text-rose-500">*</span>
                            </label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                required
                                placeholder="Alamat lengkap tempat tinggal di negara asal..."
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-[#065f46] transition"
                            >{{ old('address', $application->address) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pilihan Program Studi di UINSSC -->
                <div class="pt-6 border-t border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-slate-100 mb-4">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-[#065f46] flex items-center gap-2">
                            <span>2. Pilihan Jenjang & Program Studi</span>
                        </h2>
                        @if(isset($activePeriod) && $activePeriod)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Intake: {{ $activePeriod->name }}
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Degree Level -->
                        <div>
                            <label for="degree_level" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Jenjang Pendidikan (Degree Level) <span class="text-rose-500">*</span>
                            </label>
                            <select
                                id="degree_level"
                                name="degree_level"
                                required
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-[#065f46] transition bg-white"
                            >
                                <option value="Bachelor" {{ old('degree_level', $application->degree_level) === 'Bachelor' ? 'selected' : '' }}>Sarjana S1 (Bachelor Degree)</option>
                                <option value="Cyber PJJ" {{ old('degree_level', $application->degree_level) === 'Cyber PJJ' ? 'selected' : '' }}>Cyber PJJ (Full Distance Learning)</option>
                                <option value="Master" {{ old('degree_level', $application->degree_level) === 'Master' ? 'selected' : '' }}>Magister S2 (Master Degree)</option>
                                <option value="Doctorate" {{ old('degree_level', $application->degree_level) === 'Doctorate' ? 'selected' : '' }}>Doktor S3 (Doctorate Degree)</option>
                            </select>
                        </div>

                        <!-- Study Program Selection -->
                        <div>
                            <label for="study_program_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Program Studi Pilihan (Study Program) <span class="text-rose-500">*</span>
                            </label>
                            <select
                                id="study_program_id"
                                name="study_program_id"
                                required
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-[#065f46] transition bg-white"
                            >
                                <option value="">-- Pilih Program Studi yang Dibuka --</option>
                                @forelse ($programs as $prog)
                                    @php
                                        $quotaText = isset($prog->pivot->quota) ? ' [Kuota: ' . $prog->pivot->quota . ']' : '';
                                    @endphp
                                    <option value="{{ $prog->id }}" {{ (int) old('study_program_id', $application->study_program_id) === $prog->id ? 'selected' : '' }}>
                                        [{{ $prog->degree_level }}] {{ $prog->name }} ({{ $prog->faculty }}){{ $quotaText }}
                                    </option>
                                @empty
                                    <option value="" disabled>Pendaftaran ditutup (Tidak ada prodi dibuka)</option>
                                @endforelse
                            </select>
                            <p class="text-[11px] text-slate-500 mt-1">
                                *Hanya program studi yang dibuka pada periode intake aktif yang ditampilkan.
                            </p>
                        </div>
                    </div>
                </div>



                <!-- Action Button -->
                <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('mahasiswa.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-[#065f46] hover:bg-[#044e3a] shadow-md shadow-emerald-900/20 transition active:scale-95"
                    >
                        Simpan & Lanjut ke Unggah Dokumen &rarr;
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
