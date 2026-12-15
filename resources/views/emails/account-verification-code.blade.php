<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;background:#f4f7f6;color:#1d302f;font-family:Arial,sans-serif">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 16px;background:#f4f7f6">
        <tr><td align="center">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;border:1px solid #e4ebe8;border-radius:16px;background:#fff">
                <tr><td style="padding:32px">
                    <p style="margin:0;color:#16826b;font-size:12px;font-weight:bold;letter-spacing:2px;text-transform:uppercase">CampusFix</p>
                    <h1 style="margin:18px 0 10px;font-size:24px;line-height:1.25">{{ $purpose === \App\Services\AccountVerificationCodeService::EMAIL_CHANGE ? 'Verify your new email' : 'Confirm your password change' }}</h1>
                    <p style="margin:0;color:#63736e;font-size:15px;line-height:1.6">Hi {{ $userName }}, use this one-time code to {{ $purpose === \App\Services\AccountVerificationCodeService::EMAIL_CHANGE ? 'confirm your new CampusFix email address' : 'continue changing your CampusFix password' }}.</p>
                    <p style="margin:24px 0;border-radius:10px;background:#edf6f1;padding:18px;color:#0d443c;font-family:monospace;font-size:30px;font-weight:bold;letter-spacing:8px;text-align:center">{{ $code }}</p>
                    <p style="margin:0;color:#7c8985;font-size:13px;line-height:1.6">This code expires in {{ $expiresMinutes }} minutes and can only be used once. If you did not request it, ignore this email and keep your password private.</p>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
