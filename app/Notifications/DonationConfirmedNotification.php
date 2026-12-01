<?php

namespace App\Notifications;

use App\Models\DonationOrder;
use App\Models\Receipt;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class DonationConfirmedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly DonationOrder $order,
        public readonly Receipt $receipt,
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
        $downloadUrl = URL::temporarySignedRoute(
            'receipts.signed-download',
            now()->addDays(7),
            ['receipt' => $this->receipt->id]
        );

        return (new MailMessage)
            ->subject(__('donations.email_confirmed_subject', ['reference' => $this->order->reference]))
            ->greeting(__('donations.email_greeting', ['name' => $this->order->donor_legal_name]))
            ->line(__('donations.email_confirmed_body', [
                'amount' => $this->order->formattedAmount(),
                'campaign' => $this->order->campaign_title_snapshot,
                'receipt' => $this->receipt->receipt_number,
            ]))
            ->action(__('donations.download_receipt'), $downloadUrl)
            ->line(__('donations.email_support_note', ['email' => config('temple.brand.support_email')]));
    }
}

