<?php

namespace App\Services;

use App\Enums\DonationOrderStatus;
use App\Enums\PaymentStatus;
use App\Jobs\GenerateReceiptPdfJob;
use App\Models\Payment;
use App\Models\PaymentEvent;
use App\Notifications\DonationConfirmedNotification;
use App\Notifications\PendingPaymentNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class WebhookProcessorService
{
    public function __construct(
        private readonly ReceiptService $receiptService,
    ) {}

    /**
     * Process a verified payment webhook idempotently.
     *
     * @param  array<string, mixed>  $payload
     */
    public function process(string $provider, array $payload): PaymentEvent
    {
        $eventId = (string) ($payload['event_id'] ?? '');
        $eventType = (string) ($payload['event_type'] ?? 'unknown');
        $providerOrderId = (string) ($payload['provider_order_id'] ?? '');

        $existingEvent = PaymentEvent::where('provider_event_id', $eventId)->first();
        if ($existingEvent && $existingEvent->processing_status === 'processed') {
            return $existingEvent;
        }

        $event = $existingEvent ?? PaymentEvent::create([
            'provider' => $provider,
            'provider_event_id' => $eventId,
            'event_type' => $eventType,
            'payload_summary' => $this->sanitizePayload($payload),
            'processing_status' => 'received',
        ]);

        try {
            DB::transaction(function () use ($provider, $payload, $event, $eventType, $providerOrderId) {
                $payment = Payment::where('provider', $provider)
                    ->where('provider_order_id', $providerOrderId)
                    ->lockForUpdate()
                    ->first();

                if (! $payment) {
                    $event->update([
                        'processing_status' => 'ignored_unknown_order',
                        'error_message' => 'No matching payment order found.',
                        'processed_at' => now(),
                    ]);

                    return;
                }

                $event->payment_id = $payment->id;
                $order = $payment->donationOrder()->lockForUpdate()->first();

                $payloadAmount = (int) ($payload['amount_paise'] ?? 0);
                $payloadCurrency = strtoupper((string) ($payload['currency'] ?? ''));

                if ($eventType === 'payment.succeeded') {
                    if ($payloadAmount !== $order->amount_paise || $payloadCurrency !== $order->currency) {
                        $event->update([
                            'payment_id' => $payment->id,
                            'processing_status' => 'amount_or_currency_mismatch',
                            'error_message' => 'Server-side order amount or currency mismatch.',
                            'processed_at' => now(),
                        ]);

                        return;
                    }

                    $fee = max(0, (int) ($payload['gateway_fee_paise'] ?? 0));
                    $payment->update([
                        'provider_payment_id' => (string) ($payload['provider_payment_id'] ?? $payment->provider_payment_id),
                        'settlement_reference' => $payload['settlement_reference'] ?? $payment->settlement_reference,
                        'gateway_fee_paise' => $fee,
                        'net_amount_paise' => max(0, $payment->gross_amount_paise - $fee),
                        'status' => PaymentStatus::Succeeded,
                        'verified_at' => now(),
                    ]);

                    if ($order->status !== DonationOrderStatus::Confirmed) {
                        $order->update([
                            'status' => DonationOrderStatus::Confirmed,
                            'confirmed_at' => now(),
                        ]);
                    }

                    $receipt = $this->receiptService->issueForOrder($order, $payment);
                    GenerateReceiptPdfJob::dispatch($receipt->id);

                    Notification::route('mail', $order->donor_email)
                        ->notify(new DonationConfirmedNotification($order, $receipt));
                } elseif ($eventType === 'payment.pending') {
                    if ($payment->status !== PaymentStatus::Succeeded) {
                        $payment->update(['status' => PaymentStatus::Pending]);
                        $order->update(['status' => DonationOrderStatus::PendingPayment]);
                        Notification::route('mail', $order->donor_email)
                            ->notify(new PendingPaymentNotification($order));
                    }
                } elseif (in_array($eventType, ['payment.failed', 'payment.cancelled', 'payment.expired'], true)) {
                    if ($payment->status !== PaymentStatus::Succeeded) {
                        $map = [
                            'payment.failed' => [PaymentStatus::Failed, DonationOrderStatus::Failed],
                            'payment.cancelled' => [PaymentStatus::Cancelled, DonationOrderStatus::Cancelled],
                            'payment.expired' => [PaymentStatus::Expired, DonationOrderStatus::Expired],
                        ];
                        [$pStatus, $oStatus] = $map[$eventType];
                        $payment->update([
                            'status' => $pStatus,
                            'failure_code' => $payload['failure_code'] ?? null,
                            'failure_reason' => $payload['failure_reason'] ?? null,
                        ]);
                        $order->update(['status' => $oStatus]);
                    }
                }

                $event->update([
                    'payment_id' => $payment->id,
                    'processing_status' => 'processed',
                    'processed_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            $event->update([
                'processing_status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            throw $e;
        }

        return $event->fresh();
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function sanitizePayload(array $payload): array
    {
        return collect($payload)
            ->only(['event_id', 'event_type', 'provider_order_id', 'provider_payment_id', 'amount_paise', 'currency', 'failure_code'])
            ->all();
    }
}

