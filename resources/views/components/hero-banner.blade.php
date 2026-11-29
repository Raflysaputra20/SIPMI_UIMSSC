@props([
    'title' => 'News',
    'tagline' => 'The First Cyber Islamic University in Indonesia',
    'bgImage' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80',
    'breadcrumbs' => []
])

<!-- ========================================================
     REUSABLE HERO BANNER (UINSSC IOP STYLE)
     Props: title, tagline, bgImage, breadcrumbs
======================================================== -->
<section class="relative bg-slate-900 overflow-hidden py-16 sm:py-20 lg:py-24 border-b border-slate-200">
    <!-- Background Image with Clean Overlay -->
    <div class="absolute inset-0 z-0">
        <img
            src="{{ $bgImage }}"
            alt="{{ $title }} Background"
            class="w-full h-full object-cover object-center filter brightness-90 transform scale-105"
        />
        <!-- Gradient Overlay: Toska / Emerald into Deep Navy Blue UINSSC -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#065f46]/95 via-[#1E427B]/90 to-[#0f244a]/95 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-black/25"></div>

        <!-- Abstract Geometric Cyber Pattern Overlay -->
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:24px_24px]"></div>
    </div>

    <!-- Content Container -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Optional Breadcrumbs -->
        @if (!empty($breadcrumbs))
            <nav class="flex items-center justify-center gap-2 text-xs font-semibold text-emerald-200/90 mb-4 tracking-wide uppercase">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                @foreach ($breadcrumbs as $label => $link)
                    <span class="text-white/40">/</span>
                    @if ($link)
                        <a href="{{ $link }}" class="hover:text-white transition">{{ $label }}</a>
                    @else
                        <span class="text-white font-bold">{{ $label }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <!-- Big Bold Title -->
        <h1 class="text-3xl sm:text-5xl md:text-6xl font-black text-white tracking-tight uppercase drop-shadow-md">
            {{ $title }}
        </h1>

        <!-- Subtle Decorative Accent Bar -->
        <div class="w-16 h-1 bg-gradient-to-r from-emerald-400 to-cyan-300 mx-auto mt-4 rounded-full shadow-sm"></div>

        <!-- Tagline Banner Below -->
        @if ($tagline)
            <div class="mt-4 inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-emerald-100 text-xs sm:text-sm font-semibold tracking-wide shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>{{ $tagline }}</span>
            </div>
        @endif
    </div>
</section>
