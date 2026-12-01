<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonationCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ta',
        'slug',
        'description',
        'description_ta',
        'icon',
        'is_restricted',
        'sort_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_restricted' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'category_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active')->orderBy('sort_order');
    }

    public function localizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->name_ta)) ? $this->name_ta : $this->name;
    }

    public function localizedDescription(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->description_ta)) ? $this->description_ta : $this->description;
    }
}

