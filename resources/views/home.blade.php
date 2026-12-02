<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yu MAIN YUK! - Katalog Gim</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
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

        /* Area Konten Polos Gelap + Pattern Logo Merata */
        .cg-main-area {
            position: relative;
            flex: 1;
            min-width: 0;
            padding: 28px 32px 52px;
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

        .cg-hero-block {
            padding-bottom: 28px;
            margin-bottom: 28px;
            border-bottom: 1px dashed #262b3d;
        }

        .cg-hero-title {
            margin: 0 0 10px;
            font-size: 2.35rem;
            line-height: 1.12;
            font-weight: 900;
            color: #ffffff;
            max-width: 660px;
        }

        .cg-hero-title span {
            color: #800000;
        }

        .cg-hero-desc {
            margin: 0 0 20px;
            max-width: 560px;
            color: #b4bcd0;
            font-size: 0.94rem;
            line-height: 1.6;
        }

        .cg-hero-search {
            max-width: 420px;
            width: 100%;
        }

        .cg-hero-search input {
            width: 100%;
            padding: 11px 14px;
            border-radius: 8px;
            border: 1px solid #262b3d;
            background-color: #141720;
            color: #f4f6fb;
            font-size: 0.9rem;
        }

        .cg-hero-search input::placeholder {
            color: #6b7288;
        }

        .cg-hero-search input:focus {
            outline: none;
            border-color: #3b4cca;
        }

        .cg-catalog-head {
            margin-bottom: 14px;
            scroll-margin-top: 24px;
        }

        .cg-catalog-title {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 800;
            color: #ffffff;
        }

        .cg-category-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .cg-category-pill {
            padding: 7px 15px;
            border-radius: 999px;
            background-color: #12141a;
            border: 1px solid #262c3f;
            color: #d4d8e6;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .cg-category-pill:hover {
            border-color: #3b4cca;
            color: #ffffff;
        }

        .cg-category-pill.active {
            background-color: #3b4cca;
            border-color: #4c5ee0;
            color: #ffffff;
        }

        .cg-games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }

        .cg-game-card {
            display: block;
            text-decoration: none;
            color: inherit;
            min-width: 0;
        }

        .cg-game-card:hover {
            text-decoration: none;
        }

        .cg-game-thumb {
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 10px;
            overflow: hidden;
            background-color: #141720;
            border: 2px solid #23283a;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.15s ease, border-color 0.15s ease;
        }

        .cg-game-card:hover .cg-game-thumb {
            transform: translateY(-3px);
            border-color: #3b4cca;
        }

        .cg-game-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .cg-game-thumb-empty {
            padding: 12px;
            text-align: center;
            color: #8e96ad;
            font-size: 0.86rem;
            font-weight: 600;
        }

        .cg-game-name {
            margin: 9px 2px 0;
            font-size: 0.98rem;
            font-weight: 700;
            color: #f4f6fb;
            line-height: 1.35;
            word-wrap: break-word;
            transition: color 0.15s ease;
        }

        .cg-game-card:hover .cg-game-name {
            color: #8ea0ff;
        }

        .cg-empty-filter {
            grid-column: 1 / -1;
            background-color: #12141a;
            border: 1px solid #232734;
            border-radius: 10px;
            padding: 18px;
            color: #9da4b8;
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

            .cg-hero-title {
                font-size: 1.85rem;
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
                    <a href="{{ route('home') }}" class="cg-nav-link {{ request('section') === 'game' ? '' : 'active' }}">Beranda</a>
                    <a href="{{ route('home', ['section' => 'game']) }}#daftar-game" class="cg-nav-link {{ request('section') === 'game' ? 'active' : '' }}">Game</a>
                    <a href="{{ route('about') }}" class="cg-nav-link">About</a>
                    <a href="{{ route('contact') }}" class="cg-nav-link">Contact</a>

                    @auth
                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="cg-nav-link" style="margin-top: 8px; border: 1px solid rgba(59, 76, 202, 0.5); background-color: rgba(59, 76, 202, 0.18); color: #ffffff;">
                                &larr; Panel Admin
                            </a>
                        @endif
                    @endauth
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
            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <section class="cg-hero-block">
                <h1 class="cg-hero-title">Main Game Jadi <span>Lebih Seru.</span></h1>
                <p class="cg-hero-desc">
                    Pilih gim yang mau kamu cobain dan mainkan. Temukan seru versi dirimu!
                </p>

                <form action="{{ route('home') }}" method="GET" class="cg-hero-search">
                    @if (request('section'))
                        <input type="hidden" name="section" value="{{ request('section') }}">
                    @endif
                    <input
                        type="text"
                        id="cgSearchInput"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari nama gim..."
                    >
                </form>
            </section>

            <section id="daftar-game" class="cg-catalog-head">
                <h2 class="cg-catalog-title">Gim yang Direkomendasikan</h2>
            </section>

            @if (isset($categories) && $categories->count())
                <div class="cg-category-bar" id="cgCategoryBar" role="tablist" aria-label="Filter Kategori Gim">
                    <button type="button" class="cg-category-pill active" data-category="all">Semua</button>
                    @foreach ($categories as $category)
                        <button type="button" class="cg-category-pill" data-category="{{ $category->id }}">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            @endif

            <div class="cg-games-grid" id="cgGamesGrid">
                @forelse ($games as $game)
                    @php
                        $thumbUrl = null;
                        if (!empty($game->thumbnail)) {
                            $cleanThumb = ltrim(preg_replace('#^(storage/|/storage/)#', '', $game->thumbnail), '/');
                            $thumbUrl = asset('storage/' . $cleanThumb);
                        }
                    @endphp

                    @auth
                        <a
                            href="{{ route('games.show', $game->slug) }}"
                            class="cg-game-card"
                            data-category="{{ $game->category_id }}"
                            data-title="{{ strtolower($game->title) }}"
                        >
                            <div class="cg-game-thumb">
                                @if ($thumbUrl)
                                    <img src="{{ $thumbUrl }}" alt="{{ $game->title }}">
                                @else
                                    <span class="cg-game-thumb-empty">{{ $game->title }}</span>
                                @endif
                            </div>
                            <h3 class="cg-game-name">{{ $game->title }}</h3>
                        </a>
                    @else
                        <div
                            class="cg-game-card"
                            style="cursor: not-allowed;"
                            title="Login terlebih dahulu untuk membuka gim"
                            data-category="{{ $game->category_id }}"
                            data-title="{{ strtolower($game->title) }}"
                        >
                            <div class="cg-game-thumb">
                                @if ($thumbUrl)
                                    <img src="{{ $thumbUrl }}" alt="{{ $game->title }}">
                                @else
                                    <span class="cg-game-thumb-empty">{{ $game->title }}</span>
                                @endif
                            </div>
                            <h3 class="cg-game-name">{{ $game->title }}</h3>
                        </div>
                    @endauth
                @empty
                    <div class="cg-empty-filter">
                        Belum ada data gim yang cocok ditemukan.
                    </div>
                @endforelse

                <div class="cg-empty-filter" id="cgNoMatchMsg" style="display: none;">
                    Tidak ada gim yang cocok dengan kategori atau kata kunci tersebut.
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const pills = document.querySelectorAll('#cgCategoryBar .cg-category-pill');
            const cards = document.querySelectorAll('#cgGamesGrid .cg-game-card');
            const searchInput = document.getElementById('cgSearchInput');
            const noMatchMsg = document.getElementById('cgNoMatchMsg');

            let activeCategory = 'all';

            function applyFilters() {
                const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach((card) => {
                    const cardCategory = String(card.getAttribute('data-category') || '');
                    const cardTitle = String(card.getAttribute('data-title') || '').toLowerCase();

                    const matchCategory = activeCategory === 'all' || cardCategory === activeCategory;
                    const matchKeyword = !keyword || cardTitle.includes(keyword);
                    const isMatch = matchCategory && matchKeyword;

                    card.style.display = isMatch ? '' : 'none';
                    if (isMatch) {
                        visibleCount++;
                    }
                });

                if (noMatchMsg && cards.length > 0) {
                    noMatchMsg.style.display = visibleCount === 0 ? '' : 'none';
                }
            }

            pills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    pills.forEach((p) => p.classList.remove('active'));
                    pill.classList.add('active');
                    activeCategory = String(pill.getAttribute('data-category') || 'all');
                    applyFilters();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilters);
                if (searchInput.value.trim() !== '') {
                    applyFilters();
                }
            }
        })();
    </script>

    @if (request('section') === 'game')
        <script>
            window.addEventListener('DOMContentLoaded', function () {
                const target = document.getElementById('daftar-game');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        </script>
    @endif
</body>
</html>