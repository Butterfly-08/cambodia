<?php

namespace App\Models;

use App\Enums\DonationOrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DonationOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'idempotency_key',
        'user_id',
        'temple_id',
        'campaign_id',
        'category_id',
        'temple_name_snapshot',
        'campaign_title_snapshot',
        'purpose_snapshot',
        'amount_paise',
        'currency',
        'donor_legal_name',
        'donor_email',
        'donor_phone',
        'donor_address',
        'donor_pan',
        'public_display_name',
        'is_anonymous',
        'sankalpa_name',
        'sankalpa_gotra',
        'status',
        'internal_notes',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_paise' => 'integer',
            'is_anonymous' => 'boolean',
            'status' => DonationOrderStatus::class,
            'confirmed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function temple(): BelongsTo
    {
        return $this->belongsTo(Temple::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DonationCategory::class, 'category_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(Receipt::class);
    }

    public function consentRecords(): HasMany
    {
        return $this->hasMany(ConsentRecord::class);
    }

    public function amountInRupees(): float
    {
        return $this->amount_paise / 100;
    }

    public function formattedAmount(): string
    {
        return '₹'.number_format($this->amount_paise / 100, 2);
    }

    public function publicDonorLabel(): string
    {
        if ($this->is_anonymous) {
            return __('donations.anonymous_devotee');
        }

        return filled($this->public_display_name)
            ? $this->public_display_name
            : $this->donor_legal_name;
    }
}

