<?php

namespace App\Enums;

enum CampaignStatus: string
{
    case Open = 'open';
    case Paused = 'paused';
    case Completed = 'completed';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::Paused => 'Paused',
            self::Completed => 'Completed',
            self::Archived => 'Archived',
        };
    }

    public function acceptsDonations(): bool
    {
        return $this === self::Open;
    }
}

