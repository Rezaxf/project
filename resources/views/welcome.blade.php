<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMANTIK — Sistem Informasi Manajemen Aset Teknik Informatika</title>
    
    <!-- Fonts & Tailwind CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Custom Background Pattern */
        .bg-grid-pattern {
            background-size: 30px 30px;
            background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen selection:bg-blue-500 selection:text-white">

    <!-- NAVBAR -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Logo & Title -->
            <a href="#" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-gradient-to-tr from-blue-700 to-blue-500 rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-lg shadow-blue-500/30 group-hover:scale-105 group-hover:rotate-3 transition-all duration-300">
                    S
                </div>
                <div>
                    <span class="font-extrabold text-xl text-slate-900 tracking-tight block leading-none group-hover:text-blue-600 transition">SIMANTIK</span>
                    <span class="text-[11px] text-slate-500 font-medium tracking-wide">Teknik Informatika</span>
                </div>
            </a>

            <!-- Action Button -->
            <div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" 
                           class="relative group overflow-hidden bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition-all duration-300 shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/40 hover:-translate-y-0.5 inline-flex items-center gap-2">
                            <span>Ke Dashboard</span>
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="relative group overflow-hidden bg-slate-900 hover:bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm transition-all duration-300 shadow-md shadow-slate-900/10 hover:shadow-lg hover:shadow-blue-500/30 hover:-translate-y-0.5 inline-flex items-center gap-2">
                            <span>Masuk Sistem</span>
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- HERO SECTION -->
        <section class="relative overflow-hidden pt-16 pb-20 lg:pt-24 lg:pb-28 bg-grid-pattern">
            <!-- Background Gradient Glows -->
            <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[350px] bg-blue-400/20 blur-[120px] rounded-full pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-50/80 border border-blue-200/80 text-blue-700 text-xs font-bold uppercase tracking-wider mb-8 shadow-sm backdrop-blur-sm hover:border-blue-300 transition cursor-default">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                    Manajemen Aset Digital & Terintegrasi
                </div>

                <!-- Headline -->
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold text-slate-900 leading-[1.15] max-w-5xl mx-auto tracking-tight">
                    Sistem Informasi Manajemen Aset <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Teknik Informatika</span>
                </h1>

                <!-- Subtitle -->
                <p class="mt-6 text-lg sm:text-xl text-slate-600 max-w-2xl mx-auto leading-relaxed font-normal">
                    Platform terpusat untuk pencatatan inventaris, pemantauan kondisi *real-time*, pemindaian QR Code, dan pelaporan riwayat aset secara akurat.
                </p>

                <!-- CTA Button -->
                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('login') }}" 
                       class="group w-full sm:w-auto bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white px-8 py-4 rounded-2xl font-bold text-base shadow-xl shadow-blue-500/30 hover:shadow-blue-500/50 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-3">
                        <span>Mulai Kelola Aset</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>

                <!-- HERO MOCKUP / PREVIEW CARD -->
                <div class="mt-16 relative max-w-5xl mx-auto group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-3xl blur opacity-25 group-hover:opacity-40 transition duration-500"></div>
                    <div class="relative bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-2xl overflow-hidden">
                        <!-- Top Bar Mockup -->
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-rose-400 inline-block"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-400 inline-block"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-400 inline-block"></span>
                            </div>
                            <div class="text-xs font-mono text-slate-400 bg-slate-100 px-3 py-1 rounded-md">simantik.teknik-informatika.ac.id</div>
                        </div>

                        <!-- Mini Stats Bar inside Mockup -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-left">
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 hover:border-blue-200 transition">
                                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Total Aset</p>
                                <p class="text-2xl font-extrabold text-slate-900 mt-1">1,248</p>
                            </div>
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 hover:border-emerald-200 transition">
                                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Kondisi Baik</p>
                                <p class="text-2xl font-extrabold text-emerald-600 mt-1">1,180</p>
                            </div>
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 hover:border-amber-200 transition">
                                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Perlu Perbaikan</p>
                                <p class="text-2xl font-extrabold text-amber-600 mt-1">56</p>
                            </div>
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 hover:border-indigo-200 transition">
                                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Tersedia via QR</p>
                                <p class="text-2xl font-extrabold text-indigo-600 mt-1">100%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FITUR UTAMA -->
        <section class="max-w-7xl mx-auto px-6 py-20 relative">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Fitur Unggulan Sistem</h2>
                <p class="text-slate-600 mt-3 text-base max-w-xl mx-auto">Dirancang untuk mempermudah pengelolaan dan audit aset laboratorium maupun operasional jurusan.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Fitur 1 -->
                <div class="group relative bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-blue-500/10 hover:-translate-y-1.5 transition-all duration-300">
                    <div class="w-14 h-14 bg-blue-50 group-hover:bg-blue-600 rounded-2xl flex items-center justify-center text-blue-600 group-hover:text-white mb-6 transition-colors duration-300 shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition">Pendataan Inventaris</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Pencatatan aset terstruktur lengkap dengan kategori, spesifikasi teknis, lokasi penyimpanan, dan penanggung jawab unit.
                    </p>
                </div>

                <!-- Fitur 2 -->
                <div class="group relative bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-emerald-500/10 hover:-translate-y-1.5 transition-all duration-300">
                    <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-600 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:text-white mb-6 transition-colors duration-300 shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-emerald-600 transition">Integrasi QR Code</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Kemudahan identifikasi dan audit fisik aset di lapangan secara cepat hanya dengan melakukan pemindaian label QR Code.
                    </p>
                </div>

                <!-- Fitur 3 -->
                <div class="group relative bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:shadow-indigo-500/10 hover:-translate-y-1.5 transition-all duration-300">
                    <div class="w-14 h-14 bg-indigo-50 group-hover:bg-indigo-600 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:text-white mb-6 transition-colors duration-300 shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-indigo-600 transition">Riwayat & Kondisi</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Monitoring status kondisi fisik barang dan pemeliharaan secara *real-time* untuk menjaga transparansi serta akuntabilitas.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200/80 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>&copy; 2026 <span class="font-bold text-slate-700">SIMANTIK</span> — Jurusan Teknik Informatika. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-blue-600 transition">Panduan Sistem</a>
                <a href="#" class="hover:text-blue-600 transition">Dukungan Teknis</a>
            </div>
        </div>
    </footer>

</body>
</html>