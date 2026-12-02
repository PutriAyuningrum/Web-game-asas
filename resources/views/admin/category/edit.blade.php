<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Admin Yu MAIN YUK!</title>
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

        .page-badge {
            display: inline-block;
            padding: 4px 11px;
            border-radius: 999px;
            background-color: rgba(128, 0, 0, 0.25);
            border: 1px solid rgba(168, 28, 28, 0.55);
            color: #ff9ca8;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 8px;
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

        .top-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-back-dark {
            display: inline-flex;
            align-items: center;
            padding: 9px 15px;
            border-radius: 9px;
            background-color: #181c26;
            border: 1px solid #2b3144;
            color: #d4d8e6;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            transition: border-color 0.15s ease, color 0.15s ease;
        }

        .btn-back-dark:hover {
            border-color: #3b4cca;
            color: #ffffff;
            text-decoration: none;
        }

        .alert-error-box {
            max-width: 680px;
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 10px;
            background-color: rgba(128, 0, 0, 0.24);
            border: 1px solid rgba(185, 28, 28, 0.55);
            color: #ffb3bd;
            font-size: 0.88rem;
        }

        .alert-error-box ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .form-card-dark {
            max-width: 680px;
            background-color: #12141a;
            border: 1px solid #232734;
            border-radius: 14px;
            padding: 26px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.88rem;
            font-weight: 700;
            color: #e6e9f2;
        }

        .form-control-dark {
            width: 100%;
            padding: 11px 14px;
            border-radius: 9px;
            border: 1px solid #282e40;
            background-color: #0d0e12;
            color: #f4f6fb;
            font-size: 0.92rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control-dark::placeholder {
            color: #656c82;
        }

        .form-control-dark:focus {
            outline: none;
            border-color: #3b4cca;
            box-shadow: 0 0 0 3px rgba(59, 76, 202, 0.2);
        }

        .form-hint {
            display: block;
            margin-top: 6px;
            font-size: 0.78rem;
            color: #9da4b8;
        }

        .form-actions-bar {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #232734;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border-radius: 9px;
            background-color: rgba(128, 0, 0, 0.22);
            border: 1px solid rgba(168, 28, 28, 0.5);
            color: #ff9ca8;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .btn-cancel:hover {
            background-color: #800000;
            color: #ffffff;
            text-decoration: none;
        }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 22px;
            border-radius: 9px;
            background-color: #3b4cca;
            border: 1px solid #4c5ee0;
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.12s ease;
        }

        .btn-submit:hover {
            background-color: #2f3eb3;
            transform: translateY(-1px);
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
                padding: 20px 16px 48px;
            }

            .cg-main-area::before {
                left: 0;
            }

            .admin-title {
                font-size: 1.65rem;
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
                    <a href="{{ route('admin.games.index') }}" class="cg-nav-link">Kelola Gim</a>
                    <a href="{{ route('admin.categories.index') }}" class="cg-nav-link active">Kelola Kategori</a>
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
            <div class="admin-top-row">
                <div>
                    <span class="page-badge">Edit Kategori</span>
                    <h1 class="admin-title">Edit <span>Kategori.</span></h1>
                    <p class="admin-subtitle">Perbarui nama kategori <strong>{{ $category->name }}</strong> untuk katalog Yu MAIN YUK!.</p>
                </div>

                <div class="top-actions">
                    <a href="{{ route('admin.categories.index') }}" class="btn-back-dark">&larr; Kembali</a>
                    <a href="{{ route('home') }}" class="btn-back-dark">Beranda Katalog</a>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert-error-box">
                    <strong>Periksa kembali inputan kamu:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="form-card-dark">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $category->name) }}"
                        class="form-control-dark"
                        placeholder="Contoh: Horror, Survival, Arcade..."
                        required
                        autofocus
                    >
                    <span class="form-hint">Perubahan nama kategori akan langsung memengaruhi label gim yang terhubung.</span>
                </div>

                <div class="form-actions-bar">
                    <a href="{{ route('admin.categories.index') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Perubahan</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>