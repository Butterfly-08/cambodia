<?php

namespace App\Notifications;

use App\Models\DonationOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PendingPaymentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly DonationOrder $order,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('donations.email_pending_subject', ['reference' => $this->order->reference]))
            ->greeting(__('donations.email_greeting', ['name' => $this->order->donor_legal_name]))
            ->line(__('donations.email_pending_body', [
                'amount' => $this->order->formattedAmount(),
                'reference' => $this->order->reference,
            ]))
            ->action(__('donations.check_order_status'), route('donations.result', ['order' => $this->order->reference]))
            ->line(__('donations.email_support_note', ['email' => config('temple.brand.support_email')]));
    }
}

