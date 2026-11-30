<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — Coupon Card Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            min-height: 100%;
            width: 100%;
            background-color: var(--color-canvas);
            color: var(--color-ink);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .auth-wrapper {
            min-height: 100dvh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 20px;
            background:
                radial-gradient(circle at 50% 0%, rgba(0, 117, 255, 0.08) 0%, transparent 50%),
                var(--color-canvas);
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background-color: #1b1c1f;
            border: 1px solid var(--color-hairline);
            border-radius: 16px;
            padding: 32px 28px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
        }

        .auth-header { text-align: center; margin-bottom: 24px; }

        .auth-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 16px;
            border-radius: 999px;
            background-color: var(--color-surface);
            border: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-title { font-size: 22px; font-weight: 800; color: var(--color-ink); margin-bottom: 6px; }
        .auth-subtitle { font-size: 13px; font-weight: 500; color: var(--color-muted); line-height: 1.45; }

        .alert-success {
            background: rgba(0, 178, 75, 0.12);
            border: 1px solid rgba(0, 178, 75, 0.35);
            color: #4ade80;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--color-ink); margin-bottom: 7px; }

        .input-box {
            display: flex;
            align-items: center;
            background-color: var(--color-surface);
            border: 1px solid var(--color-hairline);
            border-radius: 10px;
            height: 46px;
            padding: 0 14px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .input-box:focus-within {
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 3px rgba(0, 117, 255, 0.18);
        }

        .input-box input {
            flex: 1;
            min-width: 0;
            background: transparent;
            border: none;
            outline: none;
            color: var(--color-ink);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 500;
        }

        .input-box input::placeholder { color: var(--color-faint); }

        .btn-primary {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 10px;
            background-color: var(--color-primary);
            color: var(--color-on-primary);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.18s ease;
        }

        .btn-primary:hover { background-color: var(--color-primary-hover); }

        .back-link {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
        }

        .back-link a {
            color: var(--color-muted);
            text-decoration: none;
            font-weight: 600;
        }

        .back-link a:hover { color: var(--color-ink); text-decoration: underline; }
    </style>
</head>
<body>
    <main class="auth-wrapper">
        <section class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0075ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                </div>
                <h1 class="auth-title">Reset Password</h1>
                <p class="auth-subtitle">Enter your email address and we'll send you a link to reset your password.</p>
            </div>

            @if (session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form id="forgotForm" action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-box">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <button type="submit" id="forgotSubmitBtn" class="btn-primary">Send Reset Link</button>
            </form>

            <script>
                (function () {
                    const form = document.getElementById('forgotForm');
                    const btn = document.getElementById('forgotSubmitBtn');
                    if (form && btn) {
                        form.addEventListener('submit', function () {
                            btn.disabled = true;
                            btn.style.opacity = '0.65';
                            btn.style.cursor = 'not-allowed';
                            btn.textContent = 'Sending...';
                        });
                    }
                })();
            </script>

            <div class="back-link">
                <a href="{{ route('login') }}">&larr; Back to Sign In</a>
            </div>
        </section>
    </main>
</body>
</html>
