<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Profile
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola informasi akun dan password pengguna.
                </p>
            </div>

            <a href="/dashboard"
               class="inline-flex items-center px-4 py-2 bg-[#0B2A6F] border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-900 transition">
                ← Kembali
            </a>

        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- INFORMASI PROFIL --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- UPDATE PASSWORD --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- HAPUS AKUN --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-2xl border border-red-100">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>