<?php

namespace App\Http\Controllers;

use App\Enums\DonationOrderStatus;
use App\Models\ConsentRecord;
use App\Models\DonationOrder;
use App\Models\DonorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DonorDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $orders = DonationOrder::query()
            ->where('user_id', $user->id)
            ->with(['temple', 'campaign', 'receipt', 'latestPayment'])
            ->latest()
            ->paginate(10);

        $lifetimeConfirmedPaise = (int) DonationOrder::query()
            ->where('user_id', $user->id)
            ->where('status', DonationOrderStatus::Confirmed->value)
            ->sum('amount_paise');

        $confirmedCount = DonationOrder::query()
            ->where('user_id', $user->id)
            ->where('status', DonationOrderStatus::Confirmed->value)
            ->count();

        $profile = $user->donorProfile ?? DonorProfile::firstOrCreate(
            ['user_id' => $user->id],
            ['legal_name' => $user->name, 'is_anonymous_by_default' => true, 'marketing_opt_in' => false]
        );

        return view('donor.dashboard', compact('user', 'orders', 'lifetimeConfirmedPaise', 'confirmedCount', 'profile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'legal_name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address_line' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'public_display_name' => ['nullable', 'string', 'max:120'],
            'is_anonymous_by_default' => ['nullable', 'boolean'],
            'marketing_opt_in' => ['nullable', 'boolean'],
            'preferred_locale' => ['required', 'in:en,ta,km'],
            'reduced_motion_preference' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'name' => $validated['legal_name'],
            'phone' => $validated['phone'] ?? null,
            'preferred_locale' => $validated['preferred_locale'],
            'reduced_motion_preference' => (bool) ($validated['reduced_motion_preference'] ?? false),
        ]);
        $request->session()->put('locale', $validated['preferred_locale']);

        DonorProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'legal_name' => $validated['legal_name'],
                'phone' => $validated['phone'] ?? null,
                'address_line' => $validated['address_line'] ?? null,
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'public_display_name' => $validated['public_display_name'] ?? null,
                'is_anonymous_by_default' => (bool) ($validated['is_anonymous_by_default'] ?? true),
                'marketing_opt_in' => (bool) ($validated['marketing_opt_in'] ?? false),
            ]
        );

        ConsentRecord::create([
            'user_id' => $user->id,
            'consent_type' => 'marketing_updates',
            'granted' => (bool) ($validated['marketing_opt_in'] ?? false),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 490),
            'recorded_at' => now(),
        ]);

        return back()->with('status', __('donor.profile_updated'));
    }

    public function deactivate(Request $request): RedirectResponse
    {
        $user = $request->user();

        $user->forceFill([
            'is_active' => false,
            'deactivated_at' => now(),
        ])->save();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', __('donor.account_deactivated'));
    }
}

