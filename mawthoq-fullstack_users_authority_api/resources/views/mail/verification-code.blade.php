<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heading }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f1e8;font-family:Tahoma,Arial,sans-serif;color:#18332d;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f1e8;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border:1px solid #e4dfd2;border-radius:14px;overflow:hidden;">
                    <tr>
                        <td style="background:#123c32;padding:22px 26px;color:#ffffff;">
                            <div style="font-size:21px;font-weight:700;">موثوق</div>
                            <div style="font-size:12px;color:#b9d8cd;margin-top:4px;">سجل ملكية الأجهزة</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 26px;">
                            <h1 style="font-size:19px;margin:0 0 14px;color:#123c32;">
                                {{ $heading }}
                            </h1>
                            <p style="font-size:14px;line-height:1.9;margin:0 0 20px;">مرحباً {{ $name }}،</p>
                            <p style="font-size:14px;line-height:1.9;margin:0 0 18px;">
                                {{ $intro }} الرمز صالح لمدة {{ $minutes }} دقائق ويُستخدم مرة واحدة فقط.
                            </p>
                            <div dir="ltr" style="font-size:31px;letter-spacing:9px;font-weight:700;color:#0e7360;background:#eef8f4;border:1px solid #cfe8de;border-radius:10px;padding:16px 10px;text-align:center;margin:0 0 20px;">
                                {{ $code }}
                            </div>
                            <p style="font-size:12px;line-height:1.8;color:#6f7d77;margin:0;">
                                إذا لم تطلب هذا الرمز، تجاهل الرسالة ولا تشاركه مع أي شخص.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8f6ef;padding:14px 26px;color:#6f7d77;font-size:11px;text-align:center;">
                            موثوق — لا تشارك رمز التحقق مع أي شخص
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
