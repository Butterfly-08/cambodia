<?php

namespace App\Jobs;

use App\Services\WebhookProcessorService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessPaymentWebhookJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        public readonly string $provider,
        public readonly array $payload,
    ) {}

    public function handle(WebhookProcessorService $processor): void
    {
        $processor->process($this->provider, $this->payload);
    }
}

