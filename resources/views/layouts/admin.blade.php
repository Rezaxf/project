<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIMANTIK — Sistem Informasi Manajemen Aset Teknik Informatika</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

{{-- ================= NAVBAR DESKTOP ================= --}}
<header class="hidden md:block bg-[#0B2A6F] shadow-md sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center h-16">

            {{-- LOGO + MENU --}}
            <div class="flex items-center gap-10">

                <a href="/dashboard" class="flex items-center gap-3 text-white">
                    <img src="{{ asset('images/logo-simantik.png') }}"
                         alt="Logo SIMANTIK"
                         class="h-10 w-auto object-contain"
                         onerror="this.style.display='none'">

                    <div>
                        <h1 class="text-xl font-extrabold leading-tight tracking-tight">
                            SIMANTIK
                        </h1>
                        <p class="text-xs text-blue-200">
                            Teknik Informatika
                        </p>
                    </div>
                </a>

                <nav class="flex items-center gap-8 text-sm font-semibold">

                    <a href="/dashboard"
                       class="h-16 flex items-center border-b-2 transition
                       {{ request()->is('dashboard') 
                            ? 'border-white text-white' 
                            : 'border-transparent text-blue-100 hover:text-white hover:border-blue-300' }}">
                        Dashboard
                    </a>

                    <a href="/aset"
                       class="h-16 flex items-center border-b-2 transition
                       {{ request()->is('aset*') 
                            ? 'border-white text-white' 
                            : 'border-transparent text-blue-100 hover:text-white hover:border-blue-300' }}">
                        Aset
                    </a>

                    <a href="/riwayat-aset"
                       class="h-16 flex items-center border-b-2 transition
                       {{ request()->is('riwayat-aset*') 
                            ? 'border-white text-white' 
                            : 'border-transparent text-blue-100 hover:text-white hover:border-blue-300' }}">
                        Riwayat Aset
                    </a>

                    <a href="/laporan"
                       class="h-16 flex items-center border-b-2 transition
                       {{ request()->is('laporan*') 
                            ? 'border-white text-white' 
                            : 'border-transparent text-blue-100 hover:text-white hover:border-blue-300' }}">
                        Laporan
                    </a>

                    @if(auth()->user()?->role === 'admin')
                        <a href="{{ route('users.index') }}"
                           class="h-16 flex items-center border-b-2 transition
                           {{ request()->is('users*') 
                                ? 'border-white text-white' 
                                : 'border-transparent text-blue-100 hover:text-white hover:border-blue-300' }}">
                            Kelola User
                        </a>
                    @endif

                </nav>

            </div>

            {{-- USER MENU --}}
            <div class="flex items-center gap-3 text-sm font-semibold">

                {{-- TOMBOL SCAN QR DESKTOP --}}
                <a href="/scan-qr" class="flex items-center gap-1 px-3 py-1.5 bg-white text-[#0B2A6F] rounded-md hover:bg-gray-200 transition text-sm font-bold mr-2 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                    Scan QR
                </a>

                <span class="text-white">
                    {{ Auth::user()->name ?? 'User' }}
                </span>

                <span class="text-blue-200/60">|</span>

                <a href="{{ route('profile.edit') }}"
                   class="text-blue-100 hover:text-white transition">
                    Profile
                </a>

                <span class="text-blue-200/60">|</span>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="text-red-200 hover:text-white transition font-semibold">
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </div>
</header>


{{-- ================= NAVBAR MOBILE ================= --}}
<header class="md:hidden bg-[#0B2A6F] shadow-md sticky top-0 z-40">
    <div class="px-4 h-14 flex justify-between items-center">

        <button onclick="toggleSidebar()" class="text-2xl text-white">
            ☰
        </button>

        <a href="/dashboard" class="flex items-center gap-2 text-white">
            <img src="{{ asset('images/logo-simantik.png') }}"
                 alt="Logo SIMANTIK"
                 class="h-8 w-auto object-contain"
                 onerror="this.style.display='none'">

            <span class="font-bold text-sm tracking-tight">
                SIMANTIK
            </span>
        </a>

        {{-- BUNGKUS AVATAR DAN IKON SCAN QR MOBILE --}}
        <div class="flex items-center gap-3">
            <a href="/scan-qr" class="p-1.5 bg-white text-[#0B2A6F] rounded-md hover:bg-gray-200 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
            </a>
            
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'User' }}"
                 class="w-8 h-8 rounded-full border border-white"
                 alt="User Avatar">
        </div>

    </div>
</header>


{{-- ================= CONTENT ================= --}}
<main class="py-6">
    {{ $slot }}
</main>


{{-- ================= SIDEBAR MOBILE ================= --}}
<div id="mobileSidebar"
     onclick="toggleSidebar()"
     class="fixed inset-0 z-50 bg-black bg-opacity-40 hidden">

    <div class="w-64 bg-[#0B2A6F] h-full p-4 text-white shadow-xl"
         onclick="event.stopPropagation()">

        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-simantik.png') }}"
                     alt="Logo SIMANTIK"
                     class="h-9 w-auto object-contain"
                     onerror="this.style.display='none'">

                <div>
                    <h1 class="text-lg font-extrabold leading-tight tracking-tight">
                        SIMANTIK
                    </h1>
                    <p class="text-xs text-blue-200">
                        Teknik Informatika
                    </p>
                </div>
            </div>

            <button onclick="toggleSidebar()" class="text-xl">
                ✕
            </button>
        </div>

        {{-- User Info Mobile --}}
        <div class="mb-5 flex items-center gap-3 bg-blue-900/40 rounded-xl px-3 py-3">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'User' }}"
                 class="w-9 h-9 rounded-full border border-white"
                 alt="User Avatar">

            <div>
                <p class="text-sm font-semibold">
                    {{ Auth::user()->name ?? 'User' }}
                </p>
                <p class="text-xs text-blue-200 capitalize">
                    {{ Auth::user()->role ?? 'Pengguna Sistem' }}
                </p>
            </div>
        </div>

        <nav class="space-y-2 text-sm font-semibold">

            <a href="/dashboard"
               class="block px-4 py-2 rounded-lg
               {{ request()->is('dashboard') 
                    ? 'bg-white text-blue-800' 
                    : 'hover:bg-blue-800 text-blue-100' }}">
                📊 Dashboard
            </a>

            <a href="/aset"
               class="block px-4 py-2 rounded-lg
               {{ request()->is('aset*') 
                    ? 'bg-white text-blue-800' 
                    : 'hover:bg-blue-800 text-blue-100' }}">
                📦 Aset
            </a>

            <a href="/riwayat-aset"
               class="block px-4 py-2 rounded-lg
               {{ request()->is('riwayat-aset*') 
                    ? 'bg-white text-blue-800' 
                    : 'hover:bg-blue-800 text-blue-100' }}">
                🕘 Riwayat Aset
            </a>

            <a href="/laporan"
               class="block px-4 py-2 rounded-lg
               {{ request()->is('laporan*') 
                    ? 'bg-white text-blue-800' 
                    : 'hover:bg-blue-800 text-blue-100' }}">
                📄 Laporan
            </a>

            @if(auth()->user()?->role === 'admin')
                <a href="{{ route('users.index') }}"
                   class="block px-4 py-2 rounded-lg
                   {{ request()->is('users*') 
                        ? 'bg-white text-blue-800' 
                        : 'hover:bg-blue-800 text-blue-100' }}">
                    👥 Kelola User
                </a>
            @endif

        </nav>

        <div class="mt-6 border-t border-blue-800 pt-4 space-y-2">

            <a href="{{ route('profile.edit') }}"
               class="block w-full text-center bg-blue-800 hover:bg-blue-700 py-2 rounded-lg font-semibold">
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 py-2 rounded-lg font-semibold">
                    Logout
                </button>
            </form>

        </div>

    </div>
</div>


<script>
function toggleSidebar() {
    document.getElementById('mobileSidebar').classList.toggle('hidden');
}
</script>

</body>
</html>