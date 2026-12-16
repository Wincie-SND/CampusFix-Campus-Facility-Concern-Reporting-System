<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FacultyAccountSetupNotification extends Notification
{
    public function __construct(private readonly string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $broker = (string) config('auth.defaults.passwords');
        $expiresMinutes = (int) config('auth.passwords.'.$broker.'.expire', 60);
        $setupUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->from((string) config('mail.from.address'), (string) config('mail.from.name', 'CampusFix'))
            ->subject('Set up your CampusFix faculty account')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('A CampusFix staff member created a faculty account for you.')
            ->action('Set your password', $setupUrl)
            ->line('This secure link expires in '.$expiresMinutes.' minutes. Setting your password also verifies this email address.');
    }
}
