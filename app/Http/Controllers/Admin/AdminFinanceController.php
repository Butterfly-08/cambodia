<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DonationOrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\AuditLogger;
use App\Services\Payment\PaymentGatewayInterface;
use App\Services\ReceiptService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminFinanceController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly PaymentGatewayInterface $gateway,
        private readonly ReceiptService $receiptService,
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('reconciliation_status', '');

        $query = Payment::query()
            ->with(['donationOrder.campaign', 'donationOrder.receipt', 'reconciledBy'])
            ->latest();

        if ($status !== '') {
            $query->where('reconciliation_status', $status);
        }

        $payments = $query->paginate(20)->withQueryString();

        return view('admin.finance.index', compact('payments', 'status'));
    }

    public function reconcile(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'reconciliation_status' => ['required', 'in:matched,mismatch,resolved'],
            'settlement_reference' => ['nullable', 'string', 'max:120'],
        ]);

        $before = $payment->only(['reconciliation_status', 'settlement_reference']);

        $payment->update([
            'reconciliation_status' => $validated['reconciliation_status'],
            'settlement_reference' => $validated['settlement_reference'] ?? $payment->settlement_reference,
            'reconciled_by' => $request->user()->id,
            'reconciled_at' => now(),
        ]);

        $this->audit->log(
            'payment.reconciled',
            $request->user(),
            $payment,
            $before,
            $payment->only(['reconciliation_status', 'settlement_reference'])
        );

        return back()->with('status', 'Payment reconciliation status updated.');
    }

    public function refund(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->status !== PaymentStatus::Succeeded) {
            return back()->withErrors(['refund' => 'Only succeeded payments can be refunded.']);
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        $refundResult = $this->gateway->refund($payment, $payment->gross_amount_paise, $validated['reason']);
        $before = $payment->only(['status', 'refunded_amount_paise', 'refund_reference']);

        $payment->update([
            'status' => PaymentStatus::Refunded,
            'refunded_amount_paise' => $payment->gross_amount_paise,
            'refund_reference' => $refundResult['refund_reference'],
            'refunded_at' => now(),
        ]);

        $payment->donationOrder->update([
            'status' => DonationOrderStatus::Refunded,
        ]);

        if ($payment->donationOrder->receipt) {
            $this->receiptService->cancelReceipt($payment->donationOrder->receipt, $request->user(), $validated['reason']);
        }

        $this->audit->log(
            'payment.refunded',
            $request->user(),
            $payment,
            $before,
            $payment->only(['status', 'refunded_amount_paise', 'refund_reference'])
        );

        return back()->with('status', 'Refund processed and receipt cancelled with audit record.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = isset($validated['from']) ? Carbon::parse($validated['from'])->startOfDay() : now()->subDays(30)->startOfDay();
        $to = isset($validated['to']) ? Carbon::parse($validated['to'])->endOfDay() : now()->endOfDay();

        $this->audit->log('finance.report_exported', $request->user(), null, null, [
            'from' => $from->toIso8601String(),
            'to' => $to->toIso8601String(),
            'timezone' => config('temple.timezone', 'Asia/Kolkata'),
        ]);

        $payments = Payment::query()
            ->with(['donationOrder.receipt'])
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('id')
            ->get();

        return response()->streamDownload(function () use ($payments) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Order Reference',
                'Receipt Number',
                'Provider',
                'Provider Payment ID',
                'Currency',
                'Gross (INR)',
                'Fee (INR)',
                'Net (INR)',
                'Refunded (INR)',
                'Payment Status',
                'Reconciliation Status',
                'Settlement Ref',
                'Created At (IST)',
            ]);

            foreach ($payments as $p) {
                fputcsv($handle, [
                    $p->donationOrder?->reference,
                    $p->donationOrder?->receipt?->receipt_number,
                    $p->provider,
                    $p->provider_payment_id,
                    $p->currency,
                    number_format($p->gross_amount_paise / 100, 2, '.', ''),
                    number_format($p->gateway_fee_paise / 100, 2, '.', ''),
                    number_format($p->net_amount_paise / 100, 2, '.', ''),
                    number_format($p->refunded_amount_paise / 100, 2, '.', ''),
                    $p->status->value,
                    $p->reconciliation_status->value,
                    $p->settlement_reference,
                    $p->created_at?->timezone('Asia/Kolkata')->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, 'temple-donations-reconciliation-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
