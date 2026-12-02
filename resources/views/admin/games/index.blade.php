<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Gim - Admin Yu MAIN YUK!</title>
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

        /* Area Konten Polos Gelap + Pattern Logo Merata */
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

        .admin-top-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 20px;
            margin-bottom: 24px;
            border-bottom: 1px dashed #262b3d;
        }

        .admin-title {
            margin: 0 0 6px;
            font-size: 2rem;
            font-weight: 900;
            color: #ffffff;
            line-height: 1.15;
        }

        .admin-title span {
            color: #800000;
        }

        .admin-subtitle {
            margin: 0;
            color: #c2c8da;
            font-size: 0.92rem;
        }

        .btn-cobalt {
            display: inline-flex;
            align-items: center;
            padding: 10px 16px;
            border-radius: 9px;
            background-color: #3b4cca;
            border: 1px solid #4c5ee0;
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-cobalt:hover {
            background-color: #2f3eb3;
            text-decoration: none;
        }

        .admin-table-card {
            background-color: #12141a;
            border: 1px solid #232734;
            border-radius: 14px;
            padding: 18px;
            overflow-x: auto;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 640px;
        }

        .admin-table th,
        .admin-table td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #1e2330;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .admin-table th {
            color: #9da4b8;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .admin-table tr:last-child td {
            border-bottom: none;
        }

        .thumb-mini {
            width: 72px;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #282e40;
            display: block;
            background-color: #0d0e12;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-edit-sm {
            padding: 6px 11px;
            border-radius: 7px;
            border: 1px solid #2d3448;
            background-color: #191d28;
            color: #e6e9f2;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-edit-sm:hover {
            border-color: #3b4cca;
            color: #ffffff;
            text-decoration: none;
        }

        .btn-delete-sm {
            padding: 6px 11px;
            border-radius: 7px;
            border: 1px solid rgba(128, 0, 0, 0.65);
            background-color: rgba(128, 0, 0, 0.22);
            color: #ff9ca6;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-delete-sm:hover {
            background-color: #800000;
            color: #ffffff;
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
        }
    </style>
</head>
<body>
    <div class="cg-app-shell">
        <aside class="cg-sidebar" aria-label="Sidebar Admin">
            <div class="cg-sidebar-top">
                <a href="{{ route('admin.dashboard') }}" class="cg-brand-box">
                    <img src="{{ asset('images/logo-yu-main-yuk.png') }}" alt="Yu MAIN YUK!">
                </a>

                <nav class="cg-nav-scroll">
                    <a href="{{ route('admin.dashboard') }}" class="cg-nav-link">Dashboard</a>
                    <a href="{{ route('admin.games.index') }}" class="cg-nav-link active">Kelola Gim</a>
                    <a href="{{ route('admin.categories.index') }}" class="cg-nav-link">Kelola Kategori</a>
                    <a href="{{ route('home') }}" class="cg-nav-link">Lihat Katalog</a>
                </nav>
            </div>

            <div class="cg-sidebar-bottom">
                @auth
                    <div class="cg-user-chip">Admin: <strong>{{ Auth::user()->name }}</strong></div>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="cg-logout-btn">Logout</button>
                    </form>
                @endauth
            </div>
        </aside>

        <main class="cg-main-area">
            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <div class="admin-top-row">
                <div>
                    <h1 class="admin-title">Kelola <span>Gim.</span></h1>
                    <p class="admin-subtitle">Daftar seluruh gim yang tampil di katalog Yu MAIN YUK!.</p>
                </div>

                <a href="{{ route('admin.games.create') }}" class="btn-cobalt">+ Tambah Gim</a>
            </div>

            <div class="admin-table-card">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Thumbnail</th>
                            <th>Judul Gim</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($games as $game)
                            <tr>
                                <td>
                                    @if ($game->thumbnail)
                                        <img src="{{ asset('storage/' . $game->thumbnail) }}" alt="{{ $game->title }}" class="thumb-mini">
                                    @else
                                        <span style="color:#8d95ab; font-size:0.82rem;">Tidak ada</span>
                                    @endif
                                </td>
                                <td><strong>{{ $game->title }}</strong></td>
                                <td>{{ $game->category->name ?? '-' }}</td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('admin.games.edit', $game->id) }}" class="btn-edit-sm">Edit</a>
                                        <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus gim ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="color:#9da4b8; text-align:center;">Belum ada data gim.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>