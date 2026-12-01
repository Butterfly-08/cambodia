<?php

namespace App\Jobs;

use App\Models\Receipt;
use App\Services\ReceiptService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateReceiptPdfJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $receiptId,
    ) {}

    public function handle(ReceiptService $receiptService): void
    {
        $receipt = Receipt::find($this->receiptId);
        if (! $receipt) {
            return;
        }

        $receiptService->generatePdf($receipt);
    }
}

