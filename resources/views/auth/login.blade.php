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

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .form-input {
        padding-right: 48px;
    }

    .password-toggle {
        position: absolute;
        top: 0;
        right: 0;
        height: 52px;
        width: 48px;
        border: none;
        background: transparent;
        color: #94a3b8;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .password-toggle:hover {
        color: #475569;
    }

    .recaptcha-wrapper {
        display: flex;
        justify-content: center;
        margin: 18px 0;
    }

    .login-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 22px;
        font-size: 14px;
    }

    .remember-label {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        white-space: nowrap;
    }

    .forgot-link {
        color: #475569;
        text-decoration: underline;
        white-space: nowrap;
    }

    .forgot-link:hover {
        color: #2563eb;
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
    }

    .login-button:hover {
        background: #1d4ed8;
    }
    
    /* CSS BARU UNTUK REGISTER */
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

    .login-footer {
        text-align: center;
        font-size: 12px;
        color: #9ca3af;
        margin-top: 28px;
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

    @media (max-width: 480px) {
        .login-card {
            padding: 30px 22px;
            border-radius: 20px;
        }

        .login-logo img {
            height: 56px;
        }

        .login-title h1 {
            font-size: 22px;
        }

        .login-row {
            align-items: flex-start;
            flex-direction: column;
        }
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
            <h1>SIMANTIK</h1>
            <p>Sistem Informasi Manajemen Aset<br>Teknik Informatika</p>
        </div>

        {{-- SESSION STATUS --}}
        <x-auth-session-status class="mb-4" :status="session('status')" />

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

        {{-- FORM --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- EMAIL --}}
            <div class="form-group">
                <label for="email" class="form-label">
                    Email / NIM / NIP
                </label>

                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="username"
                       placeholder="Masukkan Email Pengguna"
                       class="form-input">
            </div>

            {{-- PASSWORD --}}
            <div class="form-group">
                <label for="password" class="form-label">
                    Password
                </label>

                <div class="password-wrapper">
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan Password"
                           class="form-input">

                    <button type="button"
                            class="password-toggle"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password">
                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg"
                             width="22" height="22" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>

                        <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg"
                             width="22" height="22" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor"
                             style="display: none;">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95m3.249-2.383A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.973 9.973 0 01-4.132 5.411M15 12a3 3 0 00-3-3m0 0a3 3 0 00-3 3m3-3l9 9m-18 0l18-18"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- RECAPTCHA --}}
            @if(env('RECAPTCHA_SITE_KEY'))
                <div class="recaptcha-wrapper">
                    <div class="g-recaptcha"
                         data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}">
                    </div>
                </div>
            @endif

            {{-- REMEMBER + FORGOT --}}
            <div class="login-row">

                <label class="remember-label">
                    <input type="checkbox"
                           name="remember"
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <span>Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="forgot-link">
                        Forgot password?
                    </a>
                @endif

            </div>

            {{-- BUTTON --}}
            <button type="submit" class="login-button">
                LOG IN
            </button>
            
            {{-- LINK REGISTER DITAMBAHKAN DI SINI --}}
            @if (Route::has('register'))
                <div class="register-row">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>
            @endif

        </form>

        {{-- FOOTER --}}
        <div class="login-footer">
            © 2026 SIMANTIK — Teknik Informatika
        </div>

    </div>

</div>

@if(env('RECAPTCHA_SITE_KEY'))
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    if (password.type === 'password') {
        password.type = 'text';
        eyeOpen.style.display = 'none';
        eyeClosed.style.display = 'block';
    } else {
        password.type = 'password';
        eyeOpen.style.display = 'block';
        eyeClosed.style.display = 'none';
    }
}
</script>

</x-guest-layout>