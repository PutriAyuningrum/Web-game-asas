<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Yu MAIN YUK!</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .auth-split-page {
            min-height: calc(100vh - 48px);
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #0b0f1d;
            margin: -24px;
            padding: 28px 18px;
        }

        .auth-split-card {
            width: 100%;
            max-width: 940px;
            display: grid;
            grid-template-columns: 1fr 1.05fr;
            background-color: #101626;
            border: 1px solid #222c46;
            border-radius: 12px;
            overflow: hidden;
        }

        .auth-left-panel {
            padding: 36px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 20px;
            background-color: #0d1322;
            background-image:
                linear-gradient(to right, rgba(59, 76, 202, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(59, 76, 202, 0.08) 1px, transparent 1px);
            background-size: 24px 24px;
            border-right: 1px solid #1e2840;
        }

        .auth-brand-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            font-size: 0.9rem;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #c7d0ff;
        }

        .auth-brand-dot {
            width: 9px;
            height: 9px;
            border-radius: 2px;
            background-color: #ef233c;
        }

        .regist-graphic-box {
            background-color: #0b0f1d;
            border: 1px solid #222c46;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
        }

        .regist-graphic-img {
            display: block;
            max-width: 100%;
            max-height: 240px;
            width: auto;
            margin: 0 auto;
            border-radius: 6px;
            object-fit: contain;
        }

        .auth-right-panel {
            padding: 36px 34px;
            background-color: #12192b;
        }

        .auth-heading {
            margin: 0 0 6px;
            font-size: 1.55rem;
            font-weight: 800;
            color: #f5f7ff;
        }

        .auth-subtext {
            margin: 0 0 22px;
            color: #96a2bf;
            font-size: 0.9rem;
        }

        .auth-field {
            margin-bottom: 14px;
        }

        .auth-field label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.86rem;
            font-weight: 600;
            color: #d6def5;
        }

        .auth-field input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 7px;
            border: 1px solid #26324f;
            background-color: #0c111e;
            color: #f4f6fb;
            font-size: 0.9rem;
        }

        .auth-field input::placeholder {
            color: #5e6a88;
        }

        .auth-field input:focus {
            outline: none;
            border-color: #3b4cca;
        }

        .btn-register-submit {
            width: 100%;
            margin-top: 6px;
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            background-color: #3b4cca;
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-register-submit:hover {
            background-color: #4d5fe0;
        }

        .auth-footer-link {
            margin-top: 16px;
            text-align: center;
            font-size: 0.86rem;
            color: #96a2bf;
        }

        .auth-footer-link a {
            color: #7c8cff;
            font-weight: 700;
        }

        @media (max-width: 780px) {
            .auth-split-card {
                grid-template-columns: 1fr;
            }

            .auth-left-panel {
                border-right: none;
                border-bottom: 1px solid #1e2840;
                padding: 26px 22px;
            }

            .auth-right-panel {
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-split-page">
        <div class="auth-split-card">
            <div class="auth-left-panel">
                <div class="auth-brand-label">
                    <span class="auth-brand-dot"></span>
                    Yu MAIN YUK!
                </div>

                <div class="regist-graphic-box">
                    <img
                        src="{{ asset('images/regist.png') }}"
                        alt="REGIST AKUN"
                        class="regist-graphic-img"
                    >
                </div>
            </div>

            <div class="auth-right-panel">
                <h1 class="auth-heading">Buat akun baru</h1>
                <p class="auth-subtext">Isi data di bawah untuk mulai bermain.</p>

                @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="auth-field">
                        <label for="name">Nama lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    <div class="auth-field">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            required
                        >
                    </div>

                    <div class="auth-field">
                        <label for="password">Kata sandi</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 6 karakter"
                            required
                        >
                    </div>

                    <div class="auth-field">
                        <label for="password_confirmation">Konfirmasi kata sandi</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-register-submit">Daftar</button>
                </form>

                <p class="auth-footer-link">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>