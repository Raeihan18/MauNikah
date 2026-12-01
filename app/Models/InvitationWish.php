<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationWish extends Model
{
    protected $fillable = [
        'wedding_invitation_id',
        'guest_name',
        'attendance_status',
        'pax',
        'message',
        'ip_address',
    ];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(WeddingInvitation::class, 'wedding_invitation_id');
    }
}
