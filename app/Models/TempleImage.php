<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TempleImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'temple_id',
        'file_path',
        'alt_text',
        'alt_text_ta',
        'caption',
        'sort_order',
        'is_primary',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function temple(): BelongsTo
    {
        return $this->belongsTo(Temple::class);
    }

    public function localizedAltText(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ta' && filled($this->alt_text_ta)) ? $this->alt_text_ta : $this->alt_text;
    }
}

