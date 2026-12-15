<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class ResetPasswordNotification extends Notification
{
    public function __construct(public string $token)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $minutes = (int) config(
            'auth.passwords.'.config('auth.defaults.passwords').'.expire',
            60
        );

        return (new MailMessage)
            ->subject('استعادة كلمة المرور — موثوق')
            ->greeting('مرحباً '.(string) $notifiable->full_name)
            ->line('وصلنا طلب لإعادة تعيين كلمة المرور لحسابك في موثوق.')
            ->action('تعيين كلمة مرور جديدة', $url)
            ->line('الرابط صالح لمدة '.$minutes.' دقيقة، ويُستخدم مرة واحدة فقط.')
            ->line('إذا لم تطلب إعادة التعيين، تجاهل هذه الرسالة؛ لن تتغير كلمة المرور.')
            ->salutation('فريق موثوق');
    }
}
