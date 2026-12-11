<x-guest-layout>

<style>
    .login-page {
        min-height: 100vh;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 32px 16px;
    }

    .login-card {
        width: 100%;
        max-width: 430px;
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.12);
        padding: 36px 34px;
    }

    .login-logo {
        display: flex;
        justify-content: center;
        margin-bottom: 24px;
    }

    .login-logo img {
        height: 120px;
        max-width: 100%;
        object-fit: contain;
    }

    .login-title {
        text-align: center;
        margin-bottom: 28px;
    }

    .login-title h1 {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.02em;
    }

    .login-title p {
        font-size: 13px;
        color: #64748b;
        margin-top: 6px;
        line-height: 1.4;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .form-input {
        width: 100%;
        height: 52px;
        border: 1px solid #d1d5db;
        border-radius: 14px;
        padding: 0 16px;
        font-size: 15px;
        color: #111827;
        outline: none;
        box-sizing: border-box;
    }

    .form-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .login-button {
        width: 100%;
        height: 52px;
        border: none;
        border-radius: 14px;
        background: #111827;
        color: #ffffff;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 0.04em;
        cursor: pointer;
        transition: 0.2s;
        margin-top: 10px;
    }

    .login-button:hover {
        background: #1d4ed8;
    }

    .register-row {
        text-align: center;
        margin-top: 20px;
        font-size: 14px;
        color: #64748b;
    }

    .register-row a {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
        margin-left: 4px;
    }

    .register-row a:hover {
        text-decoration: underline;
    }

    .login-error {
        background: #fef2f2;
        color: #b91c1c;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .login-error ul {
        margin: 0;
        padding-left: 18px;
    }
</style>

<div class="login-page">
    <div class="login-card">

        {{-- LOGO SIMANTIK --}}
        <div class="login-logo">
            <img src="{{ asset('images/logo-simantik.png') }}"
                 alt="Logo SIMANTIK"
                 onerror="this.src='https://via.placeholder.com/200x60?text=SIMANTIK'">
        </div>

        {{-- TITLE --}}
        <div class="login-title">
            <p>Sistem Informasi Manajemen Aset<br>Teknik Informatika</p>
        </div>

        {{-- VALIDATION ERROR --}}
        @if ($errors->any())
            <div class="login-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM REGISTER --}}
        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- NAME --}}
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" 
                       required autofocus autocomplete="name" 
                       placeholder="Masukkan Nama Lengkap" class="form-input">
            </div>

            {{-- EMAIL --}}
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" 
                       required autocomplete="username" 
                       placeholder="Masukkan Email Aktif" class="form-input">
            </div>

            {{-- PASSWORD --}}
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" 
                       required autocomplete="new-password" 
                       placeholder="Buat Password Baru" class="form-input">
            </div>

            {{-- CONFIRM PASSWORD --}}
            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" 
                       required autocomplete="new-password" 
                       placeholder="Ulangi Password" class="form-input">
            </div>

            {{-- BUTTON SUBMIT --}}
            <button type="submit" class="login-button">
                DAFTAR
            </button>

            {{-- LINK KE LOGIN --}}
            <div class="register-row">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>

        </form>

    </div>
</div>

</x-guest-layout>