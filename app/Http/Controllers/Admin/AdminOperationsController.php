<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ContentPage;
use App\Models\DonationOrder;
use App\Models\PaymentEvent;
use App\Models\Receipt;
use App\Models\SupportTicket;
use App\Models\User;
use App\Notifications\DonationConfirmedNotification;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class AdminOperationsController extends Controller
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function donations(Request $request): View
    {
        $status = $request->query('status', '');
        $query = DonationOrder::query()->with(['temple', 'campaign', 'receipt', 'latestPayment'])->latest();

        if ($status !== '') {
            $query->where('status', $status);
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.donations.index', compact('orders', 'status'));
    }

    public function resendReceipt(Request $request, Receipt $receipt): RedirectResponse
    {
        $order = $receipt->donationOrder;
        Notification::route('mail', $order->donor_email)
            ->notify(new DonationConfirmedNotification($order, $receipt));

        $this->audit->log('receipt.resent', $request->user(), $receipt);

        return back()->with('status', 'Receipt notification queued for '.$order->donor_email);
    }

    public function contentIndex(): View
    {
        $pages = ContentPage::orderBy('slug')->get();

        return view('admin.content.index', compact('pages'));
    }

    public function contentUpdate(Request $request, ContentPage $page): RedirectResponse
    {
        $before = $page->only(['title', 'title_ta', 'body', 'body_ta', 'status']);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'title_ta' => ['nullable', 'string', 'max:180'],
            'body' => ['required', 'string'],
            'body_ta' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $page->update(array_merge($validated, ['updated_by' => $request->user()->id]));
        $this->audit->log('content_page.updated', $request->user(), $page, $before, $page->only(['title', 'status']));

        return back()->with('status', 'Content page updated.');
    }

    public function supportIndex(): View
    {
        $tickets = SupportTicket::query()->with(['donationOrder', 'temple', 'assignee'])->latest()->paginate(20);

        return view('admin.support.index', compact('tickets'));
    }

    public function supportUpdate(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved,closed'],
            'resolution_note' => ['nullable', 'string', 'max:1500'],
        ]);

        $before = $ticket->only(['status', 'resolution_note']);
        $ticket->update([
            'status' => $validated['status'],
            'resolution_note' => $validated['resolution_note'] ?? $ticket->resolution_note,
            'assigned_to' => $request->user()->id,
            'resolved_at' => in_array($validated['status'], ['resolved', 'closed'], true) ? now() : null,
        ]);

        $this->audit->log('support_ticket.updated', $request->user(), $ticket, $before, $ticket->only(['status']));

        return back()->with('status', 'Support ticket updated.');
    }

    public function rolesAndUsers(): View
    {
        $users = User::orderBy('role')->orderBy('name')->paginate(25);
        $roles = UserRole::cases();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function auditLogs(): View
    {
        $logs = AuditLog::with('actor')->latest('created_at')->paginate(30);

        return view('admin.audit.index', compact('logs'));
    }

    public function systemHealth(): View
    {
        $dbOk = true;
        try {
            DB::select('select 1');
        } catch (\Throwable) {
            $dbOk = false;
        }

        $failedJobsCount = DB::table('failed_jobs')->count();
        $pendingJobsCount = DB::table('jobs')->count();
        $failedWebhooksCount = PaymentEvent::where('processing_status', 'failed')->count();

        return view('admin.health', compact('dbOk', 'failedJobsCount', 'pendingJobsCount', 'failedWebhooksCount'));
    }
}

