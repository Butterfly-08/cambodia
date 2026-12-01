<?php

namespace App\Policies;

use App\Enums\TempleStatus;
use App\Models\Temple;
use App\Models\User;

class TemplePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Temple $temple): bool
    {
        if ($temple->status === TempleStatus::Published) {
            return true;
        }

        return $user?->hasPermission('temples.view') ?? false;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('temples.create');
    }

    public function update(User $user, Temple $temple): bool
    {
        return $user->hasPermission('temples.update');
    }

    public function publish(User $user, Temple $temple): bool
    {
        return $user->hasPermission('temples.publish');
    }

    public function verify(User $user, Temple $temple): bool
    {
        return $user->hasPermission('temples.verify');
    }
}

