<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ApplicationDocument extends Model
{
    protected $fillable = [
        'marriage_application_id',
        'requirement_id',
        'file_path',
        'original_name',
        'file_size',
        'mime_type',
        'status',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(MarriageApplication::class, 'marriage_application_id');
    }

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(MarriageRequirement::class, 'requirement_id');
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(DocumentVerification::class);
    }

    public function latestVerification(): HasOne
    {
        return $this->hasOne(DocumentVerification::class)->latestOfMany();
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Menunggu Pemeriksaan</span>',
            'approved' => '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Disetujui</span>',
            'revision_needed' => '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle"></i> Perlu Revisi</span>',
            'rejected' => '<span class="badge bg-dark"><i class="bi bi-x-circle"></i> Ditolak</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }
}
