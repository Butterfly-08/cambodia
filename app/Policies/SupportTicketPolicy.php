<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    public function view(User $user, SupportTicket $ticket): bool
    {
        if ($ticket->user_id !== null && $ticket->user_id === $user->id) {
            return true;
        }

        return $user->hasPermission('support.view');
    }

    public function update(User $user, SupportTicket $ticket): bool
    {
        return $user->hasPermission('support.manage');
    }
}

