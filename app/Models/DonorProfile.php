<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'legal_name',
        'phone',
        'address_line',
        'city',
        'state',
        'postal_code',
        'pan_number',
        'public_display_name',
        'is_anonymous_by_default',
        'marketing_opt_in',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous_by_default' => 'boolean',
            'marketing_opt_in' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

