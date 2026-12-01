<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\DonationCategory;
use App\Models\Temple;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminCampaignController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function index(): View
    {
        $campaigns = Campaign::query()
            ->with(['temple', 'category'])
            ->latest()
            ->paginate(15);

        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function create(): View
    {
        return view('admin.campaigns.form', [
            'campaign' => new Campaign,
            'temples' => Temple::orderBy('name')->get(),
            'categories' => DonationCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCampaign($request);
        $data['slug'] = Str::slug($data['title']).'-'.strtolower(Str::random(4));
        $data['created_by'] = $request->user()->id;
        $data['updated_by'] = $request->user()->id;

        $campaign = Campaign::create($data);
        $this->audit->log('campaign.created', $request->user(), $campaign, null, $campaign->toArray());

        return redirect()->route('admin.campaigns.index')->with('status', 'Campaign created successfully.');
    }

    public function edit(Campaign $campaign): View
    {
        return view('admin.campaigns.form', [
            'campaign' => $campaign,
            'temples' => Temple::orderBy('name')->get(),
            'categories' => DonationCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Campaign $campaign): RedirectResponse
    {
        $before = $campaign->toArray();
        $data = $this->validateCampaign($request);
        $data['updated_by'] = $request->user()->id;

        $campaign->update($data);
        $this->audit->log('campaign.updated', $request->user(), $campaign, $before, $campaign->fresh()->toArray());

        return redirect()->route('admin.campaigns.index')->with('status', 'Campaign updated successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCampaign(Request $request): array
    {
        $validated = $request->validate([
            'temple_id' => ['nullable', 'exists:temples,id'],
            'category_id' => ['required', 'exists:donation_categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'title_ta' => ['nullable', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'description_ta' => ['nullable', 'string'],
            'impact_details' => ['nullable', 'string'],
            'goal_amount_inr' => ['required', 'numeric', 'min:0'],
            'min_amount_inr' => ['required', 'numeric', 'min:1'],
            'max_amount_inr' => ['required', 'numeric', 'gte:min_amount_inr'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_featured' => ['nullable', 'boolean'],
            'is_restricted' => ['nullable', 'boolean'],
            'status' => ['required', 'in:open,paused,completed,archived'],
        ]);

        return [
            'temple_id' => $validated['temple_id'] ?? null,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'title_ta' => $validated['title_ta'] ?? null,
            'description' => $validated['description'],
            'description_ta' => $validated['description_ta'] ?? null,
            'impact_details' => $validated['impact_details'] ?? null,
            'goal_amount_paise' => (int) round($validated['goal_amount_inr'] * 100),
            'min_amount_paise' => (int) round($validated['min_amount_inr'] * 100),
            'max_amount_paise' => (int) round($validated['max_amount_inr'] * 100),
            'suggested_amounts' => [251, 501, 1001, 2501, 5001],
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'is_restricted' => (bool) ($validated['is_restricted'] ?? false),
            'status' => $validated['status'],
        ];
    }
}

