@php
    $siteTitle = \App\Models\Setting::getValue('site_title', 'Coupon Card Platform — Scratch Card Verification');
    $seoDescription = \App\Models\Setting::getValue('seo_description', '');
    $seoKeywords = \App\Models\Setting::getValue('seo_keywords', '');
    $siteLogo = \App\Models\Setting::getValue('site_logo', '');
    $siteFavicon = \App\Models\Setting::getValue('site_favicon', '');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siteTitle }}</title>
    @if ($seoDescription !== '')
        <meta name="description" content="{{ $seoDescription }}">
    @endif
    @if ($seoKeywords !== '')
        <meta name="keywords" content="{{ $seoKeywords }}">
    @endif
    @if ($siteFavicon !== '')
        <link rel="icon" href="{{ asset($siteFavicon) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #00b24b;
            --color-primary-hover: #00c954;
            --color-secondary: #0075ff;
            --color-on-primary: #ffffff;
            --color-canvas: #141415;
            --color-surface: #2e3035;
            --color-hairline: #2d2f33;
            --color-ink: #f0f2f5;
            --color-muted: #9aa1b1;
            --color-faint: #53575f;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            min-height: 100%;
            width: 100%;
            background-color: var(--color-canvas);
            color: var(--color-ink);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow-x: hidden;
            overflow-y: auto;
            -webkit-font-smoothing: antialiased;
        }

        .page-wrapper {
            position: relative;
            width: 100%;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hero-section {
            position: relative;
            z-index: 2;
            width: 100%;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Tilted Scrolling Movie Background */
        .bg-marquee-stage {
            position: fixed;
            inset: -25%;
            z-index: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 20px;
            transform: rotate(-10deg) scale(1.1);
            pointer-events: none;
            user-select: none;
        }

        .marquee-row {
            display: flex;
            width: max-content;
            gap: 20px;
        }

        .marquee-track {
            display: flex;
            gap: 20px;
            flex-shrink: 0;
        }

        .marquee-ltr .marquee-track {
            animation: scroll-ltr 48s linear infinite;
        }

        .marquee-rtl .marquee-track {
            animation: scroll-rtl 52s linear infinite;
        }

        @keyframes scroll-ltr {
            0% {
                transform: translateX(-50%);
            }
            100% {
                transform: translateX(0%);
            }
        }

        @keyframes scroll-rtl {
            0% {
                transform: translateX(0%);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .movie-card {
            position: relative;
            width: 280px;
            height: 170px;
            border-radius: 16px;
            overflow: hidden;
            background-color: var(--color-surface);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45);
            flex-shrink: 0;
        }

        .movie-card-art {
            position: absolute;
            inset: 0;
            opacity: 0.78;
        }

        .movie-card-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.85;
        }

        .movie-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 6px;
        }

        .movie-rating {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 700;
            color: #fbbf24;
            background: rgba(20, 20, 21, 0.75);
            padding: 2px 7px;
            border-radius: 999px;
        }

        .movie-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(20, 20, 21, 0.05) 0%, rgba(20, 20, 21, 0.85) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 14px 16px;
        }

        .movie-tag {
            display: inline-block;
            width: fit-content;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--color-on-primary);
            background: rgba(0, 117, 255, 0.75);
            padding: 2px 7px;
            border-radius: 999px;
            margin-bottom: 6px;
        }

        .movie-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--color-ink);
            line-height: 1.25;
        }

        /* Vignette & Backdrop Dimmer */
        .bg-vignette {
            position: fixed;
            inset: 0;
            z-index: 1;
            background:
                radial-gradient(circle at 50% 50%, rgba(20, 20, 21, 0.52) 0%, rgba(20, 20, 21, 0.88) 72%, rgba(20, 20, 21, 0.96) 100%);
            pointer-events: none;
        }

        /* Center Verification Card */
        .card-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 440px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .verification-card {
            width: 100%;
            background: rgba(28, 30, 35, 0.88);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 32px 28px 26px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.08);
            text-align: center;
        }

        .icon-badge {
            width: 58px;
            height: 58px;
            margin: 0 auto 18px;
            border-radius: 999px;
            background: rgba(46, 48, 53, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        }

        .eyebrow {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--color-muted);
            margin-bottom: 8px;
        }

        .card-heading {
            font-size: 26px;
            font-weight: 800;
            line-height: 1.15;
            color: var(--color-ink);
            margin-bottom: 10px;
        }

        .card-subtitle {
            font-size: 13px;
            font-weight: 500;
            line-height: 1.45;
            color: var(--color-muted);
            margin-bottom: 24px;
        }

        .code-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
            background-color: rgba(46, 48, 53, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 0 14px;
            height: 48px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .input-group:focus-within {
            border-color: var(--color-primary);
            background-color: rgba(46, 48, 53, 0.95);
            box-shadow: 0 0 0 3px rgba(0, 178, 75, 0.18);
        }

        .input-prefix {
            color: var(--color-muted);
            font-size: 16px;
            font-weight: 700;
            padding-right: 12px;
            margin-right: 12px;
            border-right: 1px solid var(--color-hairline);
            user-select: none;
        }

        .code-input {
            flex: 1;
            min-width: 0;
            background: transparent;
            border: none;
            outline: none;
            color: var(--color-ink);
            font-family: 'JetBrains Mono', monospace;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-align: center;
        }

        .code-input::placeholder {
            color: var(--color-faint);
            font-family: 'JetBrains Mono', monospace;
            font-size: 15px;
            font-weight: 500;
            letter-spacing: 0.04em;
        }

        .submit-btn {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 10px;
            background-color: var(--color-primary);
            color: var(--color-on-primary);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.18s ease, transform 0.12s ease, box-shadow 0.18s ease;
            box-shadow: 0 8px 24px rgba(0, 178, 75, 0.28);
        }

        .submit-btn:hover {
            background-color: var(--color-primary-hover);
        }

        .submit-btn:active {
            transform: scale(0.99);
        }

        .submit-btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .verify-error {
            margin-top: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            font-size: 13px;
            font-weight: 600;
            display: none;
        }

        /* Smooth Animated Claim Modal */
        .claim-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 50;
            background: rgba(0, 0, 0, 0.72);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.28s ease, visibility 0.28s ease;
        }

        .claim-modal-backdrop.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .claim-modal-card {
            width: 100%;
            max-width: 440px;
            background-color: #1b1c1f;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 26px 24px;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.75);
            transform: translateY(18px) scale(0.96);
            opacity: 0;
            transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.28s ease;
        }

        .claim-modal-backdrop.open .claim-modal-card {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--color-ink);
        }

        .modal-close {
            background: transparent;
            border: none;
            color: var(--color-muted);
            font-size: 22px;
            cursor: pointer;
            line-height: 1;
        }

        .coupon-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(0, 178, 75, 0.14);
            border: 1px solid rgba(0, 178, 75, 0.35);
            color: #4ade80;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .modal-group {
            margin-bottom: 14px;
            text-align: left;
        }

        .modal-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--color-ink);
            margin-bottom: 6px;
        }

        .modal-input {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            border-radius: 10px;
            background-color: var(--color-surface);
            border: 1px solid var(--color-hairline);
            color: var(--color-ink);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            outline: none;
        }

        .modal-input:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(0, 178, 75, 0.16);
        }

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 18px;
            font-size: 12px;
            font-weight: 600;
            color: var(--color-muted);
        }

        .card-divider {
            height: 1px;
            width: 100%;
            background-color: var(--color-hairline);
            margin: 18px 0 16px;
        }

        .info-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 500;
            color: var(--color-muted);
            line-height: 1.4;
        }

        .form-footer-info {
            position: relative;
            z-index: 2;
            width: 100%;
            padding: 16px 20px 36px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            text-align: center;
            font-size: 12px;
            font-weight: 500;
            color: var(--color-muted);
            line-height: 1.4;
        }

        .form-footer-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .form-footer-row a {
            color: var(--color-muted);
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .form-footer-row a:hover {
            color: var(--color-ink);
        }

        .brand-highlight {
            color: #2997ff;
            font-weight: 600;
        }

        .copyright-text {
            margin-top: 2px;
            font-size: 11px;
            color: var(--color-faint);
        }

        @media (max-width: 480px) {
            .verification-card {
                padding: 26px 20px 22px;
            }
            .card-heading {
                font-size: 22px;
            }
            .movie-card {
                width: 220px;
                height: 136px;
            }
        }
    </style>
</head>
<body>
    <main class="page-wrapper">
        @php
            $row1 = [
                ['title' => 'Inception', 'tag' => 'Sci-Fi', 'rating' => '8.8', 'img' => 'https://image.tmdb.org/t/p/w500/edv5CZvWj09upOsy2Y6IwDhK8bt.jpg', 'grad' => 'linear-gradient(135deg, #1b2838 0%, #2a475e 50%, #0f172a 100%)'],
                ['title' => 'Interstellar', 'tag' => 'Sci-Fi', 'rating' => '8.7', 'img' => 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg', 'grad' => 'linear-gradient(135deg, #2e1065 0%, #4c1d95 50%, #0075ff 100%)'],
                ['title' => 'The Dark Knight', 'tag' => 'Action', 'rating' => '9.0', 'img' => 'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg', 'grad' => 'linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%)'],
                ['title' => 'Dune: Part Two', 'tag' => 'Adventure', 'rating' => '8.5', 'img' => 'https://image.tmdb.org/t/p/w500/1pdfLvkbY9ohJlCjQH2CZjjYVvJ.jpg', 'grad' => 'linear-gradient(135deg, #450a0a 0%, #7f1d1d 55%, #1e1b4b 100%)'],
                ['title' => 'Oppenheimer', 'tag' => 'Drama', 'rating' => '8.3', 'img' => 'https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg', 'grad' => 'linear-gradient(135deg, #064e3b 0%, #00b24b 55%, #0f172a 100%)'],
                ['title' => 'Top Gun: Maverick', 'tag' => 'Action', 'rating' => '8.2', 'img' => 'https://image.tmdb.org/t/p/w500/62HCnUTziyWcpDaBO2i1DX17ljH.jpg', 'grad' => 'linear-gradient(135deg, #0c1445 0%, #1d4ed8 55%, #020617 100%)'],
            ];
            $row2 = [
                ['title' => 'John Wick: Chapter 4', 'tag' => 'Action', 'rating' => '7.7', 'img' => 'https://image.tmdb.org/t/p/w500/vZloFAK7NmvMGKE7VkF5UHaz0I.jpg', 'grad' => 'linear-gradient(135deg, #1e293b 0%, #334155 50%, #090d16 100%)'],
                ['title' => 'Blade Runner 2049', 'tag' => 'Sci-Fi', 'rating' => '8.0', 'img' => 'https://image.tmdb.org/t/p/w500/gajva2L0rPYkEWjzgFlBXCAVBE5.jpg', 'grad' => 'linear-gradient(135deg, #3b0764 0%, #6b21a8 50%, #111827 100%)'],
                ['title' => 'Gladiator', 'tag' => 'Drama', 'rating' => '8.5', 'img' => 'https://image.tmdb.org/t/p/w500/ty8TGRuvJLPUmAR1H1nRIsgwvim.jpg', 'grad' => 'linear-gradient(135deg, #052e16 0%, #15803d 55%, #0f172a 100%)'],
                ['title' => 'Mad Max: Fury Road', 'tag' => 'Action', 'rating' => '8.1', 'img' => 'https://image.tmdb.org/t/p/w500/8tZYtuWezp8JbcsvHYO0O46tFbo.jpg', 'grad' => 'linear-gradient(135deg, #7c2d12 0%, #c2410c 50%, #1c1917 100%)'],
                ['title' => 'The Matrix', 'tag' => 'Sci-Fi', 'rating' => '8.7', 'img' => 'https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg', 'grad' => 'linear-gradient(135deg, #0f172a 0%, #0369a1 55%, #1e293b 100%)'],
                ['title' => 'Parasite', 'tag' => 'Thriller', 'rating' => '8.5', 'img' => 'https://image.tmdb.org/t/p/w500/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg', 'grad' => 'linear-gradient(135deg, #171717 0%, #404040 50%, #0a0a0a 100%)'],
            ];
            $row3 = [
                ['title' => 'Avengers: Endgame', 'tag' => 'Action', 'rating' => '8.4', 'img' => 'https://image.tmdb.org/t/p/w500/or06FN3Dka5tukK1e9sl16pB3iy.jpg', 'grad' => 'linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #0075ff 100%)'],
                ['title' => 'Joker', 'tag' => 'Crime', 'rating' => '8.4', 'img' => 'https://image.tmdb.org/t/p/w500/udDclJoHjfjb8Ekgsd4FDteOkCU.jpg', 'grad' => 'linear-gradient(135deg, #27272a 0%, #52525b 50%, #18181b 100%)'],
                ['title' => 'Spider-Man: Across the Spider-Verse', 'tag' => 'Animation', 'rating' => '8.6', 'img' => 'https://image.tmdb.org/t/p/w500/8Vt6mWEReuy4Of61Lnj5Xj704m8.jpg', 'grad' => 'linear-gradient(135deg, #082f49 0%, #0284c7 50%, #0f172a 100%)'],
                ['title' => 'The Shawshank Redemption', 'tag' => 'Drama', 'rating' => '9.3', 'img' => 'https://image.tmdb.org/t/p/w500/9cqNxx0GxF0bflZmeSMuL5tnGzr.jpg', 'grad' => 'linear-gradient(135deg, #022c22 0%, #00b24b 55%, #111827 100%)'],
                ['title' => 'Pulp Fiction', 'tag' => 'Crime', 'rating' => '8.9', 'img' => 'https://image.tmdb.org/t/p/w500/d5iIlFn5s0ImszYzBPb8JPIfbXD.jpg', 'grad' => 'linear-gradient(135deg, #422006 0%, #a16207 50%, #1c1917 100%)'],
                ['title' => 'Avatar: The Way of Water', 'tag' => 'Sci-Fi', 'rating' => '7.5', 'img' => 'https://image.tmdb.org/t/p/w500/t6HIqrRAclMCA60NsSmeqe9RmNV.jpg', 'grad' => 'linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #020617 100%)'],
            ];
        @endphp

        <!-- Tilted 3-Row Scrolling Movie Background -->
        <div class="bg-marquee-stage" aria-hidden="true">
            <!-- Row 1: Left to Right -->
            <div class="marquee-row marquee-ltr">
                <div class="marquee-track">
                    @foreach (array_merge($row1, $row1) as $card)
                        <div class="movie-card">
                            <div class="movie-card-art" style="background: {{ $card['grad'] }};"></div>
                            <img src="{{ $card['img'] }}" alt="{{ $card['title'] }}" class="movie-card-img" loading="lazy" onerror="this.style.display='none'">
                            <div class="movie-card-overlay">
                                <div class="movie-meta">
                                    <span class="movie-tag" style="margin-bottom: 0;">{{ $card['tag'] }}</span>
                                    <span class="movie-rating">&#9733; {{ $card['rating'] }}</span>
                                </div>
                                <span class="movie-title">{{ $card['title'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Row 2: Right to Left -->
            <div class="marquee-row marquee-rtl">
                <div class="marquee-track">
                    @foreach (array_merge($row2, $row2) as $card)
                        <div class="movie-card">
                            <div class="movie-card-art" style="background: {{ $card['grad'] }};"></div>
                            <img src="{{ $card['img'] }}" alt="{{ $card['title'] }}" class="movie-card-img" loading="lazy" onerror="this.style.display='none'">
                            <div class="movie-card-overlay">
                                <div class="movie-meta">
                                    <span class="movie-tag" style="margin-bottom: 0;">{{ $card['tag'] }}</span>
                                    <span class="movie-rating">&#9733; {{ $card['rating'] }}</span>
                                </div>
                                <span class="movie-title">{{ $card['title'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Row 3: Left to Right -->
            <div class="marquee-row marquee-ltr">
                <div class="marquee-track">
                    @foreach (array_merge($row3, $row3) as $card)
                        <div class="movie-card">
                            <div class="movie-card-art" style="background: {{ $card['grad'] }};"></div>
                            <img src="{{ $card['img'] }}" alt="{{ $card['title'] }}" class="movie-card-img" loading="lazy" onerror="this.style.display='none'">
                            <div class="movie-card-overlay">
                                <div class="movie-meta">
                                    <span class="movie-tag" style="margin-bottom: 0;">{{ $card['tag'] }}</span>
                                    <span class="movie-rating">&#9733; {{ $card['rating'] }}</span>
                                </div>
                                <span class="movie-title">{{ $card['title'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-vignette" aria-hidden="true"></div>

        <!-- Center Scratch Card Verification Form -->
        <section class="hero-section">
            <div class="card-container">
                <div class="verification-card">
                <div style="margin: 0 auto 18px; display: flex; justify-content: center; align-items: center;">
                    @if ($siteLogo !== '')
                        <img src="{{ asset($siteLogo) }}" alt="{{ $siteTitle }}" style="max-height: 36px; width: auto; display: block;">
                    @else
                        <svg width="110" height="30" viewBox="0 0 110 30" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Prime Video">
                            <text x="4" y="19" fill="#f0f2f5" font-family="Inter, sans-serif" font-size="16" font-weight="800" letter-spacing="-0.02em">prime video</text>
                            <path d="M18 24.5C36 30 62 30 84 23.5" stroke="#00a8e1" stroke-width="2.4" stroke-linecap="round"/>
                            <path d="M80 21.5L85.5 23.2L82.5 27.5" stroke="#00a8e1" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    @endif
                </div>

                <p class="eyebrow">REDEEM YOUR GIFT</p>
                <h1 class="card-heading">Scratch Card Verification</h1>
                <p class="card-subtitle">Enter code printed under your scratch card.</p>

                <form id="verifyForm" class="code-form">
                    @csrf
                    <div class="input-group">
                        <input
                            type="text"
                            id="scratch_code"
                            name="code"
                            class="code-input"
                            placeholder="Enter 8–12 digit code"
                            maxlength="12"
                            minlength="8"
                            inputmode="numeric"
                            autocomplete="off"
                            required
                        >
                    </div>

                    <button type="submit" id="verifyBtn" class="submit-btn">
                        <span id="verifyBtnText">Verify</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </button>

                    <div id="verifyError" class="verify-error"></div>
                </form>
            </div>
            </div>
        </section>

        @php
            $siteEmail = \App\Models\Setting::getValue('site_email', 'bd@primevideo.cards');
            $sitePhone = \App\Models\Setting::getValue('site_phone', '+880 1748-123456');
            $sitePoweredBy = \App\Models\Setting::getValue('site_powered_by', 'Freelancer Digital Experts Team operate in Bangladesh');
            $siteCopyright = \App\Models\Setting::getValue('site_copyright', '© 2026 Amazon Primevideo.com All rights reserved.');
        @endphp

        <footer class="form-footer-info">
                <div class="form-footer-row">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <a href="mailto:{{ $siteEmail }}">{{ $siteEmail }}</a>
                </div>
                <div class="form-footer-row">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <a href="tel:{{ preg_replace('/\s+/', '', $sitePhone) }}">{{ $sitePhone }}</a>
                </div>
                <div>
                    Powered by <span class="brand-highlight">DigiGo</span> {{ $sitePoweredBy }}
                </div>
                <div class="copyright-text">
                    {{ $siteCopyright }}
                </div>
            </footer>
    </main>

    <!-- Smooth Animated Claim Order Modal -->
    <div class="claim-modal-backdrop" id="claimModal">
        <div class="claim-modal-card">
            <div class="modal-header">
                <h2 class="modal-title">Claim Your Gift</h2>
                <button type="button" class="modal-close" id="closeClaimModal">&times;</button>
            </div>

            <div class="coupon-pill">
                <span>Coupon:</span>
                <span id="modalCouponCode"></span>
            </div>

            <div id="claimError" class="verify-error" style="margin-top: 0; margin-bottom: 14px;"></div>
            <div id="claimSuccess" style="display: none; padding: 14px; border-radius: 10px; background: rgba(0, 178, 75, 0.14); border: 1px solid rgba(0, 178, 75, 0.35); color: #4ade80; font-size: 13px; font-weight: 600; text-align: center; margin-bottom: 10px;"></div>

            <form id="claimForm">
                <input type="hidden" id="claim_code" name="code">

                <div class="modal-group">
                    <label for="claim_name" class="modal-label">Full Name (Letters only)</label>
                    <input type="text" id="claim_name" name="name" class="modal-input" placeholder="Enter your full name" required>
                </div>

                <div class="modal-group">
                    <label for="claim_phone" class="modal-label">Phone Number (11-digit BD)</label>
                    <input type="text" id="claim_phone" name="phone" class="modal-input" placeholder="01712345678" maxlength="11" minlength="11" inputmode="numeric" required>
                </div>

                <div class="modal-group">
                    <label for="claim_email" class="modal-label">Email Address</label>
                    <input type="email" id="claim_email" name="email" class="modal-input" placeholder="you@example.com" required>
                </div>

                <button type="submit" id="confirmOrderBtn" class="submit-btn" style="margin-top: 6px;">
                    Confirm Order
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const csrfToken = @json(csrf_token());
            const verifyUrl = @json(route('coupon.verify'));
            const claimUrl = @json(route('order.claim'));

            const codeInput = document.getElementById('scratch_code');
            const verifyForm = document.getElementById('verifyForm');
            const verifyBtn = document.getElementById('verifyBtn');
            const verifyBtnText = document.getElementById('verifyBtnText');
            const verifyError = document.getElementById('verifyError');

            const claimModal = document.getElementById('claimModal');
            const closeClaimModal = document.getElementById('closeClaimModal');
            const claimForm = document.getElementById('claimForm');
            const claimName = document.getElementById('claim_name');
            const claimPhone = document.getElementById('claim_phone');
            const claimError = document.getElementById('claimError');
            const claimSuccess = document.getElementById('claimSuccess');
            const confirmOrderBtn = document.getElementById('confirmOrderBtn');

            if (codeInput) {
                codeInput.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 12);
                });
            }

            if (claimName) {
                claimName.addEventListener('input', function () {
                    this.value = this.value.replace(/[0-9]/g, '');
                });
            }

            if (claimPhone) {
                claimPhone.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 11);
                });
            }

            if (closeClaimModal) {
                closeClaimModal.addEventListener('click', function () {
                    claimModal.classList.remove('open');
                });
            }

            verifyForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                verifyError.style.display = 'none';
                verifyBtn.disabled = true;
                verifyBtnText.textContent = 'Verifying...';

                try {
                    const res = await fetch(verifyUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ code: codeInput.value }),
                    });

                    const data = await res.json();

                    if (res.status === 429) {
                        verifyError.textContent = 'Too many attempts. Please try again in a minute.';
                        verifyError.style.display = 'block';
                        return;
                    }

                    if (!res.ok || !data.valid) {
                        verifyError.textContent = data.message || 'Invalid coupon code.';
                        verifyError.style.display = 'block';
                        return;
                    }

                    document.getElementById('modalCouponCode').textContent = data.code;
                    document.getElementById('claim_code').value = data.code;
                    claimError.style.display = 'none';
                    claimSuccess.style.display = 'none';
                    claimForm.style.display = 'block';
                    claimForm.reset();
                    document.getElementById('claim_code').value = data.code;
                    claimModal.classList.add('open');
                } catch (err) {
                    verifyError.textContent = 'Network error. Please try again.';
                    verifyError.style.display = 'block';
                } finally {
                    verifyBtn.disabled = false;
                    verifyBtnText.textContent = 'Verify';
                }
            });

            claimForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                claimError.style.display = 'none';
                confirmOrderBtn.disabled = true;
                confirmOrderBtn.textContent = 'Confirming...';

                try {
                    const res = await fetch(claimUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            code: document.getElementById('claim_code').value,
                            name: claimName.value,
                            phone: claimPhone.value,
                            email: document.getElementById('claim_email').value,
                        }),
                    });

                    const data = await res.json();

                    if (!res.ok || !data.success) {
                        const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
                        claimError.textContent = firstError || data.message || 'Could not confirm order.';
                        claimError.style.display = 'block';
                        return;
                    }

                    claimForm.style.display = 'none';
                    claimSuccess.textContent = data.message;
                    claimSuccess.style.display = 'block';
                    codeInput.value = '';
                } catch (err) {
                    claimError.textContent = 'Network error. Please try again.';
                    claimError.style.display = 'block';
                } finally {
                    confirmOrderBtn.disabled = false;
                    confirmOrderBtn.textContent = 'Confirm Order';
                }
            });
        })();
    </script>
</body>
</html>
