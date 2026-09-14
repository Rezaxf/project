<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Aset</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen"></body>

{{-- ================= NAVBAR DESKTOP ================= --}}
<header class="hidden md:block bg-[#0B2A6F] shadow-md sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center h-16">

            {{-- LOGO + MENU --}}
            <div class="flex items-center gap-10">

                <a href="/dashboard" class="flex items-center gap-3 text-white">
                    <img src="{{ asset('images/logo-kominfo-transparent-cropped.png') }}"
                         alt="Logo Kominfo"
                         class="h-10 w-auto object-contain">

                    <div>
                        <h1 class="text-xl font-bold leading-tight">
                            Sistem Aset
                        </h1>
                        <p class="text-xs text-blue-200">
                            Kominfo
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

                </nav>

            </div>

            {{-- USER MENU --}}
            <div class="flex items-center gap-3 text-sm font-semibold">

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
            <img src="{{ asset('images/logo-kominfo-transparent-cropped.png') }}"
                 alt="Logo Kominfo"
                 class="h-8 w-auto object-contain">

            <span class="font-bold text-sm">
                Sistem Aset
            </span>
        </a>

        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'User' }}"
             class="w-8 h-8 rounded-full border border-white"
             alt="User Avatar">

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
                <img src="{{ asset('images/logo-kominfo-transparent-cropped.png') }}"
                     alt="Logo Kominfo"
                     class="h-9 w-auto object-contain">

                <div>
                    <h1 class="text-lg font-bold leading-tight">
                        Sistem Aset
                    </h1>
                    <p class="text-xs text-blue-200">
                        Kominfo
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
                <p class="text-xs text-blue-200">
                    Pengguna Sistem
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