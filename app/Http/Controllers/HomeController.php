<?php

namespace App\Http\Controllers;

use App\Enums\CampaignStatus;
use App\Enums\TempleStatus;
use App\Models\Campaign;
use App\Models\DonationCategory;
use App\Models\Setting;
use App\Models\Temple;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredTemples = Temple::query()
            ->published()
            ->with('images')
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->take(3)
            ->get();

        $categories = DonationCategory::query()
            ->active()
            ->take(5)
            ->get();

        $featuredCampaigns = Campaign::query()
            ->where('status', CampaignStatus::Open->value)
            ->with(['temple', 'category'])
            ->orderByDesc('is_featured')
            ->latest()
            ->take(3)
            ->get();

        $heroNotice = Setting::where('key', 'homepage_hero_notice')->value('value');

        return view('home', compact('featuredTemples', 'categories', 'featuredCampaigns', 'heroNotice'));
    }

    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        $supported = config('temple.locales', ['en', 'ta', 'km']);
        if (in_array($locale, $supported, true)) {
            $request->session()->put('locale', $locale);
            if ($request->user()) {
                $request->user()->forceFill(['preferred_locale' => $locale])->save();
            }
        }

        return back();
    }

    public function sitemap(): Response
    {
        $temples = Temple::published()->select(['slug', 'updated_at'])->get();
        $campaigns = Campaign::whereIn('status', [CampaignStatus::Open->value, CampaignStatus::Completed->value])
            ->select(['slug', 'updated_at'])
            ->get();

        return response()
            ->view('seo.sitemap', compact('temples', 'campaigns'))
            ->header('Content-Type', 'application/xml');
    }
}

