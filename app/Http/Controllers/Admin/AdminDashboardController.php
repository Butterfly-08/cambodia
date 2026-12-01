<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CampaignStatus;
use App\Enums\DonationOrderStatus;
use App\Enums\ReceiptStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\DonationOrder;
use App\Models\PaymentEvent;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = isset($validated['from']) ? Carbon::parse($validated['from'])->startOfDay() : now()->subDays(30)->startOfDay();
        $to = isset($validated['to']) ? Carbon::parse($validated['to'])->endOfDay() : now()->endOfDay();

        $confirmedQuery = DonationOrder::query()
            ->where('status', DonationOrderStatus::Confirmed->value)
            ->whereBetween('confirmed_at', [$from, $to]);

        $confirmedTotalPaise = (int) (clone $confirmedQuery)->sum('amount_paise');
        $confirmedCount = (clone $confirmedQuery)->count();
        $averageDonationPaise = $confirmedCount > 0 ? (int) round($confirmedTotalPaise / $confirmedCount) : 0;

        $pendingCount = DonationOrder::query()
            ->where('status', DonationOrderStatus::PendingPayment->value)
            ->count();

        $failedWebhookCount = PaymentEvent::query()
            ->where('processing_status', 'failed')
            ->count();

        $failedReceiptCount = Receipt::query()
            ->where('status', ReceiptStatus::Failed->value)
            ->count();

        $recentDonations = DonationOrder::query()
            ->with(['campaign', 'receipt'])
            ->latest()
            ->take(10)
            ->get();

        $activeCampaigns = Campaign::query()
            ->where('status', CampaignStatus::Open->value)
            ->with('temple')
            ->orderBy('ends_at')
            ->take(6)
            ->get();

        $recentActivity = AuditLog::query()
            ->with('actor')
            ->latest('created_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'from',
            'to',
            'confirmedTotalPaise',
            'confirmedCount',
            'averageDonationPaise',
            'pendingCount',
            'failedWebhookCount',
            'failedReceiptCount',
            'recentDonations',
            'activeCampaigns',
            'recentActivity'
        ));
    }
}

