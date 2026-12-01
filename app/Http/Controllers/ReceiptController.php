<?php

namespace App\Http\Controllers;

use App\Enums\ReceiptStatus;
use App\Models\Receipt;
use App\Services\ReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReceiptController extends Controller
{
    public function __construct(
        private readonly ReceiptService $receiptService,
    ) {}

    public function show(Request $request, Receipt $receipt): View
    {
        Gate::authorize('view', $receipt);
        $receipt->load(['donationOrder.temple', 'donationOrder.campaign', 'payment']);

        return view('receipts.show', compact('receipt'));
    }

    public function download(Request $request, Receipt $receipt): StreamedResponse
    {
        Gate::authorize('download', $receipt);

        return $this->streamPdf($receipt);
    }

    public function signedDownload(Request $request, Receipt $receipt): StreamedResponse
    {
        return $this->streamPdf($receipt);
    }

    private function streamPdf(Receipt $receipt): StreamedResponse
    {
        if ($receipt->status !== ReceiptStatus::Issued || ! $receipt->file_path || ! Storage::disk('local')->exists($receipt->file_path)) {
            $receipt = $this->receiptService->generatePdf($receipt);
        }

        return Storage::disk('local')->download(
            $receipt->file_path,
            $receipt->receipt_number.'.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
}

