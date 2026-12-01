<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WeddingTheme extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'blade_view',
        'thumbnail',
        'color_palette',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'color_palette' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(WeddingInvitation::class);
    }
}
