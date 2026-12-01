<?php

namespace App\Services;

use App\Enums\DonationOrderStatus;
use App\Enums\ReceiptStatus;
use App\Models\DonationOrder;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReceiptService
{
    public function issueForOrder(DonationOrder $order, Payment $payment): Receipt
    {
        if ($order->status !== DonationOrderStatus::Confirmed) {
            throw new \LogicException('Cannot issue receipt for an unconfirmed donation order.');
        }

        $existing = Receipt::where('donation_order_id', $order->id)->first();
        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($order, $payment) {
            $year = now()->format('Y');
            $nextSeq = (Receipt::whereYear('created_at', $year)->count()) + 1;
            $receiptNumber = sprintf('TD-%s-%06d', $year, $nextSeq);

            while (Receipt::where('receipt_number', $receiptNumber)->exists()) {
                $nextSeq++;
                $receiptNumber = sprintf('TD-%s-%06d', $year, $nextSeq);
            }

            return Receipt::create([
                'receipt_number' => $receiptNumber,
                'donation_order_id' => $order->id,
                'payment_id' => $payment->id,
                'status' => ReceiptStatus::Pending,
                'is_tax_exempt' => (bool) config('temple.brand.tax_exempt_eligible', false),
                'tax_disclaimer' => (string) config('temple.brand.tax_disclaimer'),
                'locale' => $order->user?->preferred_locale ?? app()->getLocale(),
                'issued_at' => now(),
            ]);
        });
    }

    public function generatePdf(Receipt $receipt): Receipt
    {
        $receipt->loadMissing(['donationOrder.temple', 'donationOrder.campaign', 'payment']);

        try {
            $pdf = Pdf::loadView('receipts.pdf', [
                'receipt' => $receipt,
                'order' => $receipt->donationOrder,
                'payment' => $receipt->payment,
                'brand' => config('temple.brand'),
            ])->setPaper('a4');

            $path = 'receipts/'.now()->format('Y/m').'/'.$receipt->receipt_number.'.pdf';
            Storage::disk('local')->put($path, $pdf->output());

            $receipt->update([
                'file_path' => $path,
                'status' => ReceiptStatus::Issued,
                'generated_at' => now(),
                'failure_reason' => null,
            ]);
        } catch (\Throwable $e) {
            $receipt->update([
                'status' => ReceiptStatus::Failed,
                'failure_reason' => $e->getMessage(),
            ]);

            throw $e;
        }

        return $receipt->fresh();
    }

    public function cancelReceipt(Receipt $receipt, User $actor, string $reason): Receipt
    {
        $receipt->update([
            'status' => ReceiptStatus::Cancelled,
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
            'cancelled_by' => $actor->id,
        ]);

        return $receipt->fresh();
    }
}

