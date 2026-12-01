<?php

namespace App\Http\Controllers;

use App\Enums\SupportTicketStatus;
use App\Http\Requests\StoreSupportTicketRequest;
use App\Models\ContentPage;
use App\Models\DonationOrder;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContentPageController extends Controller
{
    public function show(string $slug): View
    {
        $page = ContentPage::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('pages.show', compact('page'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function submitContact(StoreSupportTicketRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $orderId = null;

        if (! empty($data['donation_reference'])) {
            $orderId = DonationOrder::where('reference', $data['donation_reference'])->value('id');
        }

        $ticket = SupportTicket::create([
            'ticket_number' => 'TKT-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
            'user_id' => $request->user()?->id,
            'donation_order_id' => $orderId,
            'temple_id' => $data['temple_id'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
            'category' => $data['category'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => SupportTicketStatus::Open,
        ]);

        return back()->with('status', __('pages.support_submitted', ['ticket' => $ticket->ticket_number]));
    }
}

