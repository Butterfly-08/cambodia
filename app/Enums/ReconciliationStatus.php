<?php

namespace App\Enums;

enum ReconciliationStatus: string
{
    case Unreconciled = 'unreconciled';
    case Matched = 'matched';
    case Mismatch = 'mismatch';
    case Resolved = 'resolved';

    public function label(): string
    {
        return match ($this) {
            self::Unreconciled => 'Unreconciled',
            self::Matched => 'Matched',
            self::Mismatch => 'Mismatch',
            self::Resolved => 'Resolved',
        };
    }
}

