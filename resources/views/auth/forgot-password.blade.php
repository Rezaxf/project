<x-guest-layout>

    <div class="min-h-screen bg-slate-100 flex items-center justify-center px-4 py-6">

        <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8">

            <div class="text-center mb-6">

                <div class="mb-4 flex justify-center">
                    <img
                        src="{{ asset('images/logo-kominfo.png') }}"
                        alt="Logo Diskominfo Kabupaten Wonogiri"
                        class="w-44 h-auto object-contain">
                </div>

                <h1 class="text-2xl font-bold text-gray-800">
                    Lupa Password
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Masukkan email akun untuk menerima link reset password.
                </p>

            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Email')" />

                    <x-text-input
                        id="email"
                        class="block mt-1 w-full rounded-xl"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        placeholder="Masukkan Email" />

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-6">
                    <x-primary-button class="w-full justify-center py-3 rounded-xl bg-slate-800 hover:bg-slate-900">
                        Kirim Link Reset Password
                    </x-primary-button>
                </div>

                <div class="mt-5 text-center">
                    <a
                        href="{{ route('login') }}"
                        class="text-sm text-gray-600 hover:text-blue-700 underline">
                        Kembali ke Login
                    </a>
                </div>

            </form>

        </div>

    </div>

</x-guest-layout>