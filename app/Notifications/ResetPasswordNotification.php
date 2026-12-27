<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    public $token;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', ['token' => $this->token]).'?email='.urlencode($notifiable->getEmailForPasswordReset());

        $expireMinutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

        return (new MailMessage)
            ->subject(__('notifications.reset_password.subject'))
            ->greeting(__('notifications.reset_password.greeting').' '.$notifiable->name.'!')
            ->line(__('notifications.reset_password.line_1'))
            ->action(__('notifications.reset_password.action'), $url)
            ->line(__('notifications.reset_password.line_2', ['count' => $expireMinutes]))
            ->line(__('notifications.reset_password.line_3'))
            ->salutation(__('notifications.reset_password.salutation').',<br>'.config('app.name'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}
