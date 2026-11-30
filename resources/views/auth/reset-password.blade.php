<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password — Coupon Card Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #00b24b;
            --color-primary-hover: #00c954;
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
            background: var(--color-canvas);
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
        .auth-title { font-size: 22px; font-weight: 800; color: var(--color-ink); margin-bottom: 6px; }
        .auth-subtitle { font-size: 13px; font-weight: 500; color: var(--color-muted); }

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

        .form-group { margin-bottom: 16px; }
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

        .input-box input::placeholder { color: var(--color-faint); }

        .btn-primary {
            width: 100%;
            height: 46px;
            margin-top: 6px;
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
    </style>
</head>
<body>
    <main class="auth-wrapper">
        <section class="auth-card">
            <div class="auth-header">
                <h1 class="auth-title">Set New Password</h1>
                <p class="auth-subtitle">Choose a strong password for your account</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-box">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $email) }}"
                            placeholder="you@example.com"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">New Password</label>
                    <div class="input-box">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimum 8 characters"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <div class="input-box">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Re-enter new password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="btn-primary">Update Password</button>
            </form>
        </section>
    </main>
</body>
</html>
