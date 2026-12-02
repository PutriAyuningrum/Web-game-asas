<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Yu MAIN YUK!</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .login-split-page {
            min-height: calc(100vh - 48px);
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #0e1018;
            margin: -24px;
            padding: 28px 18px;
        }

        .login-split-card {
            width: 100%;
            max-width: 940px;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            background-color: #161520;
            border: 1px solid #322434;
            border-radius: 12px;
            overflow: hidden;
        }

        /* Panel Kiri: Form Login */
        .login-left-panel {
            padding: 36px 34px;
            background-color: #161520;
            border-right: 1px solid #2b1f2e;
        }

        .login-heading {
            margin: 0 0 6px;
            font-size: 1.55rem;
            font-weight: 800;
            color: #f6f3f8;
        }

        .login-subtext {
            margin: 0 0 22px;
            color: #aa9bb0;
            font-size: 0.9rem;
        }

        .login-field {
            margin-bottom: 14px;
        }

        .login-field label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.86rem;
            font-weight: 600;
            color: #e4d8ea;
        }

        .login-field input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 7px;
            border: 1px solid #39283d;
            background-color: #100f18;
            color: #f6f3f8;
            font-size: 0.9rem;
        }

        .login-field input::placeholder {
            color: #77687d;
        }

        .login-field input:focus {
            outline: none;
            border-color: #8b263e;
        }

        .login-options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            font-size: 0.85rem;
            color: #b7a8bd;
        }

        .btn-login-submit {
            width: 100%;
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            background-color: #8b263e;
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-login-submit:hover {
            background-color: #a6304c;
        }

        .login-footer-link {
            margin-top: 16px;
            text-align: center;
            font-size: 0.86rem;
            color: #aa9bb0;
        }

        .login-footer-link a {
            color: #e06d88;
            font-weight: 700;
        }

        /* Panel Kanan: Grafis Login Akun (Maroon Medium) */
        .login-right-panel {
            padding: 36px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 20px;
            background-color: #24141d;
            background-image:
                linear-gradient(to right, rgba(166, 48, 76, 0.14) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(166, 48, 76, 0.14) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .login-brand-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            font-size: 0.9rem;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #f3c4cf;
        }

        .login-brand-dot {
            width: 9px;
            height: 9px;
            border-radius: 2px;
            background-color: #3b4cca;
        }

        .login-title-box {
            background-color: rgba(24, 12, 19, 0.72);
            border: 1px solid rgba(196, 69, 100, 0.35);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
        }

        .login-graphic-img {
            display: block;
            max-width: 100%;
            max-height: 240px;
            width: auto;
            margin: 0 auto;
            border-radius: 6px;
            object-fit: contain;
        }

        @media (max-width: 780px) {
            .login-split-card {
                grid-template-columns: 1fr;
            }

            .login-right-panel {
                order: -1;
                border-bottom: 1px solid #322434;
                padding: 26px 22px;
            }

            .login-left-panel {
                order: 1;
                border-right: none;
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>
    <div class="login-split-page">
        <div class="login-split-card">
            {{-- Kolom Kiri: Form Login --}}
            <div class="login-left-panel">
                <h1 class="login-heading">Masuk ke akun</h1>
                <p class="login-subtext">Silakan masuk untuk melanjutkan ke katalog gim.</p>

                @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="login-field">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            required
                            autofocus
                        >
                    </div>

                    <div class="login-field">
                        <label for="password">Kata sandi</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            required
                        >
                    </div>

                    <div class="login-options-row">
                        <label class="checkbox-inline">
                            <input type="checkbox" name="remember" id="remember">
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-login-submit">Masuk</button>
                </form>

                <p class="login-footer-link">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                </p>
            </div>

            {{-- Kolom Kanan: Grafis Login Akun --}}
            <div class="login-right-panel">
                <div class="login-brand-label">
                    <span class="login-brand-dot"></span>
                    Yu MAIN YUK!
                </div>

                <div class="login-title-box">
                    <img
                        src="{{ asset('images/login.png') }}"
                        alt="LOGIN AKUN"
                        class="login-graphic-img"
                    >
                </div>
            </div>
        </div>
    </div>
</body>
</html>