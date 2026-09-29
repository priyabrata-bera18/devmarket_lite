<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevMarket Lite - Email Verification OTP</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f6fb;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }
        table {
            border-collapse: collapse;
        }
        @media only screen and (max-width: 600px) {
            .email-card-body {
                padding: 24px 20px !important;
            }
            .otp-code {
                font-size: 28px !important;
                letter-spacing: 6px !important;
            }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6fb; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #334155;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4f6fb; padding: 40px 15px;">
        <tr>
            <td align="center">
                <!-- Card Container -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 560px; background-color: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(79, 70, 229, 0.08);">
                    
                    <!-- Header Bar with DevMarket Lite branding -->
                    <tr>
                        <td align="center" style="background: #4f46e5; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); padding: 26px 20px; text-align: center;">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" align="center">
                                <tr>
                                    <td align="center" style="vertical-align: middle;">
                                        <span style="color: #ffffff; font-size: 22px; font-weight: 700; letter-spacing: -0.5px;">DevMarket Lite</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Card Body -->
                    <tr>
                        <td class="email-card-body" style="padding: 36px 32px;">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <h1 style="color: #0f172a; font-size: 22px; font-weight: 700; margin: 0 0 14px 0; text-align: center;">Verify Your Email</h1>
                                        <p style="color: #475569; font-size: 15px; line-height: 1.6; margin: 0 0 28px 0; text-align: center;">
                                            Thanks for signing up for DevMarket Lite. Please use the verification code below to verify your email address.
                                        </p>
                                    </td>
                                </tr>

                                <!-- OTP Box -->
                                <tr>
                                    <td align="center" style="padding-bottom: 24px;">
                                        <div style="background-color: #f8fafc; border: 2px dashed #c7d2fe; border-radius: 12px; padding: 20px 16px; text-align: center; max-width: 380px; margin: 0 auto;">
                                            <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.2px; color: #6366f1; margin-bottom: 8px;">
                                                Verification Code
                                            </div>
                                            <div class="otp-code" style="font-family: 'Courier New', Courier, monospace; font-size: 36px; font-weight: 800; letter-spacing: 10px; color: #4338ca; padding-left: 10px;">
                                                {{ $otp }}
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Expiry Notice -->
                                <tr>
                                    <td align="center" style="padding-bottom: 24px;">
                                        <div style="background-color: #eef2ff; border-radius: 8px; padding: 10px 18px; display: inline-block; color: #4338ca; font-size: 13px; font-weight: 600; text-align: center;">
                                            ⏱ This code will expire in 10 minutes.
                                        </div>
                                    </td>
                                </tr>

                                <!-- Safe Ignore Notice -->
                                <tr>
                                    <td align="center">
                                        <p style="color: #94a3b8; font-size: 13px; line-height: 1.5; margin: 0; text-align: center;">
                                            If you did not create an account with DevMarket Lite, you can safely ignore this email.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="border-top: 1px solid #f1f5f9; padding: 20px 32px; text-align: center; background-color: #fafbfc;">
                            <p style="color: #94a3b8; font-size: 12px; margin: 0;">
                                &copy; DevMarket Lite. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
