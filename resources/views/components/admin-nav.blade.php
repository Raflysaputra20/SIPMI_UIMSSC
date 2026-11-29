<div class="bg-white border-b border-slate-200 sticky top-16 z-20 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between overflow-x-auto py-2.5 gap-2 scrollbar-none">
            <div class="flex items-center space-x-1 sm:space-x-2">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="px-3.5 py-1.5 text-xs font-bold rounded-lg transition whitespace-nowrap {{ request()->routeIs('admin.dashboard') ? 'bg-purple-100 text-purple-900 font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </span>
                </a>

                <a
                    href="{{ route('admin.applications.index') }}"
                    class="px-3.5 py-1.5 text-xs font-bold rounded-lg transition whitespace-nowrap {{ request()->routeIs('admin.applications.*') ? 'bg-emerald-100 text-emerald-900 font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Seleksi Mahasiswa
                    </span>
                </a>

                <a
                    href="{{ route('admin.periods.index') }}"
                    class="px-3.5 py-1.5 text-xs font-bold rounded-lg transition whitespace-nowrap {{ request()->routeIs('admin.periods.*') ? 'bg-emerald-100 text-emerald-900 font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Periode & Gelombang
                    </span>
                </a>

                <a
                    href="{{ route('admin.schedules.index') }}"
                    class="px-3.5 py-1.5 text-xs font-bold rounded-lg transition whitespace-nowrap {{ request()->routeIs('admin.schedules.*') ? 'bg-purple-100 text-purple-900 font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Jadwal Seleksi
                    </span>
                </a>

                <a
                    href="{{ route('admin.programs.index') }}"
                    class="px-3.5 py-1.5 text-xs font-bold rounded-lg transition whitespace-nowrap {{ request()->routeIs('admin.programs.*') ? 'bg-purple-100 text-purple-900 font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Program Studi
                    </span>
                </a>

                <a
                    href="{{ route('admin.scholarships.index') }}"
                    class="px-3.5 py-1.5 text-xs font-bold rounded-lg transition whitespace-nowrap {{ request()->routeIs('admin.scholarships.*') ? 'bg-purple-100 text-purple-900 font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Beasiswa
                    </span>
                </a>

                <a
                    href="{{ route('admin.posts.index') }}"
                    class="px-3.5 py-1.5 text-xs font-bold rounded-lg transition whitespace-nowrap {{ request()->routeIs('admin.posts.*') ? 'bg-purple-100 text-purple-900 font-extrabold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
                >
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        Berita & Pengumuman
                    </span>
                </a>
            </div>

            <div class="hidden md:flex items-center gap-2 pl-2 border-l border-slate-200 text-xs text-slate-500">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>Server Online</span>
            </div>
        </div>
    </div>
</div>
