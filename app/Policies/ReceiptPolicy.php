<?php

namespace App\Policies;

use App\Models\Receipt;
use App\Models\User;

class ReceiptPolicy
{
    public function view(User $user, Receipt $receipt): bool
    {
        $order = $receipt->donationOrder;
        if ($order && $order->user_id !== null && $order->user_id === $user->id) {
            return true;
        }

        return $user->hasPermission('donations.view') || $user->hasPermission('finance.view');
    }

    public function download(User $user, Receipt $receipt): bool
    {
        return $this->view($user, $receipt);
    }

    public function resend(User $user, Receipt $receipt): bool
    {
        return $user->hasPermission('donations.resend_receipt');
    }
}

