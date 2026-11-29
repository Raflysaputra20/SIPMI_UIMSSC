<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poster Infografis Arsitektur SIPMI UINSSC | Cyber Islamic University</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .poster-container { box-shadow: none !important; border: none !important; max-width: 100% !important; margin: 0 !important; }
            @page {
                size: A3 portrait;
                margin: 0;
            }
        }
    </style>
</head>
<body class="min-h-full flex flex-col bg-slate-950 text-slate-100 antialiased">

    <!-- Top Action Toolbar (No-Print) -->
    <header class="no-print sticky top-0 z-50 bg-slate-900/90 backdrop-blur-md border-b border-slate-800 px-4 sm:px-8 py-3.5 flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-bold text-slate-300 transition">
                <span>&larr; Beranda</span>
            </a>
            <div>
                <h1 class="text-xs sm:text-sm font-black text-white tracking-wide uppercase">Poster Arsitektur Sistem SIPMI UINSSC</h1>
                <p class="text-[11px] text-slate-400">Tersedia dalam format gambar JPG, PNG, dan dokumen PDF resmi siap cetak.</p>
            </div>
        </div>

        <!-- Download Buttons Group -->
        <div class="flex items-center gap-2 flex-wrap">
            <!-- Unduh JPG -->
            <a
                href="{{ asset('images/poster-sipmi-uinssc.jpg') }}"
                download="Poster-SIPMI-UINSSC.jpg"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-black bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 text-white shadow-md shadow-emerald-950/30 transition"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Unduh JPG</span>
            </a>

            <!-- Unduh PNG -->
            <a
                href="{{ asset('images/poster-sipmi-uinssc.png') }}"
                download="Poster-SIPMI-UINSSC.png"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-black bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white shadow-md shadow-blue-950/30 transition"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Unduh PNG</span>
            </a>

            <!-- Unduh PDF -->
            <a
                href="{{ asset('images/poster-sipmi-uinssc.pdf') }}"
                download="Poster-SIPMI-UINSSC.pdf"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-black bg-rose-600 hover:bg-rose-500 active:bg-rose-700 text-white shadow-md shadow-rose-950/30 transition"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <span>Unduh PDF</span>
            </a>

            <!-- Tombol Cetak Langsung -->
            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-black bg-slate-800 hover:bg-slate-700 active:bg-slate-900 text-slate-200 border border-slate-700 transition"
                title="Cetak langsung menggunakan dialog print peramban"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak / Cetak PDF</span>
            </button>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 py-8 sm:py-12 px-4 flex justify-center items-start">
        <div class="poster-container max-w-4xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl shadow-black/80 border border-slate-800">

            <!-- High-Resolution Poster Image Render -->
            <div class="w-full bg-slate-950 flex justify-center items-center overflow-hidden">
                <img
                    src="{{ asset('images/poster-sipmi-uinssc.png') }}?v={{ time() }}"
                    alt="Poster Infografis Arsitektur SIM-ADMISI UINSSC"
                    class="w-full h-auto object-contain block select-none"
                    loading="eager"
                />
            </div>

            <!-- Download Quick Bar di Bawah Gambar (No-Print) -->
            <div class="no-print p-6 bg-slate-900 border-t border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
                <div>
                    <h3 class="font-bold text-white text-sm">File Poster Resmi Siap Digunakan</h3>
                    <p class="text-slate-400 mt-0.5">Tersedia dalam direktori <code>public/images/</code> dan di root folder aplikasi.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ asset('images/poster-sipmi-uinssc.jpg') }}" download class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-emerald-600 text-white font-bold transition">.JPG (341 KB)</a>
                    <a href="{{ asset('images/poster-sipmi-uinssc.png') }}" download class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-blue-600 text-white font-bold transition">.PNG (972 KB)</a>
                    <a href="{{ asset('images/poster-sipmi-uinssc.pdf') }}" download class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-rose-600 text-white font-bold transition">.PDF (168 KB)</a>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer (No-Print) -->
    <footer class="no-print py-4 text-center text-xs text-slate-500 border-t border-slate-800">
        &copy; {{ date('Y') }} UIN Siber Syekh Nurjati Cirebon &bull; Pusat Admisi Internasional & Beasiswa
    </footer>

</body>
</html>

