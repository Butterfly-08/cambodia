<?php

namespace App\Models;

use App\Enums\CampaignStatus;
use App\Enums\DonationOrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'temple_id',
        'category_id',
        'title',
        'title_ta',
        'slug',
        'description',
        'description_ta',
        'impact_details',
        'impact_details_ta',
        'image_path',
        'image_alt',
        'goal_amount_paise',
        'min_amount_paise',
        'max_amount_paise',
        'suggested_amounts',
        'starts_at',
        'ends_at',
        'is_featured',
        'is_restricted',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'suggested_amounts' => 'array',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_restricted' => 'boolean',
            'goal_amount_paise' => 'integer',
            'min_amount_paise' => 'integer',
            'max_amount_paise' => 'integer',
            'status' => CampaignStatus::class,
        ];
    }

    public function temple(): BelongsTo
    {
        return $this->belongsTo(Temple::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DonationCategory::class, 'category_id');
    }

    public function donationOrders(): HasMany
    {
        return $this->hasMany(DonationOrder::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', CampaignStatus::Open->value);
    }

    public function isAcceptingDonations(): bool
    {
        if (! $this->status?->acceptsDonations()) {
            return false;
        }

        $now = now();
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }

        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }

        return true;
    }

    public function confirmedRaisedPaise(): int
    {
        return (int) $this->donationOrders()
            ->where('status', DonationOrderStatus::Confirmed->value)
            ->sum('amount_paise');
    }

    public function progressPercentage(): int
    {
        if ($this->goal_amount_paise <= 0) {
            return 0;
        }

        return (int) min(100, round(($this->confirmedRaisedPaise() / $this->goal_amount_paise) * 100));
    }

    public function localizedTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->title_ta)) ? $this->title_ta : $this->title;
    }

    public function localizedDescription(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->description_ta)) ? $this->description_ta : $this->description;
    }

    public function localizedImpactDetails(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->impact_details_ta)) ? $this->impact_details_ta : $this->impact_details;
    }
}

