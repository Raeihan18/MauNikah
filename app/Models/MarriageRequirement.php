<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarriageRequirement extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'target_party',
        'condition_key',
        'is_mandatory',
        'allowed_formats',
        'max_size_kb',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_mandatory' => 'boolean',
            'max_size_kb' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class, 'requirement_id');
    }
}
