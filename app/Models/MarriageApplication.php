<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MarriageApplication extends Model
{
    protected $fillable = [
        'application_number',
        'couple_profile_id',
        'application_type',
        'dowry_description',
        'dowry_nominal',
        'contract_language',
        'venue_type',
        'venue_address',
        'proposed_date',
        'proposed_time',
        'status',
        'notes',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'proposed_date' => 'date',
            'submitted_at' => 'datetime',
            'dowry_nominal' => 'decimal:2',
        ];
    }

    public function coupleProfile(): BelongsTo
    {
        return $this->belongsTo(CoupleProfile::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\HasOneThrough
    {
        return $this->hasOneThrough(User::class, CoupleProfile::class, 'id', 'id', 'couple_profile_id', 'user_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function schedule(): HasOne
    {
        return $this->hasOne(MarriageSchedule::class);
    }

    public function getVerifiedAtAttribute()
    {
        if (in_array($this->status, ['verified', 'scheduled', 'completed']) || $this->schedule) {
            $lastVerification = DocumentVerification::whereHas('document', function ($q) {
                $q->where('marriage_application_id', $this->id);
            })->latest('verified_at')->first();
            return $lastVerification ? $lastVerification->verified_at : $this->updated_at;
        }
        return null;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'draft' => '<span class="badge bg-secondary">Draft</span>',
            'submitted' => '<span class="badge bg-info text-dark">Diajukan</span>',
            'in_review' => '<span class="badge bg-warning text-dark">Sedang Diverifikasi</span>',
            'revision_needed' => '<span class="badge bg-danger">Perlu Revisi</span>',
            'verified' => '<span class="badge bg-success">Dokumen Tervalidasi</span>',
            'scheduled' => '<span class="badge" style="background-color: #065F46; color: #FFFFFF;">Akad Terjadwal</span>',
            'completed' => '<span class="badge" style="background-color: #10B981; color: #FFFFFF;">Selesai Akad</span>',
            'rejected' => '<span class="badge bg-dark">Ditolak</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }
}
