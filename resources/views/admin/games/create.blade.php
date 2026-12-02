<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Gim Baru - Admin Yu MAIN YUK!</title>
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

        .form-card {
            max-width: 780px;
            background-color: #12141a;
            border: 1px solid #232734;
            border-radius: 14px;
            padding: 24px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 7px;
            font-size: 0.88rem;
            font-weight: 700;
            color: #e6e9f2;
        }

        .form-hint {
            display: block;
            margin-top: 6px;
            font-size: 0.78rem;
            color: #9da4b8;
        }

        .form-control-dark {
            width: 100%;
            padding: 11px 14px;
            border-radius: 9px;
            border: 1px solid #282e40;
            background-color: #0d0e12;
            color: #f4f6fb;
            font-size: 0.92rem;
            transition: border-color 0.15s ease;
        }

        .form-control-dark:focus {
            outline: none;
            border-color: #3b4cca;
        }

        .form-control-dark::placeholder {
            color: #6b7288;
        }

        textarea.form-control-dark {
            min-height: 105px;
            resize: vertical;
        }

        input[type="file"].form-control-dark {
            padding: 8px 10px;
            font-size: 0.86rem;
        }

        input[type="file"].form-control-dark::file-selector-button {
            margin-right: 12px;
            padding: 7px 13px;
            border-radius: 7px;
            border: 1px solid #383f66;
            background-color: #252a46;
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        input[type="file"].form-control-dark::file-selector-button:hover {
            background-color: #3b4cca;
        }

        .checkbox-row {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 0.9rem;
            font-weight: 700;
            color: #e6e9f2;
            cursor: pointer;
        }

        .checkbox-row input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: #3b4cca;
            cursor: pointer;
        }

        .error-box {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 9px;
            background-color: rgba(128, 0, 0, 0.25);
            border: 1px solid rgba(128, 0, 0, 0.75);
            color: #ffb3ba;
            font-size: 0.88rem;
        }

        .error-box ul {
            margin: 0;
            padding-left: 18px;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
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
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-cobalt:hover {
            background-color: #2f3eb3;
            text-decoration: none;
        }

        .btn-back-dark {
            display: inline-flex;
            align-items: center;
            padding: 10px 16px;
            border-radius: 9px;
            background-color: #181c26;
            border: 1px solid #2b3144;
            color: #d4d8e6;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-back-dark:hover {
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

            .admin-title {
                font-size: 1.7rem;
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
            <div class="admin-top-row">
                <div>
                    <h1 class="admin-title">Tambah <span>Gim Baru.</span></h1>
                    <p class="admin-subtitle">Lengkapi detail gim untuk ditampilkan di katalog Yu MAIN YUK!.</p>
                </div>

                <a href="{{ route('admin.games.index') }}" class="btn-back-dark">&larr; Kembali ke Kelola Gim</a>
            </div>

            <div class="form-card">
                @if ($errors->any())
                    <div class="error-box">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="title" class="form-label">Judul Gim</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            class="form-control-dark"
                            value="{{ old('title') }}"
                            placeholder="Contoh: Escape School"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select id="category_id" name="category_id" class="form-control-dark" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Deskripsi Gim</label>
                        <textarea
                            id="description"
                            name="description"
                            class="form-control-dark"
                            placeholder="Tuliskan cerita singkat atau gambaran gim..."
                            required
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="usage_guide" class="form-label">Cara Main / Petunjuk</label>
                        <textarea
                            id="usage_guide"
                            name="usage_guide"
                            class="form-control-dark"
                            placeholder="Contoh: WASD untuk gerak, Mouse untuk melihat sekitar, E untuk interaksi..."
                        >{{ old('usage_guide') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="play_url" class="form-label">Link / URL Gim</label>
                        <input
                            type="url"
                            id="play_url"
                            name="play_url"
                            class="form-control-dark"
                            value="{{ old('play_url') }}"
                            placeholder="https://..."
                        >
                        <span class="form-hint">Kosongkan bila gim masih berstatus Coming Soon.</span>
                    </div>

                    <div class="form-group">
                        <label for="video_file" class="form-label">File Video Preview</label>
                        <input
                            type="file"
                            id="video_file"
                            name="video_file"
                            class="form-control-dark"
                            accept="video/mp4,video/webm,video/ogg"
                        >
                        <span class="form-hint">Format MP4, WebM, atau OGG (maksimal 50MB).</span>
                    </div>

                    <div class="form-group">
                        <label for="thumbnail" class="form-label">Thumbnail Gim</label>
                        <input
                            type="file"
                            id="thumbnail"
                            name="thumbnail"
                            class="form-control-dark"
                            accept="image/jpg,image/jpeg,image/png,image/webp"
                        >
                        <span class="form-hint">Format JPG, JPEG, PNG, atau WebP (maksimal 2MB).</span>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-row">
                            <input
                                type="checkbox"
                                name="is_playable"
                                value="1"
                                {{ old('is_playable', true) ? 'checked' : '' }}
                            >
                            <span>Gim dapat dimainkan</span>
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-cobalt">Simpan Gim</button>
                        <a href="{{ route('admin.games.index') }}" class="btn-back-dark">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>