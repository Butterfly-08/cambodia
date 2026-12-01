<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentPage extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'title_ta',
        'body',
        'body_ta',
        'meta_description',
        'status',
        'updated_by',
    ];

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function localizedTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->title_ta)) ? $this->title_ta : $this->title;
    }

    public function localizedBody(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->body_ta)) ? $this->body_ta : $this->body;
    }
}

