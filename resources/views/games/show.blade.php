<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $game->title ?? $game->name ?? 'Detail Gim' }} - Yu MAIN YUK!</title>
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
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-color: #0d0e12;
            background-image: url("{{ asset('images/logo-yu-main-yuk.png') }}");
            background-repeat: repeat;
            background-size: 210px auto;
            background-position: 0 0;
            opacity: 0.12;
            pointer-events: none;
            z-index: 0;
        }

        .detail-wrap {
            position: relative;
            z-index: 1;
            max-width: 940px;
            margin: 0 auto;
            padding: 28px 20px 56px;
        }

        .detail-top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .btn-back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 15px;
            border-radius: 8px;
            background-color: #12141a;
            border: 1px solid #282e40;
            color: #e6e9f2;
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            transition: border-color 0.15s ease, color 0.15s ease;
        }

        .btn-back-home:hover {
            border-color: #3b4cca;
            color: #ffffff;
            text-decoration: none;
        }

        .detail-card {
            background-color: #12141a;
            border: 1px solid #232734;
            border-radius: 14px;
            padding: 24px;
        }

        .detail-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
        }

        .detail-thumb-box {
            width: 260px;
            height: 162px;
            flex-shrink: 0;
            border-radius: 10px;
            overflow: hidden;
            background-color: #0d0e12;
            border: 1px solid #262c3f;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .detail-thumb-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .detail-thumb-empty {
            padding: 10px;
            text-align: center;
            font-size: 0.82rem;
            color: #8d95ab;
        }

        .detail-meta {
            flex: 1;
            min-width: 220px;
        }

        .detail-category-badge {
            display: inline-block;
            margin-bottom: 8px;
            padding: 5px 12px;
            border-radius: 999px;
            background-color: #252a46;
            border: 1px solid #383f66;
            color: #d8def8;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .detail-title {
            margin: 0 0 12px;
            font-size: 1.9rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.18;
        }

        .detail-action-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .btn-play-game {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 8px;
            background-color: #3b4cca;
            border: 1px solid #4c5ee0;
            color: #ffffff;
            font-weight: 800;
            font-size: 0.9rem;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .btn-play-game:hover {
            background-color: #2f3eb3;
            color: #ffffff;
            text-decoration: none;
        }

        .btn-locked-soon {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 8px;
            background-color: #181c26;
            border: 1px solid #2b3144;
            color: #a8b0c6;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .video-frame-box {
            width: 100%;
            aspect-ratio: 16 / 9;
            background-color: #0d0e12;
            border: 1px solid #242b3d;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .video-frame-box iframe,
        .video-frame-box video {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
            object-fit: contain;
            background-color: #0d0e12;
        }

        .video-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8d95ab;
            font-size: 0.92rem;
        }

        .detail-sections-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .detail-info-box {
            background-color: #0d0e12;
            border: 1px solid #232734;
            border-radius: 10px;
            padding: 18px;
        }

        .detail-info-heading {
            margin: 0 0 8px;
            font-size: 1rem;
            font-weight: 700;
            color: #c7d0ff;
        }

        .detail-info-text {
            margin: 0;
            color: #d6def5;
            white-space: pre-line;
            line-height: 1.65;
        }

        @media (max-width: 640px) {
            .detail-thumb-box {
                width: 100%;
                height: 190px;
            }

            .detail-title {
                font-size: 1.55rem;
            }
        }
    </style>
</head>
<body>
    @php
        $title = $game->title ?? $game->name ?? 'Judul Gim';
        $categoryName = $game->category->name ?? null;
        $description = $game->description ?? 'Belum ada deskripsi untuk gim ini.';
        $usageGuide = $game->usage_guide
            ?? $game->instructions
            ?? $game->guide
            ?? 'Belum ada panduan main untuk gim ini.';

        $playUrl = $game->play_url
            ?? $game->itch_url
            ?? $game->game_url
            ?? $game->url
            ?? null;

        $thumbUrl = null;
        if (!empty($game->thumbnail)) {
            $cleanThumb = ltrim(preg_replace('#^(storage/|/storage/)#', '', $game->thumbnail), '/');
            $thumbUrl = asset('storage/' . $cleanThumb);
        }

        $rawVideo = $game->video_path
            ?? $game->video_url
            ?? $game->preview_video
            ?? $game->video
            ?? null;

        $embedUrl = null;
        $directVideoUrl = null;

        if ($rawVideo) {
            if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{6,})/', $rawVideo, $matches)) {
                $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
            } elseif (\Illuminate\Support\Str::contains($rawVideo, 'youtube.com/embed/')) {
                $embedUrl = $rawVideo;
            } elseif (\Illuminate\Support\Str::startsWith($rawVideo, ['http://', 'https://'])) {
                $directVideoUrl = $rawVideo;
            } else {
                $cleanVideo = ltrim(preg_replace('#^(storage/|/storage/)#', '', $rawVideo), '/');
                $directVideoUrl = asset('storage/' . $cleanVideo);
            }
        }
    @endphp

    <div class="detail-wrap">
        <div class="detail-top-bar">
            <a href="{{ route('home') }}" class="btn-back-home">&larr; Kembali ke Beranda</a>
        </div>

        <div class="detail-card">
            <div class="detail-header">
                <div class="detail-thumb-box">
                    @if ($thumbUrl)
                        <img src="{{ $thumbUrl }}" alt="{{ $title }}">
                    @else
                        <span class="detail-thumb-empty">Thumbnail belum tersedia</span>
                    @endif
                </div>

                <div class="detail-meta">
                    @if ($categoryName)
                        <span class="detail-category-badge">{{ $categoryName }}</span>
                    @endif
                    <h1 class="detail-title">{{ $title }}</h1>

                    <div class="detail-action-row">
                        @if ($playUrl)
                            <a
                                href="{{ $playUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-play-game"
                            >
                                &#9654; Play
                            </a>
                        @else
                            <span class="btn-locked-soon">
                                &#128274; Coming Soon
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Video Preview --}}
            <div class="video-frame-box">
                @if ($embedUrl)
                    <iframe
                        src="{{ $embedUrl }}"
                        title="Video Preview {{ $title }}"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                @elseif ($directVideoUrl)
                    <video controls preload="metadata">
                        <source src="{{ $directVideoUrl }}" type="video/mp4">
                        Browser kamu tidak mendukung pemutaran video ini.
                    </video>
                @else
                    <div class="video-placeholder">Video preview belum tersedia.</div>
                @endif
            </div>

            {{-- Deskripsi & Panduan Main --}}
            <div class="detail-sections-grid">
                <div class="detail-info-box">
                    <h2 class="detail-info-heading">Deskripsi</h2>
                    <p class="detail-info-text">{{ $description }}</p>
                </div>

                <div class="detail-info-box">
                    <h2 class="detail-info-heading">Panduan Main</h2>
                    <p class="detail-info-text">{{ $usageGuide }}</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>