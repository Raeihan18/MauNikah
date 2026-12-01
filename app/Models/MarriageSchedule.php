<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MarriageSchedule extends Model
{
    protected $fillable = [
        'marriage_application_id',
        'scheduled_date',
        'scheduled_time',
        'location_name',
        'location_address',
        'status',
        'admin_id',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(MarriageApplication::class, 'marriage_application_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function assignment(): HasOne
    {
        return $this->hasOne(OfficiantAssignment::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'scheduled' => 'Terjadwal',
            'in_progress' => 'Sedang Berlangsung',
            'ready' => 'Siap Akad',
            'completed' => 'Selesai',
            'rescheduled' => 'Dijadwalkan Ulang',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'scheduled' => '<span class="badge" style="background-color: #065F46; color: #FFFFFF;"><i data-lucide="calendar" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px;" class="me-1"></i> Terjadwal</span>',
            'in_progress' => '<span class="badge" style="background-color: #2563EB; color: #FFFFFF;"><i data-lucide="clock" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px;" class="me-1"></i> Berlangsung</span>',
            'ready' => '<span class="badge" style="background-color: #10B981; color: #FFFFFF;"><i data-lucide="check" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px;" class="me-1"></i> Siap Akad</span>',
            'completed' => '<span class="badge" style="background-color: #059669; color: #FFFFFF;"><i data-lucide="check-circle" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px;" class="me-1"></i> Selesai</span>',
            'rescheduled' => '<span class="badge" style="background-color: #D97706; color: #FFFFFF;"><i data-lucide="calendar-sync" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px;" class="me-1"></i> Dijadwalkan Ulang</span>',
            'cancelled' => '<span class="badge bg-danger"><i data-lucide="x-circle" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px;" class="me-1"></i> Dibatalkan</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }
}
