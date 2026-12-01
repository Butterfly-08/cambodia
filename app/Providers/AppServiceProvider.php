<?php

namespace App\Providers;

use App\Models\Campaign;
use App\Models\DonationOrder;
use App\Models\Receipt;
use App\Models\SupportTicket;
use App\Models\Temple;
use App\Policies\CampaignPolicy;
use App\Policies\DonationOrderPolicy;
use App\Policies\ReceiptPolicy;
use App\Policies\SupportTicketPolicy;
use App\Policies\TemplePolicy;
use App\Services\Payment\PaymentGatewayInterface;
use App\Services\Payment\SandboxRazorpayAdapter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGatewayInterface::class, SandboxRazorpayAdapter::class);
    }

    public function boot(): void
    {
        Gate::policy(Temple::class, TemplePolicy::class);
        Gate::policy(Campaign::class, CampaignPolicy::class);
        Gate::policy(DonationOrder::class, DonationOrderPolicy::class);
        Gate::policy(Receipt::class, ReceiptPolicy::class);
        Gate::policy(SupportTicket::class, SupportTicketPolicy::class);

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(6)->by(strtolower((string) $request->input('email')).'|'.$request->ip());
        });

        RateLimiter::for('checkout', function (Request $request) {
            return Limit::perMinute(10)->by(($request->user()?->id ?? 'guest').'|'.$request->ip());
        });

        RateLimiter::for('support', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
