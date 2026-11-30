<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Coupon Card Platform</title>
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
            --color-danger: #ef4444;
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
                radial-gradient(circle at 50% 0%, rgba(0, 178, 75, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 100%, rgba(0, 117, 255, 0.07) 0%, transparent 45%),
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

        .auth-header {
            text-align: center;
            margin-bottom: 24px;
        }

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

        .auth-title {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.2;
            color: var(--color-ink);
            margin-bottom: 6px;
        }

        .auth-subtitle {
            font-size: 13px;
            font-weight: 500;
            color: var(--color-muted);
            line-height: 1.4;
        }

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

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--color-ink);
            margin-bottom: 7px;
        }

        .input-box {
            position: relative;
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
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(0, 178, 75, 0.16);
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

        .input-box input::placeholder {
            color: var(--color-faint);
        }

        .toggle-pw {
            background: transparent;
            border: none;
            color: var(--color-muted);
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.15s ease;
        }

        .toggle-pw:hover {
            color: var(--color-ink);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--color-muted);
            font-weight: 500;
            cursor: pointer;
            user-select: none;
        }

        .remember-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--color-primary);
            cursor: pointer;
        }

        .forgot-link {
            color: var(--color-secondary);
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.15s ease;
        }

        .forgot-link:hover {
            opacity: 0.85;
            text-decoration: underline;
        }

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
            transition: background-color 0.18s ease, transform 0.12s ease;
        }

        .btn-primary:hover {
            background-color: var(--color-primary-hover);
        }

        .btn-primary:active {
            transform: scale(0.99);
        }

        .back-home {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: var(--color-muted);
        }

        .back-home a {
            color: var(--color-ink);
            text-decoration: none;
            font-weight: 600;
        }

        .back-home a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <main class="auth-wrapper">
        <section class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#00b24b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                </div>
                <h1 class="auth-title">Welcome Back</h1>
                <p class="auth-subtitle">Sign in to your account to continue</p>
            </div>

            @if (session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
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

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-box">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-pw" id="togglePw" aria-label="Toggle password visibility">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn-primary">Sign In</button>
            </form>

            <div class="back-home">
                <a href="{{ route('home') }}">&larr; Back to Scratch Card Verification</a>
            </div>
        </section>
    </main>

    <script>
        (function () {
            const btn = document.getElementById('togglePw');
            const input = document.getElementById('password');
            if (!btn || !input) return;

            btn.addEventListener('click', function () {
                input.type = input.type === 'password' ? 'text' : 'password';
            });
        })();
    </script>
</body>
</html>
