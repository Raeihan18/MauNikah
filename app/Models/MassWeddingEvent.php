<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MassWeddingEvent extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'banner_image',
        'event_date',
        'event_time',
        'location_name',
        'location_address',
        'quota',
        'registration_start',
        'registration_end',
        'description',
        'special_conditions',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'registration_start' => 'date',
            'registration_end' => 'date',
            'quota' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(MassWeddingRegistration::class);
    }

    public function getApprovedCountAttribute(): int
    {
        return $this->registrations()->where('status', 'approved')->count();
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max(0, $this->quota - $this->approved_count);
    }
}
