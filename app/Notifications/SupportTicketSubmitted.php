<?php

namespace App\Notifications;

use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SupportTicketSubmitted extends Notification
{
    use Queueable;

    public SupportTicket $ticket;

    public function __construct(SupportTicket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function via($notifiable)
    {
        // Only send mail if a default from address is configured. Some local dev
        // environments don't set MAIL_FROM_ADDRESS which causes a LogicException
        // from the Mime component. When not configured, fall back to database
        // notifications only to avoid application errors.
        $via = ['database'];

        try {
            $from = config('mail.from.address');
        } catch (\Throwable $e) {
            $from = null;
        }

        if (!empty($from) && filter_var($from, FILTER_VALIDATE_EMAIL)) {
            $via[] = 'mail';
        }

        return $via;
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Support Request: ' . $this->ticket->subject)
            ->line('A new support request has been submitted.')
            ->line('Subject: ' . $this->ticket->subject)
            ->action('View Request', url(route('admin.supports.show', $this->ticket->id)))
            ->line('Thank you.');
    }

    public function toDatabase($notifiable)
    {
        return new DatabaseMessage([
            'ticket_id' => $this->ticket->id,
            'subject' => $this->ticket->subject,
            'from' => $this->ticket->email ?? $this->ticket->name,
        ]);
    }
}
