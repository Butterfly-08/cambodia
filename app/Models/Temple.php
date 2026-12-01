<?php

namespace App\Models;

use App\Enums\TempleStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Temple extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'name_ta',
        'slug',
        'deity',
        'deity_ta',
        'state',
        'district',
        'address',
        'timings',
        'ritual_schedule',
        'short_description',
        'short_description_ta',
        'history',
        'history_ta',
        'contact_email',
        'contact_phone',
        'map_url',
        'is_verified',
        'is_featured',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'ritual_schedule' => 'array',
            'is_verified' => 'boolean',
            'is_featured' => 'boolean',
            'status' => TempleStatus::class,
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(TempleImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): ?TempleImage
    {
        return $this->images->firstWhere('is_primary', true) ?? $this->images->first();
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', TempleStatus::Published->value);
    }

    public function localizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->name_ta)) ? $this->name_ta : $this->name;
    }

    public function localizedDeity(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->deity_ta)) ? $this->deity_ta : $this->deity;
    }

    public function localizedShortDescription(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->short_description_ta))
            ? $this->short_description_ta
            : $this->short_description;
    }

    public function localizedHistory(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->history_ta)) ? $this->history_ta : $this->history;
    }
}

