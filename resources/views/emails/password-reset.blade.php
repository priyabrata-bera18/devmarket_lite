<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Your DevMarket Lite Password</title>
</head>
<body style="margin:0;padding:0;background:#f4f5fb;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:linear-gradient(135deg,#6366f1,#8b5cf6);padding:28px 32px;text-align:center;">
                            <h1 style="margin:0;color:#ffffff;font-size:22px;letter-spacing:-0.02em;">DevMarket Lite</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <h2 style="margin:0 0 12px;font-size:20px;color:#0f172a;">Hello {{ $userName }},</h2>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#475569;">
                                We received a request to reset the password for your DevMarket Lite account. Click the button below to choose a new password.
                            </p>
                            <p style="margin:24px 0;text-align:center;">
                                <a href="{{ $resetUrl }}" style="display:inline-block;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#ffffff;text-decoration:none;padding:13px 28px;border-radius:999px;font-weight:bold;font-size:15px;">
                                    Reset Password
                                </a>
                            </p>
                            <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#64748b;">
                                This password reset link will expire in <strong>{{ $expireMinutes }} minutes</strong> and can only be used once.
                            </p>
                            <p style="margin:0;font-size:13px;line-height:1.6;color:#94a3b8;">
                                If you did not request a password reset, you can safely ignore this email — your password will remain unchanged. For your security, never share this link with anyone.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
