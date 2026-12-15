<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\VerificationCode;
use App\Services\VerificationCodeService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

final class VerificationCodeMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $code,
        public string $purpose,
        public string $name,
    ) {
    }

    public function build(): self
    {
        $heading = match ($this->purpose) {
            VerificationCode::PURPOSE_REGISTRATION => 'رمز تفعيل حسابك',
            VerificationCode::PURPOSE_LOGIN => 'رمز تسجيل الدخول',
            default => 'رمز استعادة كلمة المرور',
        };

        $intro = match ($this->purpose) {
            VerificationCode::PURPOSE_REGISTRATION => 'استخدم الرمز التالي لتفعيل حسابك الجديد في موثوق وإكمال الدخول.',
            VerificationCode::PURPOSE_LOGIN => 'استخدم الرمز التالي لإتمام تسجيل الدخول إلى حسابك.',
            default => 'استخدم الرمز التالي لإعادة تعيين كلمة المرور.',
        };

        return $this
            ->subject($heading.' — موثوق')
            ->view('mail.verification-code', [
                'code' => $this->code,
                'heading' => $heading,
                'intro' => $intro,
                'name' => $this->name,
                'minutes' => VerificationCodeService::CODE_TTL_MINUTES,
            ])
            ->text('mail.verification-code-text', [
                'code' => $this->code,
                'heading' => $heading,
                'intro' => $intro,
                'name' => $this->name,
                'minutes' => VerificationCodeService::CODE_TTL_MINUTES,
            ]);
    }
}
