<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationPhoto extends Model
{
    protected $fillable = [
        'invitation_album_id',
        'file_path',
        'caption',
        'order_index',
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(InvitationAlbum::class, 'invitation_album_id');
    }

    public function getPhotoUrlAttribute(): string
    {
        if (empty($this->file_path)) {
            return '';
        }
        if (str_starts_with($this->file_path, 'http://') || str_starts_with($this->file_path, 'https://')) {
            return $this->file_path;
        }
        if (str_starts_with($this->file_path, '/')) {
            return asset(ltrim($this->file_path, '/'));
        }
        return asset('storage/' . $this->file_path);
    }
}
