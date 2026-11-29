@extends('layouts.app')

@section('title', 'International Admission - UIN Siber Syekh Nurjati Cirebon')

@section('content')
<!-- Hero / Header Breadcrumb Banner (Full width container with standard padding) -->
<div class="w-full bg-gradient-to-r from-emerald-900 via-[#065f46] to-teal-950 text-white py-8 border-b border-emerald-800/60 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-emerald-200 mb-1">
                <span>International Office Portal (IOP)</span>
                <span>/</span>
                <span class="text-white font-semibold">International Admission</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Portal Penerimaan Mahasiswa Asing</h2>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            @if(isset($activePeriod) && $activePeriod)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-800/80 text-emerald-100 border border-emerald-600/50 whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ $activePeriod->clean_intake_label }}
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-800/80 text-amber-100 border border-amber-600/50 whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    Admissions Closed
                </span>
            @endif
        </div>
    </div>
</div>

<!-- Main 2-Column Responsive Section (Locked inside container, zero overflow) -->
<section class="py-12 lg:py-16 bg-gray-50 min-h-[calc(100vh-20rem)] overflow-x-hidden w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start w-full">

            <!-- ================= KOLOM KIRI (7/12) ================= -->
            <div class="lg:col-span-7 w-full space-y-8">

                <!-- Header / Logo: ID Card Document Icon + Big Title -->
                <div class="flex items-start sm:items-center gap-4 sm:gap-5 pb-6 border-b border-slate-200/90 w-full">
                    <div class="shrink-0 w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-[#065f46] to-[#047857] text-white flex items-center justify-center shadow-lg shadow-emerald-950/20 ring-4 ring-emerald-100">
                        <!-- ID Card Document Icon -->
                        <svg class="w-9 h-9 sm:w-11 sm:h-11" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.364a4.125 4.125 0 0 0-6.338 0 .75.75 0 0 0 .544 1.261h5.25a.75.75 0 0 0 .544-1.261Z" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-[#065f46] mb-1.5">
                            Office of International Affairs
                        </span>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                            International Admission
                        </h1>
                        <p class="text-xs sm:text-sm font-medium text-slate-500 mt-1.5">
                            UIN Siber Syekh Nurjati Cirebon (Cyber Islamic University)
                        </p>
                    </div>
                </div>

                <!-- Deskripsi Pembuka & Beasiswa Coverage Card -->
                <div class="bg-white rounded-2xl p-6 sm:p-7 border border-emerald-100 shadow-xs relative overflow-hidden w-full">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-[#065f46]"></div>
                    <p class="text-slate-700 text-sm sm:text-base leading-relaxed font-normal">
                        {{ $introText ?? 'International Admission is a special for foreign students. UIN Siber Syekh Nurjati Cirebon provides with scholarship for eligible applicants covering: free enrollment, training of Bahasa Indonesia, tuition fee, examination fee and dormitory.' }}
                    </p>

                    <!-- Poin-poin Benefit Beasiswa -->
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#065f46] block mb-3">
                            Coverage of International Scholarship:
                        </span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach ($scholarshipPerks as $perk)
                                <div class="flex items-center gap-2 text-xs font-semibold text-slate-800">
                                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-[#065f46] flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                    <span>{{ $perk }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Bagian Requirements (1 sampai 10) -->
                <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/80 shadow-xs w-full">
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="w-8 h-8 rounded-xl bg-emerald-100 text-[#065f46] flex items-center justify-center font-bold">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                                Requirements
                            </h2>
                        </div>
                        <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full whitespace-nowrap">
                            {{ count($requirements) }} Persyaratan Dokumen
                        </span>
                    </div>

                    <!-- Dynamic Numbered List -->
                    <ol class="space-y-3.5 w-full">
                        @foreach ($requirements as $index => $req)
                            @php
                                $title = is_object($req) ? $req->title : $req;
                                $desc = is_object($req) ? $req->description : null;
                                $isMandatory = is_object($req) ? $req->is_mandatory : true;
                            @endphp
                            <li class="flex items-start gap-3.5 p-3 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-200/80 w-full">
                                <span class="shrink-0 w-7 h-7 rounded-lg bg-[#065f46] text-white flex items-center justify-center font-bold text-xs shadow-xs mt-0.5">
                                    {{ $index + 1 }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-sm font-semibold text-slate-900 leading-relaxed pt-0.5">
                                            {{ $title }}
                                        </span>
                                        @if (! $isMandatory)
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 uppercase">Optional</span>
                                        @endif
                                    </div>
                                    @if ($desc)
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $desc }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

            </div>

            <!-- ================= KOLOM KANAN (5/12) ================= -->
            <div class="lg:col-span-5 w-full space-y-6 lg:sticky lg:top-28">

                <!-- Header Schedule -->
                <div class="flex items-center justify-between w-full">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-[#065f46] text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Schedule</h2>
                    </div>
                    <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider bg-emerald-100 px-2.5 py-0.5 rounded-full whitespace-nowrap">
                        Admission Timeline
                    </span>
                </div>

                <!-- Kotak / Card Jadwal (Card timeline border-emerald-600 w-full) -->
                <div class="bg-white rounded-2xl border border-emerald-600 overflow-hidden shadow-sm w-full">
                    <div class="bg-gradient-to-r from-[#065f46] to-emerald-800 px-5 py-3.5 text-white flex items-center justify-between w-full">
                        <span class="text-xs font-bold uppercase tracking-wider">Tahapan / Stage</span>
                        <span class="text-xs font-bold uppercase tracking-wider">Jadwal / Status</span>
                    </div>

                    <div class="divide-y divide-emerald-100 w-full">
                        @foreach ($schedules as $sched)
                            @php
                                $isHighlighted = (bool) (data_get($sched, 'is_highlighted') ?? data_get($sched, 'highlight', false));
                                $stageName = data_get($sched, 'stage_name') ?? data_get($sched, 'stage', '');
                                $dateLabel = data_get($sched, 'date_label') ?? data_get($sched, 'date', 'TBA');
                            @endphp
                            <div class="p-3.5 sm:p-4 flex items-center justify-between gap-3 w-full {{ $isHighlighted ? 'bg-emerald-50/60' : 'bg-white hover:bg-slate-50' }} transition">
                                <div class="flex items-start gap-2.5 min-w-0 flex-1">
                                    <span class="w-2 h-2 rounded-full {{ $isHighlighted ? 'bg-[#065f46]' : 'bg-slate-300' }} mt-1.5 shrink-0"></span>
                                    <span class="text-xs sm:text-sm font-semibold {{ $isHighlighted ? 'text-[#065f46]' : 'text-slate-800' }} leading-snug">
                                        {{ $stageName }}
                                    </span>
                                </div>
                                <div class="shrink-0">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold whitespace-nowrap {{ $isHighlighted ? 'bg-[#065f46] text-white shadow-xs' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                                        {{ $dateLabel }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tombol Aksi: Registration / Apply Now (w-full) -->
                <div class="w-full">
                    @if(isset($activePeriod) && $activePeriod && $activePeriod->registration_status === 'upcoming')
                        <div class="p-5 rounded-2xl bg-blue-50 border border-blue-200 text-blue-900 text-center space-y-2 shadow-xs">
                            <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 text-blue-700 mx-auto">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="font-bold text-sm text-blue-900">Pendaftaran Akan Segera Dibuka (Upcoming Intake)</h3>
                            <p class="text-xs text-blue-700 leading-relaxed max-w-xs mx-auto">
                                Pendaftaran untuk periode {{ $activePeriod->name }} dibuka pada {{ $activePeriod->start_date ? $activePeriod->start_date->translatedFormat('d F Y') : '-' }}. Silakan persiapkan berkas persyaratan Anda.
                            </p>
                        </div>
                    @elseif((isset($isRegistrationClosed) && $isRegistrationClosed) || (isset($activePeriod) && $activePeriod && $activePeriod->registration_status === 'closed'))
                        <div class="p-5 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 text-center space-y-2 shadow-xs">
                            <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-amber-100 text-amber-700 mx-auto">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <h3 class="font-bold text-sm text-amber-900">Pendaftaran Resmi Ditutup (Registration Closed)</h3>
                            <p class="text-xs text-amber-700 leading-relaxed max-w-xs mx-auto">
                                Mohon maaf, pendaftaran mahasiswa internasional untuk periode ini telah resmi ditutup. Silakan pantau berkala situs ini untuk pembukaan gelombang berikutnya.
                            </p>
                        </div>
                    @else
                        @guest
                            <a
                                href="{{ route('register') }}"
                                class="w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl text-base font-bold text-white bg-[#065f46] hover:bg-[#044e3a] active:bg-[#003d33] shadow-lg shadow-emerald-900/25 hover:shadow-xl hover:shadow-emerald-900/35 transition transform hover:-translate-y-0.5 active:scale-[0.99] text-center"
                            >
                                <span>Start Application</span>
                                <span class="text-xl leading-none">&rarr;</span>
                            </a>
                        @else
                            @if (Auth::user()->isMahasiswa())
                                <a
                                    href="{{ route('mahasiswa.dashboard') }}"
                                    class="w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl text-base font-bold text-white bg-[#065f46] hover:bg-[#044e3a] shadow-lg shadow-emerald-900/25 transition text-center"
                                >
                                    <span>Lanjutkan di Portal Mahasiswa</span>
                                    <span class="text-xl leading-none">&rarr;</span>
                                </a>
                            @else
                                <a
                                    href="{{ route('admin.dashboard') }}"
                                    class="w-full flex items-center justify-center gap-2 py-3.5 px-6 rounded-2xl text-base font-bold text-white bg-purple-700 hover:bg-purple-800 shadow-lg transition text-center"
                                >
                                    <span>Buka Panel Admin</span>
                                    <span class="text-xl leading-none">&rarr;</span>
                                </a>
                            @endif
                        @endguest

                        <p class="text-center text-xs text-slate-500 mt-2.5">
                            Akun pendaftaran Anda akan langsung aktif untuk melengkapi berkas & biodata.
                        </p>
                    @endif
                </div>

                <!-- Info Help Desk Card -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-2xs space-y-3 w-full">
                    <div class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#065f46]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        International Office Desk
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Butuh bantuan seputar dokumen terjemahan, visa pelajar (Study Permit), atau program beasiswa? Hubungi tim admisi kami:
                    </p>
                    <div class="pt-2 border-t border-slate-100 flex flex-col gap-1.5 text-xs text-slate-700 font-medium">
                        <span class="flex items-center gap-2">
                            <span class="text-[#065f46] font-bold">Email:</span> international@uinssc.ac.id
                        </span>
                        <span class="flex items-center gap-2">
                            <span class="text-[#065f46] font-bold">Portal:</span> https://international.uinssc.ac.id
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
