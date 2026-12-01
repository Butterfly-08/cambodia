<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessPaymentWebhookJob;
use App\Services\Payment\PaymentGatewayInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
    ) {}

    public function handle(Request $request, string $provider): JsonResponse
    {
        if ($provider !== $this->gateway->providerName()) {
            return response()->json(['error' => 'Unsupported provider.'], 404);
        }

        $rawPayload = $request->getContent();
        $signature = (string) $request->header('X-Webhook-Signature', '');

        if (! $this->gateway->verifyWebhookSignature($rawPayload, $signature)) {
            return response()->json(['error' => 'Invalid webhook signature.'], 401);
        }

        $payload = json_decode($rawPayload, true);
        if (! is_array($payload) || empty($payload['event_id'])) {
            return response()->json(['error' => 'Malformed webhook payload.'], 422);
        }

        ProcessPaymentWebhookJob::dispatch($provider, $payload);

        return response()->json(['status' => 'accepted'], 202);
    }
}
