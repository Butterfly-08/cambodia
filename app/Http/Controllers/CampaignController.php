<?php

namespace App\Http\Controllers;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Models\DonationCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = trim((string) $request->query('category', ''));

        $categories = DonationCategory::active()->get();

        $campaignsQuery = Campaign::query()
            ->whereIn('status', [CampaignStatus::Open->value, CampaignStatus::Completed->value])
            ->with(['temple', 'category'])
            ->orderByDesc('is_featured')
            ->latest();

        if ($categorySlug !== '') {
            $campaignsQuery->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $campaigns = $campaignsQuery->paginate(9)->withQueryString();

        return view('campaigns.index', compact('categories', 'campaigns', 'categorySlug'));
    }

    public function show(Request $request, Campaign $campaign): View
    {
        if (
            ! in_array($campaign->status, [CampaignStatus::Open, CampaignStatus::Completed], true)
            && ! ($request->user()?->hasPermission('campaigns.view'))
        ) {
            abort(404);
        }

        $campaign->load(['temple.images', 'category']);

        return view('campaigns.show', compact('campaign'));
    }
}

