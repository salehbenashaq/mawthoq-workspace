<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>مرحباً بك في موثوق</title>
</head>
<body style="margin:0;padding:0;background:#f4f1e8;font-family:Tahoma,Arial,sans-serif;color:#18332d;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f1e8;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:580px;background:#ffffff;border:1px solid #e4dfd2;border-radius:14px;overflow:hidden;">
                    <tr>
                        <td style="background:#123c32;padding:22px 26px;color:#ffffff;">
                            <div style="font-size:21px;font-weight:700;">موثوق</div>
                            <div style="font-size:12px;color:#b9d8cd;margin-top:4px;">سجل ملكية الأجهزة</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 26px;">
                            <h1 style="font-size:20px;margin:0 0 14px;color:#123c32;">مرحباً {{ $user->full_name }}</h1>
                            <p style="font-size:14px;line-height:1.9;margin:0 0 12px;">
                                تم إنشاء حسابك في منصة موثوق بنجاح. أصبح بإمكانك تسجيل أجهزتك وفحص الأجهزة قبل الشراء.
                            </p>
                            @if ($user->isShopOwner())
                                <p style="font-size:14px;line-height:1.9;margin:0 0 12px;">
                                    ملف المحل التجاري وصل إلى فريق المراجعة. ستتم مراجعة وثيقة الهوية والبيانات التجارية، وسيصلك تنبيه بالنتيجة.
                                </p>
                            @else
                                <p style="font-size:14px;line-height:1.9;margin:0 0 12px;">
                                    وثيقة الهوية وصلت إلى فريق المراجعة. ستتم مطابقة الرقم مع الصورة، وسيصلك تنبيه بالنتيجة.
                                </p>
                            @endif
                            <p style="font-size:14px;line-height:1.9;margin:0 0 22px;">
                                يمكنك الدخول إلى لوحة حسابك في أي وقت لإدارة أجهزتك ومتابعة سجل الملكية.
                            </p>
                            <p style="margin:0 0 22px;">
                                <a href="{{ route('login') }}" style="display:inline-block;background:#0e7360;color:#ffffff;text-decoration:none;font-size:14px;font-weight:700;padding:11px 20px;border-radius:9px;">
                                    الدخول إلى حسابي
                                </a>
                            </p>
                            <p style="font-size:12px;line-height:1.8;color:#6f7d77;margin:0;">
                                إذا لم تنشئ هذا الحساب، تجاهل هذه الرسالة أو تواصل مع فريق المنصة.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8f6ef;padding:14px 26px;color:#6f7d77;font-size:11px;text-align:center;">
                            موثوق — سجل ملكية الأجهزة ونقلها بين المستخدمين
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
