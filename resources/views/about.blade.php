<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Yu MAIN YUK!</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100vh;
            background-color: #0d0e12;
            color: #f4f6fb;
            overflow-x: hidden;
        }

        .cg-app-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background-color: #0d0e12;
        }

        .cg-sidebar {
            width: 210px;
            flex-shrink: 0;
            background-color: #12141a;
            border-right: 1px solid #232734;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 16px 12px;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 2;
        }

        .cg-sidebar-top {
            display: flex;
            flex-direction: column;
            gap: 14px;
            min-height: 0;
            flex: 1;
        }

        .cg-brand-box {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px 6px 14px;
            border-bottom: 1px solid #232734;
        }

        .cg-brand-box img {
            width: 100%;
            max-width: 175px;
            max-height: 82px;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .cg-nav-scroll {
            display: flex;
            flex-direction: column;
            gap: 4px;
            overflow-y: auto;
            padding-right: 2px;
        }

        .cg-nav-link {
            display: block;
            padding: 9px 12px;
            border-radius: 8px;
            color: #d4d8e6;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: background-color 0.14s ease, color 0.14s ease;
        }

        .cg-nav-link:hover {
            background-color: rgba(59, 76, 202, 0.16);
            color: #ffffff;
            text-decoration: none;
        }

        .cg-nav-link.active {
            background-color: #1b2030;
            color: #ffffff;
            border: 1px solid rgba(59, 76, 202, 0.45);
        }

        .cg-sidebar-bottom {
            padding-top: 10px;
            border-top: 1px solid #232734;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .cg-user-chip {
            padding: 4px 10px;
            font-size: 0.8rem;
            color: #9da4b8;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cg-logout-btn {
            width: 100%;
            text-align: left;
            padding: 9px 12px;
            border-radius: 8px;
            border: 1px solid rgba(239, 35, 60, 0.45);
            background-color: rgba(239, 35, 60, 0.14);
            color: #ff94a2;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.14s ease, color 0.14s ease;
        }

        .cg-logout-btn:hover {
            background-color: #ef233c;
            border-color: #ef233c;
            color: #ffffff;
        }

        .cg-auth-stack {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .cg-auth-btn {
            text-align: center;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
        }

        .cg-auth-btn.ghost {
            border: 1px solid #2d3346;
            color: #d4d8e6;
            background-color: transparent;
        }

        .cg-auth-btn.primary {
            border: 1px solid #3b4cca;
            color: #ffffff;
            background-color: #3b4cca;
        }

        /* Area Konten Polos Gelap + Logo Merata */
        .cg-main-area {
            position: relative;
            flex: 1;
            min-width: 0;
            padding: 32px 36px 56px;
            background-color: #0d0e12;
            isolation: isolate;
        }

        .cg-main-area::before {
            content: "";
            position: fixed;
            inset: 0;
            left: 210px;
            background-color: #0d0e12;
            background-image: url("{{ asset('images/logo-yu-main-yuk.png') }}");
            background-repeat: repeat;
            background-size: 210px auto;
            background-position: 0 0;
            opacity: 0.12;
            pointer-events: none;
            z-index: -1;
        }

        .page-hero {
            padding-bottom: 24px;
            margin-bottom: 28px;
            border-bottom: 1px dashed #262b3d;
        }

        .page-title {
            margin: 0 0 10px;
            font-size: 2.2rem;
            font-weight: 900;
            color: #ffffff;
            line-height: 1.15;
        }

        .page-title span {
            color: #800000;
        }

        .page-subtitle {
            margin: 0;
            max-width: 640px;
            color: #c2c8da;
            font-size: 0.95rem;
            line-height: 1.65;
        }

        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .about-card {
            background-color: #12141a;
            border: 1px solid #232734;
            border-radius: 12px;
            padding: 22px;
        }

        .about-card h2 {
            margin: 0 0 10px;
            font-size: 1.15rem;
            font-weight: 800;
            color: #ffffff;
        }

        .about-card p {
            margin: 0;
            font-size: 0.9rem;
            color: #b4bcd0;
            line-height: 1.65;
        }

        .about-cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 8px;
        }

        .btn-cobalt {
            display: inline-flex;
            align-items: center;
            padding: 10px 18px;
            border-radius: 9px;
            background-color: #3b4cca;
            border: 1px solid #4c5ee0;
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn-cobalt:hover {
            background-color: #2f3eb3;
            text-decoration: none;
        }

        .btn-outline-dark {
            display: inline-flex;
            align-items: center;
            padding: 10px 18px;
            border-radius: 9px;
            background-color: #12141a;
            border: 1px solid #2b3144;
            color: #d4d8e6;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            transition: border-color 0.15s ease, color 0.15s ease;
        }

        .btn-outline-dark:hover {
            border-color: #3b4cca;
            color: #ffffff;
            text-decoration: none;
        }

        @media (max-width: 820px) {
            .cg-app-shell {
                flex-direction: column;
            }

            .cg-sidebar {
                width: 100%;
                height: auto;
                position: static;
                border-right: none;
                border-bottom: 1px solid #232734;
            }

            .cg-nav-scroll {
                flex-direction: row;
                flex-wrap: wrap;
                overflow-y: visible;
            }

            .cg-main-area {
                padding: 20px 16px 40px;
            }

            .cg-main-area::before {
                left: 0;
            }

            .page-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="cg-app-shell">
        <aside class="cg-sidebar" aria-label="Sidebar Navigasi">
            <div class="cg-sidebar-top">
                <a href="{{ route('home') }}" class="cg-brand-box">
                    <img src="{{ asset('images/logo-yu-main-yuk.png') }}" alt="Yu MAIN YUK!">
                </a>

                <nav class="cg-nav-scroll">
                    <a href="{{ route('home') }}" class="cg-nav-link">Beranda</a>
                    <a href="{{ route('home', ['section' => 'game']) }}" class="cg-nav-link">GAME</a>
                    <a href="{{ route('about') }}" class="cg-nav-link active">About</a>
                    <a href="{{ route('contact') }}" class="cg-nav-link">Contact</a>
                </nav>
            </div>

            <div class="cg-sidebar-bottom">
                @auth
                    <div class="cg-user-chip">Hai, <strong>{{ Auth::user()->name }}</strong></div>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="cg-logout-btn">Logout</button>
                    </form>
                @else
                    <div class="cg-auth-stack">
                        <a href="{{ route('login') }}" class="cg-auth-btn ghost">Login</a>
                        <a href="{{ route('register') }}" class="cg-auth-btn primary">Register</a>
                    </div>
                @endauth
            </div>
        </aside>

        <main class="cg-main-area">
            <section class="page-hero">
                <h1 class="page-title">Tentang <span>Yu MAIN YUK!</span></h1>
                <p class="page-subtitle">
                    Platform katalog gim interaktif yang menyajikan berbagai pilihan gim untuk dimainkan, lengkap dengan panduan cara main dan pratinjau visual sebelum mulai bermain.
                </p>
            </section>

            <div class="about-grid">
                <div class="about-card">
                    <h2>Apa Itu Yu MAIN YUK!?</h2>
                    <p>
                        Yu MAIN YUK! hadir sebagai ruang eksplorasi gim yang ringkas dan mudah diakses. Pengguna bisa mencari gim favorit, membaca petunjuk kontrol, melihat preview, lalu langsung meluncur ke tautan gim yang tersedia.
                    </p>
                </div>

                <div class="about-card">
                    <h2>Kurasi &amp; Kategori</h2>
                    <p>
                        Setiap gim dikelompokkan berdasarkan kategori agar lebih mudah ditemukan sesuai selera—mulai dari petualangan, teka-teki, hingga pengalaman gameplay yang menantang.
                    </p>
                </div>

                <div class="about-card">
                    <h2>Pengalaman Simpel</h2>
                    <p>
                        Antarmuka dirancang fokus pada konten gim tanpa distraksi berlebihan, sehingga waktu kamu bisa dipakai langsung untuk memilih dan memainkan gim yang paling menarik.
                    </p>
                </div>
            </div>

            <div class="about-cta-row">
                <a href="{{ route('home') }}" class="btn-cobalt">Jelajahi Katalog Gim</a>
                <a href="{{ route('contact') }}" class="btn-outline-dark">Hubungi Kami</a>
            </div>
        </main>
    </div>
</body>
</html>