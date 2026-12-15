<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Sent once, immediately after a successful registration. The message is also
 * available as plain text for clients that block HTML email.
 */
final class WelcomeMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(public User $user)
    {
    }

    public function build(): self
    {
        return $this
            ->subject('مرحباً بك في موثوق')
            ->view('mail.welcome', ['user' => $this->user])
            ->text('mail.welcome-text', ['user' => $this->user]);
    }
}
