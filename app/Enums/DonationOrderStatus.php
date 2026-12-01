<?php

namespace App\Enums;

enum DonationOrderStatus: string
{
    case Created = 'created';
    case PendingPayment = 'pending_payment';
    case Confirmed = 'confirmed';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Expired = 'expired';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Created => 'Order Created',
            self::PendingPayment => 'Payment Pending',
            self::Confirmed => 'Payment Confirmed',
            self::Failed => 'Payment Failed',
            self::Cancelled => 'Cancelled',
            self::Expired => 'Expired',
            self::Refunded => 'Refunded',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Confirmed, self::Refunded], true);
    }

    public function isRetryable(): bool
    {
        return in_array($this, [self::Created, self::PendingPayment, self::Failed, self::Cancelled], true);
    }
}

