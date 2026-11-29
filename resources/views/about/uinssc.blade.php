@extends('layouts.app')

@section('title', 'About UIN Siber Syekh Nurjati Cirebon - The First Cyber Islamic University')

@section('content')
<!-- ========================================================
     HERO BANNER
     ======================================================== -->
<section class="relative bg-gradient-to-br from-[#102a45] via-[#1e3a5f] to-[#044e3a] text-white py-16 lg:py-24 overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-medium text-emerald-200/80 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <span class="text-white/40">/</span>
            <span class="text-white/60">About Us</span>
            <span class="text-white/40">/</span>
            <span class="text-white font-semibold">UIN Siber Syekh Nurjati Cirebon</span>
        </nav>

        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-semibold mb-4 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                The First Cyber Islamic University in Indonesia
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight mb-4">
                UIN Siber Syekh Nurjati Cirebon
            </h1>
            <p class="text-base sm:text-lg text-slate-200 font-light leading-relaxed mb-8">
                Synthesizing authentic classical Islamic wisdom with state-of-the-art cyber learning technology to provide borderless, high-quality, and inclusive higher education for the global community.
            </p>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('public.prodi') }}"
                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-emerald-950/20 inline-flex items-center gap-2"
                >
                    <span>View Academic Programs</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a
                    href="{{ route('public.beasiswa') }}"
                    class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs uppercase tracking-wider transition border border-white/20 backdrop-blur-sm inline-flex items-center gap-2"
                >
                    <span>Scholarships & Aid</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     TRANSFORMATION HISTORY & IDENTITY PHILOSOPHY
     ======================================================== -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Narrative -->
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200">
                    A Milestone Transformation
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight leading-snug">
                    From Historic IAIN to the Vanguard of Cyber Higher Education
                </h2>
                <div class="text-slate-600 text-sm leading-relaxed space-y-4">
                    <p>
                        In a historic leap for Indonesian Islamic higher education, <strong class="text-slate-900 font-semibold">IAIN Syekh Nurjati Cirebon</strong> officially transformed into <strong class="text-emerald-800 font-semibold">Universitas Islam Negeri (UIN) Siber Syekh Nurjati Cirebon (UINSSC)</strong> through a landmark presidential regulation mandated by the Ministry of Religious Affairs of the Republic of Indonesia.
                    </p>
                    <p>
                        UINSSC is designated as the government’s flagship cyber university pilot project (PTKIN Siber Percontohan Nasional). This transformation responds directly to the challenges of Society 5.0 and the Fourth Industrial Revolution by offering robust distance learning models, AI-assisted pedagogical ecosystems, and global online classrooms without compromising academic rigor or Islamic ethical foundations.
                    </p>
                    <p>
                        The university is proudly named in honor of <strong class="text-slate-900 font-semibold">Syekh Nurjati</strong> (Syekh Datuk Kahfi), an esteemed 15th-century Sufi scholar, intellectual luminary, and spiritual guide who laid the foundations of Islamic civilization and intercultural openness in the Cirebon Sultanate. Today, his spirit of enlightenment is reborn in a digital form that traverses geographical borders to touch learners across the globe.
                    </p>
                </div>
            </div>

            <!-- Right Visual / Key Fact Box -->
            <div class="lg:col-span-5">
                <div class="bg-gradient-to-br from-slate-900 to-[#1e3a5f] text-white rounded-3xl p-8 shadow-xl relative overflow-hidden space-y-6">
                    <div class="absolute -right-8 -bottom-8 w-44 h-44 bg-emerald-500/10 rounded-full blur-2xl"></div>

                    <div class="border-b border-white/10 pb-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-400">Official Heritage</span>
                        <h3 class="text-xl font-black text-white mt-1">Syekh Nurjati Legacy</h3>
                        <p class="text-xs text-slate-300 mt-1">Wisdom, Faith, and Universal Humanity</p>
                    </div>

                    <div class="space-y-4 text-xs text-slate-200 leading-relaxed">
                        <div class="p-3 bg-white/5 rounded-xl border border-white/10">
                            <h4 class="font-bold text-white text-xs mb-1">Geographical Hub</h4>
                            <p class="text-slate-300">Located in Cirebon, West Java, Indonesia—historically celebrated as a coastal junction of global spice trades and cross-cultural diplomacy.</p>
                        </div>

                        <div class="p-3 bg-white/5 rounded-xl border border-white/10">
                            <h4 class="font-bold text-white text-xs mb-1">Cyber Ecosystem</h4>
                            <p class="text-slate-300">Empowered by an integrated Cyber Campus LMS, micro-credentials, virtual labs, and cloud-based high-availability infrastructure.</p>
                        </div>

                        <div class="p-3 bg-white/5 rounded-xl border border-white/10">
                            <h4 class="font-bold text-white text-xs mb-1">Inclusive Access</h4>
                            <p class="text-slate-300">Empowering underserved communities and international students through affordable, flexible, and accredited degree programs.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     THE THREE PILLARS OF EXCELLENCE (GRID 3 KOLOM)
     ======================================================== -->
<section class="py-16 bg-slate-50 border-y border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100/70 px-3 py-1 rounded-full">Core Pillars</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-2">
                The Three Pillars of UINSSC Excellence
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Guiding our academic curricula, technological innovations, and international engagements.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Pillar 1: Islamic Moderation -->
            <div class="bg-white rounded-2xl p-8 border border-slate-200/90 shadow-xs hover:border-emerald-300 hover:shadow-lg transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold mb-6">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider bg-emerald-50 px-2 py-0.5 rounded">Pillar 1</span>
                    <h3 class="text-lg font-bold text-slate-900 mt-2 mb-3">
                        Islamic Moderation & Ethical Values
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Rooted in the principles of <em>Wasathiyyah Islam</em> (religious moderation), UINSSC champions balance, tolerance, universal empathy, and peaceful coexistence. We equip graduates with moral integrity and progressive Islamic thought capable of addressing contemporary global socio-religious challenges.
                    </p>
                </div>
                <div class="pt-6 mt-6 border-t border-slate-100 text-xs font-semibold text-emerald-700">
                    Character & Moral Leadership
                </div>
            </div>

            <!-- Pillar 2: Cyber Digital Learning -->
            <div class="bg-white rounded-2xl p-8 border border-slate-200/90 shadow-xs hover:border-blue-300 hover:shadow-lg transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold mb-6">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold text-blue-700 uppercase tracking-wider bg-blue-50 px-2 py-0.5 rounded">Pillar 2</span>
                    <h3 class="text-lg font-bold text-slate-900 mt-2 mb-3">
                        Cyber Digital Learning Ecosystem
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Pioneering cutting-edge e-learning architecture featuring modular digital curricula, smart learning analytics, high-definition multimedia content, interactive virtual seminar rooms, and seamless cloud access designed to facilitate borderless global degree programs.
                    </p>
                </div>
                <div class="pt-6 mt-6 border-t border-slate-100 text-xs font-semibold text-blue-700">
                    Innovative Tech Infrastructure
                </div>
            </div>

            <!-- Pillar 3: Global Competitiveness -->
            <div class="bg-white rounded-2xl p-8 border border-slate-200/90 shadow-xs hover:border-purple-300 hover:shadow-lg transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center font-bold mb-6">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold text-purple-700 uppercase tracking-wider bg-purple-50 px-2 py-0.5 rounded">Pillar 3</span>
                    <h3 class="text-lg font-bold text-slate-900 mt-2 mb-3">
                        Global Competitiveness & Innovation
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Empowering students with 21st-century competencies, multi-lingual fluency (Indonesian, English, and Arabic), international exchange pathways, digital entrepreneurship incubation, and research publication in globally indexed scientific repositories.
                    </p>
                </div>
                <div class="pt-6 mt-6 border-t border-slate-100 text-xs font-semibold text-purple-700">
                    World-Class Graduate Readiness
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     FACULTIES OVERVIEW (QUICK SECTION)
     ======================================================== -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Academic Structure</span>
                <h2 class="text-2xl font-black text-slate-900 mt-1">Our Faculties & Postgraduate School</h2>
                <p class="text-xs text-slate-500 mt-1">Offering diverse bachelor, master, and doctoral degree programs open for international applicants.</p>
            </div>
            <a href="{{ route('public.prodi') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 transition inline-flex items-center gap-1">
                <span>View Full Study Programs</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-emerald-300 transition shadow-2xs">
                <h4 class="font-bold text-slate-900 text-sm mb-1">Faculty of Education & Teacher Training</h4>
                <p class="text-xs text-slate-500">Pioneering cyber Islamic pedagogy, distance learning methods, and language teaching.</p>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-emerald-300 transition shadow-2xs">
                <h4 class="font-bold text-slate-900 text-sm mb-1">Faculty of Sharia & Islamic Law</h4>
                <p class="text-xs text-slate-500">Integrating classical jurisprudence (Fiqh) with contemporary international legal frameworks.</p>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-emerald-300 transition shadow-2xs">
                <h4 class="font-bold text-slate-900 text-sm mb-1">Faculty of Islamic Economics & Business</h4>
                <p class="text-xs text-slate-500">Islamic finance, halal supply chain management, and digital Islamic entrepreneurship.</p>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-emerald-300 transition shadow-2xs">
                <h4 class="font-bold text-slate-900 text-sm mb-1">Faculty of Ushuluddin & Cultural Studies</h4>
                <p class="text-xs text-slate-500">Qur’anic exegesis, Islamic philosophy, religious moderation, and cultural heritage.</p>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-emerald-300 transition shadow-2xs">
                <h4 class="font-bold text-slate-900 text-sm mb-1">Faculty of Dakwah & Communication</h4>
                <p class="text-xs text-slate-500">Digital media broadcasting, cyber journalism, and intercultural communication.</p>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-emerald-300 transition shadow-2xs">
                <h4 class="font-bold text-slate-900 text-sm mb-1">Postgraduate School (S2 & S3)</h4>
                <p class="text-xs text-slate-500">Advanced master and doctoral research programs with global academic supervision.</p>
            </div>
        </div>
    </div>
</section>
@endsection
