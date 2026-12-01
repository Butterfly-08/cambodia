<?php

namespace App\Policies;

use App\Models\DonationOrder;
use App\Models\User;

class DonationOrderPolicy
{
    public function view(User $user, DonationOrder $order): bool
    {
        if ($order->user_id !== null && $order->user_id === $user->id) {
            return true;
        }

        return $user->hasPermission('donations.view') || $user->hasPermission('donations.view_limited');
    }

    public function retryPayment(User $user, DonationOrder $order): bool
    {
        return $order->user_id === $user->id && $order->status->isRetryable();
    }
}

