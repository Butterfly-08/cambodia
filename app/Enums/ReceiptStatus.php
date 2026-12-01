<?php

namespace App\Enums;

enum ReceiptStatus: string
{
    case Pending = 'pending';
    case Issued = 'issued';
    case Failed = 'failed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Issued => 'Issued',
            self::Failed => 'Failed',
            self::Cancelled => 'Cancelled',
        };
    }
}

