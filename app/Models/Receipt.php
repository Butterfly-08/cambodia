<?php

namespace App\Models;

use App\Enums\ReceiptStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Receipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'donation_order_id',
        'payment_id',
        'file_path',
        'status',
        'is_tax_exempt',
        'tax_disclaimer',
        'locale',
        'issued_at',
        'generated_at',
        'failure_reason',
        'cancelled_at',
        'cancellation_reason',
        'cancelled_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => ReceiptStatus::class,
            'is_tax_exempt' => 'boolean',
            'issued_at' => 'datetime',
            'generated_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function donationOrder(): BelongsTo
    {
        return $this->belongsTo(DonationOrder::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}

