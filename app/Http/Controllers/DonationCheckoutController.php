<?php

namespace App\Http\Controllers;

use App\Enums\DonationOrderStatus;
use App\Http\Requests\StoreDonationOrderRequest;
use App\Models\Campaign;
use App\Models\DonationOrder;
use App\Services\DonationOrderService;
use App\Services\WebhookProcessorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DonationCheckoutController extends Controller
{
    public function __construct(
        private readonly DonationOrderService $orderService,
        private readonly WebhookProcessorService $webhookProcessor,
    ) {}

    public function show(Request $request, Campaign $campaign): View
    {
        $campaign->load(['temple', 'category']);

        $prefillAmount = $request->query('amount');
        $idempotencyKey = (string) Str::uuid();
        $user = $request->user();
        $profile = $user?->donorProfile;

        return view('donations.checkout', compact('campaign', 'prefillAmount', 'idempotencyKey', 'user', 'profile'));
    }

    public function store(StoreDonationOrderRequest $request, Campaign $campaign): RedirectResponse
    {
        $result = $this->orderService->createOrder($campaign, $request->validated(), $request->user());

        return redirect()->route('donations.gateway', ['order' => $result['order']->reference]);
    }

    public function gateway(DonationOrder $order): View|RedirectResponse
    {
        if ($order->status === DonationOrderStatus::Confirmed) {
            return redirect()->route('donations.result', ['order' => $order->reference]);
        }

        $order->load(['campaign', 'temple', 'latestPayment']);

        return view('donations.gateway', compact('order'));
    }

    /**
     * Sandbox-only payment simulator that dispatches a cryptographically signed webhook
     * payload through the real WebhookProcessorService (never marks paid on client redirect).
     */
    public function simulateSandboxOutcome(Request $request, DonationOrder $order): RedirectResponse
    {
        abort_unless(app()->environment(['local', 'testing']), 403, 'Sandbox simulator is only available in local/testing environments.');

        $outcome = $request->validate([
            'outcome' => ['required', 'in:succeeded,pending,failed,cancelled'],
        ])['outcome'];

        $payment = $order->latestPayment ?? $this->orderService->createGatewayPayment($order);

        $eventMap = [
            'succeeded' => 'payment.succeeded',
            'pending' => 'payment.pending',
            'failed' => 'payment.failed',
            'cancelled' => 'payment.cancelled',
        ];

        $payload = [
            'event_id' => 'evt_sbx_'.strtoupper(Str::random(14)),
            'event_type' => $eventMap[$outcome],
            'provider_order_id' => $payment->provider_order_id,
            'provider_payment_id' => $outcome === 'succeeded' ? 'pay_sbx_'.strtoupper(Str::random(12)) : null,
            'settlement_reference' => $outcome === 'succeeded' ? 'stl_sbx_'.strtoupper(Str::random(10)) : null,
            'amount_paise' => $order->amount_paise,
            'currency' => $order->currency,
            'gateway_fee_paise' => $outcome === 'succeeded' ? (int) round($order->amount_paise * 0.02) : 0,
            'failure_code' => $outcome === 'failed' ? 'BANK_DECLINED' : null,
            'failure_reason' => $outcome === 'failed' ? 'Simulated bank decline in sandbox mode.' : null,
        ];

        $this->webhookProcessor->process($payment->provider, $payload);

        return redirect()->route('donations.result', ['order' => $order->reference]);
    }

    public function result(DonationOrder $order): View
    {
        $order->load(['campaign', 'temple', 'latestPayment', 'receipt']);

        return view('donations.result', compact('order'));
    }

    public function retry(Request $request, DonationOrder $order): RedirectResponse
    {
        if ($order->user_id !== null && $request->user()?->id !== $order->user_id) {
            abort(403);
        }

        if (! $order->status->isRetryable()) {
            return redirect()->route('donations.result', ['order' => $order->reference]);
        }

        $this->orderService->createGatewayPayment($order);

        return redirect()->route('donations.gateway', ['order' => $order->reference]);
    }
}
