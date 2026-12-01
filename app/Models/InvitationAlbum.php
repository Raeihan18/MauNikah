<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvitationAlbum extends Model
{
    protected $fillable = [
        'wedding_invitation_id',
        'category',
        'title',
        'description',
        'cover_photo_id',
        'order_index',
    ];

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(WeddingInvitation::class, 'wedding_invitation_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(InvitationPhoto::class, 'invitation_album_id')->orderBy('order_index');
    }

    public function coverPhoto(): BelongsTo
    {
        return $this->belongsTo(InvitationPhoto::class, 'cover_photo_id');
    }

    public function getCoverUrlAttribute(): ?string
    {
        if ($this->coverPhoto) {
            return $this->coverPhoto->file_path;
        }

        $first = $this->photos()->first();
        return $first ? $first->file_path : null;
    }

    public static function categories(): array
    {
        return [
            'prewedding' => 'Prewedding / Sesi Foto Utama',
            'groom' => 'Mempelai Pria',
            'bride' => 'Mempelai Wanita',
            'lamaran' => 'Prosesi Lamaran & Tunangan',
            'together' => 'Foto Bersama Keluarga',
            'memories' => 'Kenangan & Momen Indah',
        ];
    }
}
