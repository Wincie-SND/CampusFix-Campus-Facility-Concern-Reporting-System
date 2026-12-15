<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;background:#f4f7f6;color:#1d302f;font-family:Arial,sans-serif">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 16px;background:#f4f7f6">
        <tr><td align="center">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;border:1px solid #e4ebe8;border-radius:16px;background:#fff">
                <tr><td style="padding:32px">
                    <p style="margin:0;color:#16826b;font-size:12px;font-weight:bold;letter-spacing:2px;text-transform:uppercase">CampusFix</p>
                    <h1 style="margin:18px 0 10px;font-size:24px;line-height:1.25">Verify your email address</h1>
                    <p style="margin:0;color:#63736e;font-size:15px;line-height:1.6">Hi {{ $userName }}, confirm this email address to finish setting up your CampusFix account.</p>
                    <p style="margin:26px 0">
                        <a href="{{ $verificationUrl }}" style="display:inline-block;border-radius:8px;background:#16826b;padding:13px 20px;color:#fff;font-size:14px;font-weight:bold;text-decoration:none">Verify email</a>
                    </p>
                    <p style="margin:0;color:#7c8985;font-size:13px;line-height:1.6">This link expires in {{ $expiresMinutes }} minutes. If you did not create a CampusFix account, you can ignore this email.</p>
                    <p style="margin:24px 0 0;color:#a0aaa6;font-size:12px;line-height:1.5">If the button does not work, copy this link into your browser:<br><a href="{{ $verificationUrl }}" style="color:#16826b;word-break:break-all">{{ $verificationUrl }}</a></p>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
