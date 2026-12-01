<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MassWeddingRegistration extends Model
{
    protected $fillable = [
        'registration_number',
        'mass_wedding_event_id',
        'couple_profile_id',
        'status',
        'admin_notes',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(MassWeddingEvent::class, 'mass_wedding_event_id');
    }

    public function coupleProfile(): BelongsTo
    {
        return $this->belongsTo(CoupleProfile::class, 'couple_profile_id');
    }
}
