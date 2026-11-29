@extends('layouts.app')

@section('title', 'Meet Our Team - International Office UINSSC')

@section('content')
<!-- ========================================================
     HERO BANNER
     ======================================================== -->
<section class="relative bg-gradient-to-br from-[#1e3a5f] via-[#102a45] to-[#065f46] text-white py-16 lg:py-24 overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-medium text-emerald-200/80 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <span class="text-white/40">/</span>
            <span class="text-white/60">About Us</span>
            <span class="text-white/40">/</span>
            <span class="text-white font-semibold">International Office Team</span>
        </nav>

        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-semibold mb-4 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                People Behind the Global Mission
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight mb-4">
                Meet Our International Office Team
            </h1>
            <p class="text-base sm:text-lg text-slate-200 font-light leading-relaxed mb-6">
                Dedicated professionals supporting your academic, cross-cultural, and immigration journey at UIN Siber Syekh Nurjati Cirebon.
            </p>
        </div>
    </div>
</section>

<!-- ========================================================
     TEAM MEMBERS GRID SECTION
     ======================================================== -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100/70 px-3 py-1 rounded-full">Leadership & Staff</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-2">
                Guiding Your International Experience
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                From your initial admission inquiry to your graduation day, our team is committed to delivering seamless assistance at every stage.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

            <!-- 1. Head / Director -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs hover:border-emerald-300 hover:shadow-xl transition duration-300 overflow-hidden flex flex-col justify-between group">
                <div class="p-6">
                    <!-- Photo / Avatar Silhouette -->
                    <div class="relative w-full aspect-square rounded-2xl bg-gradient-to-tr from-[#1e3a5f] to-emerald-700 flex items-center justify-center text-white mb-5 overflow-hidden shadow-inner group-hover:scale-[1.02] transition duration-300">
                        <div class="text-center">
                            <span class="text-4xl font-black tracking-wider block">DIR</span>
                            <span class="text-[10px] text-emerald-200 uppercase tracking-widest mt-1 block">Leadership</span>
                        </div>
                        <div class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-black/30 backdrop-blur-md text-[10px] font-bold text-white border border-white/20">
                            Director
                        </div>
                    </div>

                    <div class="text-center sm:text-left">
                        <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block mb-1">Head of International Office</span>
                        <h3 class="text-base font-extrabold text-slate-900 leading-tight">Dr. Lala Bumela, M.Pd.</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Director of IOP UINSSC</p>
                        <p class="text-xs text-slate-600 mt-3 leading-relaxed">
                            Leading institutional internationalization policies, high-level university partnerships, diplomatic relations, and global strategic development.
                        </p>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between text-xs">
                    <a href="mailto:director.iop@uinssc.ac.id" class="text-emerald-700 hover:text-emerald-900 font-bold inline-flex items-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Contact Director</span>
                    </a>
                </div>
            </div>

            <!-- 2. Partnerships Officer -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs hover:border-emerald-300 hover:shadow-xl transition duration-300 overflow-hidden flex flex-col justify-between group">
                <div class="p-6">
                    <!-- Photo / Avatar Silhouette -->
                    <div class="relative w-full aspect-square rounded-2xl bg-gradient-to-tr from-[#102a45] to-[#1e3a5f] flex items-center justify-center text-white mb-5 overflow-hidden shadow-inner group-hover:scale-[1.02] transition duration-300">
                        <div class="text-center">
                            <span class="text-4xl font-black tracking-wider block">MOU</span>
                            <span class="text-[10px] text-blue-200 uppercase tracking-widest mt-1 block">Global Affairs</span>
                        </div>
                        <div class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-black/30 backdrop-blur-md text-[10px] font-bold text-white border border-white/20">
                            Partnerships
                        </div>
                    </div>

                    <div class="text-center sm:text-left">
                        <span class="text-[11px] font-bold text-blue-700 uppercase tracking-wider block mb-1">International Cooperation</span>
                        <h3 class="text-base font-extrabold text-slate-900 leading-tight">Ahmad Fauzi, M.A.</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Partnership & MoU Coordinator</p>
                        <p class="text-xs text-slate-600 mt-3 leading-relaxed">
                            Facilitating bilateral agreements, collaborative research ventures, visiting professor invitations, and international consortium memberships.
                        </p>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between text-xs">
                    <a href="mailto:cooperation.iop@uinssc.ac.id" class="text-blue-700 hover:text-blue-900 font-bold inline-flex items-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Email Officer</span>
                    </a>
                </div>
            </div>

            <!-- 3. Student Mobility & Visa Officer -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs hover:border-emerald-300 hover:shadow-xl transition duration-300 overflow-hidden flex flex-col justify-between group">
                <div class="p-6">
                    <!-- Photo / Avatar Silhouette -->
                    <div class="relative w-full aspect-square rounded-2xl bg-gradient-to-tr from-[#065f46] to-teal-600 flex items-center justify-center text-white mb-5 overflow-hidden shadow-inner group-hover:scale-[1.02] transition duration-300">
                        <div class="text-center">
                            <span class="text-4xl font-black tracking-wider block">VISA</span>
                            <span class="text-[10px] text-teal-100 uppercase tracking-widest mt-1 block">Student Care</span>
                        </div>
                        <div class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-black/30 backdrop-blur-md text-[10px] font-bold text-white border border-white/20">
                            Mobility
                        </div>
                    </div>

                    <div class="text-center sm:text-left">
                        <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block mb-1">Mobility & Immigration</span>
                        <h3 class="text-base font-extrabold text-slate-900 leading-tight">Siti Nurhaliza, S.Hum.</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">International Student Advisor</p>
                        <p class="text-xs text-slate-600 mt-3 leading-relaxed">
                            Guiding foreign applicants through study permit endorsements, Indonesian e-ITAS visas, campus housing allocation, and pastoral student welfare.
                        </p>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between text-xs">
                    <a href="mailto:admission.iop@uinssc.ac.id" class="text-emerald-700 hover:text-emerald-900 font-bold inline-flex items-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Visa Helpdesk</span>
                    </a>
                </div>
            </div>

            <!-- 4. IT & Creative Media Specialist -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs hover:border-emerald-300 hover:shadow-xl transition duration-300 overflow-hidden flex flex-col justify-between group">
                <div class="p-6">
                    <!-- Photo / Avatar Silhouette -->
                    <div class="relative w-full aspect-square rounded-2xl bg-gradient-to-tr from-purple-800 to-indigo-600 flex items-center justify-center text-white mb-5 overflow-hidden shadow-inner group-hover:scale-[1.02] transition duration-300">
                        <div class="text-center">
                            <span class="text-4xl font-black tracking-wider block">TECH</span>
                            <span class="text-[10px] text-purple-200 uppercase tracking-widest mt-1 block">Digital Media</span>
                        </div>
                        <div class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-black/30 backdrop-blur-md text-[10px] font-bold text-white border border-white/20">
                            Digital Media
                        </div>
                    </div>

                    <div class="text-center sm:text-left">
                        <span class="text-[11px] font-bold text-purple-700 uppercase tracking-wider block mb-1">Systems & Publication</span>
                        <h3 class="text-base font-extrabold text-slate-900 leading-tight">Rian Pratama, S.Kom.</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">IT & Media Specialist</p>
                        <p class="text-xs text-slate-600 mt-3 leading-relaxed">
                            Managing the international digital admission system, multi-lingual web portal, international event broadcasting, and digital student outreach.
                        </p>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between text-xs">
                    <a href="mailto:media.iop@uinssc.ac.id" class="text-purple-700 hover:text-purple-900 font-bold inline-flex items-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Tech Support</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========================================================
     CONTACT HELPDESK & OFFICE INFO SECTION
     ======================================================== -->
<section class="py-16 bg-slate-50 border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-8 sm:p-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                        Direct Inquiries & Advising
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        We Are Here to Assist Your Global Journey
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Have questions about entry requirements, student visa processing, scholarship options, or setting up a university partnership MoU? Contact our dedicated helpdesk directly.
                    </p>

                    <div class="pt-4 space-y-2 text-xs text-slate-600">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            </span>
                            <span>Office: Rectorate Building 2nd Floor, International Office Desk, UINSSC Main Campus, Jl. Perjuangan By Pass Sunyaragi, Cirebon, Indonesia.</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <span>Official Email: <strong class="text-slate-900 font-semibold">international@uinssc.ac.id</strong></span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 flex flex-col sm:flex-row lg:flex-col gap-3 justify-center">
                    <!-- WhatsApp Button -->
                    <a
                        href="https://wa.me/6281234567890?text=Hello%20UINSSC%20International%20Office,%20I%20would%20like%20to%20inquire%20about%20international%20admission."
                        target="_blank"
                        rel="noopener"
                        class="w-full py-3.5 px-6 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider transition shadow-md shadow-emerald-950/10 flex items-center justify-center gap-2.5"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.144.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/></svg>
                        <span>Chat via WhatsApp Desk</span>
                    </a>

                    <!-- Email Button -->
                    <a
                        href="mailto:international@uinssc.ac.id"
                        class="w-full py-3.5 px-6 rounded-2xl bg-[#1e3a5f] hover:bg-[#162d4a] text-white font-bold text-xs uppercase tracking-wider transition shadow-md shadow-blue-950/10 flex items-center justify-center gap-2.5"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Send Official Email</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
