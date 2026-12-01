<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Enums\ReconciliationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'donation_order_id',
        'provider',
        'provider_order_id',
        'provider_payment_id',
        'settlement_reference',
        'gross_amount_paise',
        'gateway_fee_paise',
        'net_amount_paise',
        'currency',
        'status',
        'reconciliation_status',
        'reconciled_by',
        'reconciled_at',
        'verified_at',
        'failure_code',
        'failure_reason',
        'refunded_amount_paise',
        'refund_reference',
        'refunded_at',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount_paise' => 'integer',
            'gateway_fee_paise' => 'integer',
            'net_amount_paise' => 'integer',
            'refunded_amount_paise' => 'integer',
            'status' => PaymentStatus::class,
            'reconciliation_status' => ReconciliationStatus::class,
            'reconciled_at' => 'datetime',
            'verified_at' => 'datetime',
            'refunded_at' => 'datetime',
        ];
    }

    public function donationOrder(): BelongsTo
    {
        return $this->belongsTo(DonationOrder::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(PaymentEvent::class);
    }

    public function reconciledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }
}

