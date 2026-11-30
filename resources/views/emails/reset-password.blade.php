<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
</head>
<body style="margin: 0; padding: 0; background-color: #141415; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #f0f2f5;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #141415; padding: 36px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 460px; background-color: #1b1c1f; border: 1px solid #2d2f33; border-radius: 16px; overflow: hidden;">
                    <tr>
                        <td style="padding: 28px 28px 20px; text-align: center;">
                            <div style="display: inline-block; background-color: #2e3035; color: #00b24b; font-size: 11px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; padding: 5px 12px; border-radius: 999px; margin-bottom: 14px;">
                                COUPON CARD PLATFORM
                            </div>
                            <h1 style="margin: 0; font-size: 20px; font-weight: 800; color: #f0f2f5;">
                                Reset Your Password
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 0 28px 28px; text-align: center;">
                            <p style="margin: 0 0 22px; font-size: 14px; line-height: 1.55; color: #9aa1b1;">
                                We received a request to reset your password. Click the button below to choose a new one.
                            </p>

                            <a href="{{ $url }}" style="display: inline-block; background-color: #00b24b; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 700; padding: 12px 26px; border-radius: 10px;">
                                Reset Password
                            </a>

                            <p style="margin: 22px 0 0; font-size: 12px; line-height: 1.5; color: #53575f;">
                                This link expires in {{ config('auth.passwords.'.config('auth.defaults.passwords').'.expire') }} minutes. If you didn't request this, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
