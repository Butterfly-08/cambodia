<?php

namespace App\Http\Controllers;

use App\Enums\CampaignStatus;
use App\Enums\SupportTicketStatus;
use App\Enums\TempleStatus;
use App\Models\DonationCategory;
use App\Models\SupportTicket;
use App\Models\Temple;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TempleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) preg_replace('/\s+/', ' ', (string) $request->query('q', '')));
        $state = trim((string) $request->query('state', ''));
        $district = trim((string) $request->query('district', ''));
        $deity = trim((string) $request->query('deity', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $sort = $request->query('sort', 'name');

        $query = Temple::query()
            ->published()
            ->with(['images']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('name_ta', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%")
                    ->orWhere('deity', 'like', "%{$search}%");
            });
        }

        if ($state !== '') {
            $query->where('state', $state);
        }

        if ($district !== '') {
            $query->where('district', $district);
        }

        if ($deity !== '') {
            $query->where('deity', $deity);
        }

        if ($categorySlug !== '') {
            $query->whereHas('campaigns', function ($q) use ($categorySlug) {
                $q->where('status', CampaignStatus::Open->value)
                    ->whereHas('category', fn ($cq) => $cq->where('slug', $categorySlug));
            });
        }

        if ($sort === 'recent') {
            $query->latest();
        } else {
            $query->orderBy('name');
        }

        $temples = $query->paginate(9)->withQueryString();

        $states = Temple::published()->distinct()->orderBy('state')->pluck('state');
        $districts = Temple::published()->distinct()->orderBy('district')->pluck('district');
        $deities = Temple::published()->distinct()->orderBy('deity')->pluck('deity');
        $categories = DonationCategory::active()->get();

        return view('temples.index', compact(
            'temples',
            'states',
            'districts',
            'deities',
            'categories',
            'search',
            'state',
            'district',
            'deity',
            'categorySlug',
            'sort'
        ));
    }

    public function show(Request $request, Temple $temple): View
    {
        if ($temple->status !== TempleStatus::Published && ! ($request->user()?->hasPermission('temples.view'))) {
            abort(404);
        }

        $temple->load(['images', 'campaigns' => function ($q) {
            $q->whereIn('status', [CampaignStatus::Open->value, CampaignStatus::Completed->value])
                ->with('category')
                ->orderByDesc('is_featured');
        }]);

        return view('temples.show', compact('temple'));
    }

    public function reportIssue(Request $request, Temple $temple): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:1500'],
        ]);

        SupportTicket::create([
            'ticket_number' => 'TKT-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
            'user_id' => $request->user()?->id,
            'temple_id' => $temple->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'category' => 'temple_info_report',
            'subject' => 'Temple Info Correction: '.$temple->name,
            'message' => $validated['message'],
            'status' => SupportTicketStatus::Open,
        ]);

        return back()->with('status', __('temples.issue_reported'));
    }
}

