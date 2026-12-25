<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly ContactMessage $contactMessage) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->contactMessage->subject
            ? "New inquiry: {$this->contactMessage->subject}"
            : "New contact message from {$this->contactMessage->name}";

        return (new MailMessage)
            ->subject($subject)
            ->greeting('New message from your website')
            ->line("From: {$this->contactMessage->name} ({$this->contactMessage->email})")
            ->when($this->contactMessage->company, fn (MailMessage $mail) => $mail->line("Company: {$this->contactMessage->company}"))
            ->line($this->contactMessage->message)
            ->action('Open Inbox', url('/control/site/inbox'));
    }
}
