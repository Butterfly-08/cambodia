<?php

namespace App\Policies;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Models\User;

class CampaignPolicy
{
    public function view(?User $user, Campaign $campaign): bool
    {
        if (in_array($campaign->status, [CampaignStatus::Open, CampaignStatus::Completed], true)) {
            return true;
        }

        return $user?->hasPermission('campaigns.view') ?? false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('campaigns.create');
    }

    public function update(User $user, Campaign $campaign): bool
    {
        return $user->hasPermission('campaigns.update');
    }
}

