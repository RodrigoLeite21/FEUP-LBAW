<?php

namespace App\Notifications;

use App\Models\Notification as DbNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DatabaseNotificationMail extends Notification implements ShouldQueue
{
    use Queueable;

    public DbNotification $notification;

    public function __construct(DbNotification $notification)
    {
        $this->notification = $notification;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New notification in your Fundly account')
            ->greeting('Hello ' . ($notifiable->name ?? ''))
            ->line($this->notification->message)
            ->action('Open Fundly', route('home'))
            ->line('If you were not expecting this notification, you can ignore this email.');
    }
}


