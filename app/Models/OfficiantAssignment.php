<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfficiantAssignment extends Model
{
    protected $fillable = [
        'marriage_schedule_id',
        'officiant_id',
        'status',
        'decline_reason',
        'field_notes',
        'assigned_at',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(MarriageSchedule::class, 'marriage_schedule_id');
    }

    public function officiant(): BelongsTo
    {
        return $this->belongsTo(Officiant::class, 'officiant_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'assigned' => 'Perlu Konfirmasi',
            'accepted' => 'Diterima',
            'ready' => 'Siap Melaksanakan Akad',
            'completed' => 'Terlaksana',
            'declined' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'assigned' => '<span class="badge rounded-pill d-inline-flex align-items-center gap-1 px-2 py-1" style="background-color: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; font-weight: 600;"><i data-lucide="alert-circle" style="width: 12px; height: 12px;"></i><span>Perlu Konfirmasi</span></span>',
            'accepted' => '<span class="badge rounded-pill d-inline-flex align-items-center gap-1 px-2 py-1" style="background-color: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; font-weight: 600;"><i data-lucide="check-circle-2" style="width: 12px; height: 12px;"></i><span>Diterima</span></span>',
            'ready' => '<span class="badge rounded-pill d-inline-flex align-items-center gap-1 px-2 py-1" style="background-color: #D1FAE5; color: #065F46; border: 1px solid #6EE7B7; font-weight: 600;"><i data-lucide="shield-check" style="width: 12px; height: 12px;"></i><span>Siap Akad</span></span>',
            'completed' => '<span class="badge rounded-pill d-inline-flex align-items-center gap-1 px-2 py-1" style="background-color: #DBEAFE; color: #1E40AF; border: 1px solid #BFDBFE; font-weight: 600;"><i data-lucide="check-check" style="width: 12px; height: 12px;"></i><span>Terlaksana</span></span>',
            'declined' => '<span class="badge rounded-pill d-inline-flex align-items-center gap-1 px-2 py-1" style="background-color: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; font-weight: 600;"><i data-lucide="x-circle" style="width: 12px; height: 12px;"></i><span>Ditolak</span></span>',
            default => '<span class="badge rounded-pill bg-secondary">' . $this->status . '</span>',
        };
    }
}
