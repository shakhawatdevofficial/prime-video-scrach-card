<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scratch Card Verification</title>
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
            opacity: 0.72;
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
                ['title' => 'Midnight Horizon', 'tag' => '4K UHD', 'grad' => 'linear-gradient(135deg, #1b2838 0%, #2a475e 50%, #0f172a 100%)'],
                ['title' => 'Neon Drift', 'tag' => 'Sci-Fi', 'grad' => 'linear-gradient(135deg, #2e1065 0%, #4c1d95 50%, #0075ff 100%)'],
                ['title' => 'Alpine Echo', 'tag' => 'Drama', 'grad' => 'linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%)'],
                ['title' => 'Crimson Tideway', 'tag' => 'Thriller', 'grad' => 'linear-gradient(135deg, #450a0a 0%, #7f1d1d 55%, #1e1b4b 100%)'],
                ['title' => 'Aurora Protocol', 'tag' => 'Original', 'grad' => 'linear-gradient(135deg, #064e3b 0%, #00b24b 55%, #0f172a 100%)'],
                ['title' => 'Orbital Dawn', 'tag' => 'IMAX', 'grad' => 'linear-gradient(135deg, #0c1445 0%, #1d4ed8 55%, #020617 100%)'],
            ];
            $row2 = [
                ['title' => 'Shadow Citadel', 'tag' => 'Action', 'grad' => 'linear-gradient(135deg, #1e293b 0%, #334155 50%, #090d16 100%)'],
                ['title' => 'Velvet Frequency', 'tag' => 'Mystery', 'grad' => 'linear-gradient(135deg, #3b0764 0%, #6b21a8 50%, #111827 100%)'],
                ['title' => 'Emerald Valley', 'tag' => 'Adventure', 'grad' => 'linear-gradient(135deg, #052e16 0%, #15803d 55%, #0f172a 100%)'],
                ['title' => 'Solaris Nine', 'tag' => 'Sci-Fi', 'grad' => 'linear-gradient(135deg, #7c2d12 0%, #c2410c 50%, #1c1917 100%)'],
                ['title' => 'Glass Harbor', 'tag' => 'Crime', 'grad' => 'linear-gradient(135deg, #0f172a 0%, #0369a1 55%, #1e293b 100%)'],
                ['title' => 'Silent Meridian', 'tag' => '4K UHD', 'grad' => 'linear-gradient(135deg, #171717 0%, #404040 50%, #0a0a0a 100%)'],
            ];
            $row3 = [
                ['title' => 'Starlight Express', 'tag' => 'Cinema', 'grad' => 'linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #0075ff 100%)'],
                ['title' => 'Iron & Ash', 'tag' => 'Drama', 'grad' => 'linear-gradient(135deg, #27272a 0%, #52525b 50%, #18181b 100%)'],
                ['title' => 'Pacific Tempest', 'tag' => 'Action', 'grad' => 'linear-gradient(135deg, #082f49 0%, #0284c7 50%, #0f172a 100%)'],
                ['title' => 'Cipher Zero', 'tag' => 'Thriller', 'grad' => 'linear-gradient(135deg, #022c22 0%, #00b24b 55%, #111827 100%)'],
                ['title' => 'Golden Mirage', 'tag' => 'Original', 'grad' => 'linear-gradient(135deg, #422006 0%, #a16207 50%, #1c1917 100%)'],
                ['title' => 'Deep Current', 'tag' => 'Documentary', 'grad' => 'linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #020617 100%)'],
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
                            <div class="movie-card-overlay">
                                <span class="movie-tag">{{ $card['tag'] }}</span>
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
                            <div class="movie-card-overlay">
                                <span class="movie-tag">{{ $card['tag'] }}</span>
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
                            <div class="movie-card-overlay">
                                <span class="movie-tag">{{ $card['tag'] }}</span>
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
                <div class="icon-badge">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#f0f2f5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                        <path d="M9 12l2-2m0 4l4-4m-1 4l2-2" stroke="#00b24b" stroke-width="2" />
                    </svg>
                </div>

                <p class="eyebrow">REDEEM YOUR GIFT</p>
                <h1 class="card-heading">Scratch Card Verification</h1>
                <p class="card-subtitle">Enter the 11-digit code printed under your scratch card.</p>

                <form class="code-form" action="#" method="POST" onsubmit="event.preventDefault();">
                    @csrf
                    <div class="input-group">
                        <input
                            type="text"
                            id="scratch_code"
                            name="code"
                            class="code-input"
                            placeholder="Enter 11-digit code"
                            maxlength="11"
                            autocomplete="off"
                            inputmode="text"
                            required
                        >
                    </div>

                    <button type="submit" class="submit-btn">
                        <span>Verify Scratch Card</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </button>
                </form>

                <div class="security-note">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#00b24b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                    <span>Secure one-time redemption</span>
                </div>

                <div class="card-divider"></div>

                <div class="info-note">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0075ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4" />
                        <path d="M12 8h.01" />
                    </svg>
                    <span>Your card stays valid until you submit the claim form.</span>
                </div>
            </div>
            </div>
        </section>

        <footer class="form-footer-info">
                <div class="form-footer-row">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                    <a href="mailto:bd@primevideo.cards">bd@primevideo.cards</a>
                </div>
                <div class="form-footer-row">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <a href="tel:+8801748123456">+880 1748-123456</a>
                </div>
                <div>
                    Powered by <span class="brand-highlight">DigiGo</span> Freelancer Digital Experts Team operate in Bangladesh
                </div>
                <div class="copyright-text">
                    &copy; 2026 Amazon Primevideo.com All rights reserved.
                </div>
            </footer>
    </main>

    <script>
        (function () {
            const input = document.getElementById('scratch_code');
            const counter = document.getElementById('charCounter');

            if (!input || !counter) return;

            input.addEventListener('input', function () {
                const len = this.value.length;
                counter.textContent = len + ' / 11';
            });
        })();
    </script>
</body>
</html>
