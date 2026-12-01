<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CoupleProfile extends Model
{
    protected $fillable = [
        'user_id',
        'groom_nik',
        'groom_name',
        'groom_nickname',
        'groom_birth_place',
        'groom_birth_date',
        'groom_gender',
        'groom_religion',
        'groom_marital_status',
        'groom_job',
        'groom_education',
        'groom_citizenship',
        'groom_phone',
        'groom_email',
        'groom_address',
        'groom_father_name',
        'groom_mother_name',
        'groom_child_order',
        'groom_photo',
        'bride_nik',
        'bride_name',
        'bride_nickname',
        'bride_birth_place',
        'bride_birth_date',
        'bride_gender',
        'bride_religion',
        'bride_marital_status',
        'bride_job',
        'bride_education',
        'bride_citizenship',
        'bride_phone',
        'bride_email',
        'bride_address',
        'bride_father_name',
        'bride_mother_name',
        'bride_child_order',
        'bride_photo',
        'guardian_type',
        'guardian_relation',
        'guardian_nik',
        'guardian_name',
        'guardian_birth_date',
        'guardian_address',
    ];

    protected function casts(): array
    {
        return [
            'groom_birth_date' => 'date',
            'bride_birth_date' => 'date',
            'guardian_birth_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(MarriageApplication::class);
    }

    public function activeApplication(): HasOne
    {
        return $this->hasOne(MarriageApplication::class)->latestOfMany();
    }

    public function invitation(): HasOne
    {
        return $this->hasOne(WeddingInvitation::class);
    }

    public function massWeddingRegistrations(): HasMany
    {
        return $this->hasMany(MassWeddingRegistration::class);
    }

    // Accessor helpers for digital invitation and labels
    public function getGroomShortNameAttribute(): string
    {
        if (!empty($this->groom_nickname)) {
            return $this->groom_nickname;
        }
        if (!empty($this->groom_name)) {
            $parts = explode(' ', trim($this->groom_name));
            return $parts[0] ?: '-';
        }
        return '-';
    }

    public function getBrideShortNameAttribute(): string
    {
        if (!empty($this->bride_nickname)) {
            return $this->bride_nickname;
        }
        if (!empty($this->bride_name)) {
            $parts = explode(' ', trim($this->bride_name));
            return $parts[0] ?: '-';
        }
        return '-';
    }

    public function getGroomPhotoUrlAttribute(): string
    {
        if (!empty($this->groom_photo)) {
            if (str_starts_with($this->groom_photo, 'http://') || str_starts_with($this->groom_photo, 'https://')) {
                return $this->groom_photo;
            }
            if (str_starts_with($this->groom_photo, '/')) {
                return $this->groom_photo;
            }
            return '/storage/' . $this->groom_photo;
        }
        return asset('images/avatar-groom.svg');
    }

    public function getBridePhotoUrlAttribute(): string
    {
        if (!empty($this->bride_photo)) {
            if (str_starts_with($this->bride_photo, 'http://') || str_starts_with($this->bride_photo, 'https://')) {
                return $this->bride_photo;
            }
            if (str_starts_with($this->bride_photo, '/')) {
                return $this->bride_photo;
            }
            return '/storage/' . $this->bride_photo;
        }
        return asset('images/avatar-bride.svg');
    }

    public function getGroomParentsFormattedAttribute(): string
    {
        $order = $this->groom_child_order ?: 'Putra';
        $father = $this->groom_father_name ? 'Bpk. ' . $this->groom_father_name : null;
        $mother = $this->groom_mother_name ? 'Ibu ' . $this->groom_mother_name : null;

        if ($father && $mother) {
            return "{$order} dari {$father} & {$mother}";
        } elseif ($father) {
            return "{$order} dari {$father}";
        } elseif ($mother) {
            return "{$order} dari {$mother}";
        }

        return "-";
    }

    public function getBrideParentsFormattedAttribute(): string
    {
        $order = $this->bride_child_order ?: 'Putri';
        $father = $this->bride_father_name ? 'Bpk. ' . $this->bride_father_name : null;
        $mother = $this->bride_mother_name ? 'Ibu ' . $this->bride_mother_name : null;

        if ($father && $mother) {
            return "{$order} dari {$father} & {$mother}";
        } elseif ($father) {
            return "{$order} dari {$father}";
        } elseif ($mother) {
            return "{$order} dari {$mother}";
        }

        return "-";
    }

    public function getGroomMaritalStatusLabelAttribute(): string
    {
        return match ($this->groom_marital_status) {
            'jejaka', 'perjaka' => 'Perjaka',
            'duda_cerai' => 'Duda Cerai Hidup',
            'duda_mati' => 'Duda Cerai Mati',
            default => !empty($this->groom_marital_status) ? ucfirst(str_replace('_', ' ', $this->groom_marital_status)) : 'Belum Diisi',
        };
    }

    public function getBrideMaritalStatusLabelAttribute(): string
    {
        return match ($this->bride_marital_status) {
            'perawan' => 'Perawan',
            'janda_cerai' => 'Janda Cerai Hidup',
            'janda_mati' => 'Janda Cerai Mati',
            default => !empty($this->bride_marital_status) ? ucfirst(str_replace('_', ' ', $this->bride_marital_status)) : 'Belum Diisi',
        };
    }

    public function getGroomTtlFormattedAttribute(): string
    {
        $place = trim($this->groom_birth_place ?? '');
        $date = $this->groom_birth_date ? $this->groom_birth_date->format('d M Y') : null;
        if ($place && $date) {
            return "{$place}, {$date}";
        }
        if ($date) {
            return $date;
        }
        if ($place) {
            return $place;
        }
        return 'Belum Diisi';
    }

    public function getBrideTtlFormattedAttribute(): string
    {
        $place = trim($this->bride_birth_place ?? '');
        $date = $this->bride_birth_date ? $this->bride_birth_date->format('d M Y') : null;
        if ($place && $date) {
            return "{$place}, {$date}";
        }
        if ($date) {
            return $date;
        }
        if ($place) {
            return $place;
        }
        return 'Belum Diisi';
    }

    // Accessors for clean displays with 'Belum Diisi' fallback (never bare '-')
    public function getGroomNameDisplayAttribute(): string
    {
        return !empty(trim($this->groom_name ?? '')) ? $this->groom_name : 'Belum Diisi';
    }

    public function getBrideNameDisplayAttribute(): string
    {
        return !empty(trim($this->bride_name ?? '')) ? $this->bride_name : 'Belum Diisi';
    }

    public function getGroomNikDisplayAttribute(): string
    {
        return !empty(trim($this->groom_nik ?? '')) ? $this->groom_nik : 'Belum Diisi';
    }

    public function getBrideNikDisplayAttribute(): string
    {
        return !empty(trim($this->bride_nik ?? '')) ? $this->bride_nik : 'Belum Diisi';
    }

    public function getGroomJobDisplayAttribute(): string
    {
        return !empty(trim($this->groom_job ?? '')) ? $this->groom_job : 'Belum Diisi';
    }

    public function getBrideJobDisplayAttribute(): string
    {
        return !empty(trim($this->bride_job ?? '')) ? $this->bride_job : 'Belum Diisi';
    }

    public function getGroomAddressDisplayAttribute(): string
    {
        return !empty(trim($this->groom_address ?? '')) ? $this->groom_address : 'Belum Diisi';
    }

    public function getBrideAddressDisplayAttribute(): string
    {
        return !empty(trim($this->bride_address ?? '')) ? $this->bride_address : 'Belum Diisi';
    }

    public function getGroomEducationDisplayAttribute(): string
    {
        return !empty(trim($this->groom_education ?? '')) ? $this->groom_education : 'Belum Diisi';
    }

    public function getBrideEducationDisplayAttribute(): string
    {
        return !empty(trim($this->bride_education ?? '')) ? $this->bride_education : 'Belum Diisi';
    }

    public function getGroomCitizenshipDisplayAttribute(): string
    {
        return !empty(trim($this->groom_citizenship ?? '')) ? $this->groom_citizenship : 'WNI';
    }

    public function getBrideCitizenshipDisplayAttribute(): string
    {
        return !empty(trim($this->bride_citizenship ?? '')) ? $this->bride_citizenship : 'WNI';
    }

    public function getGroomPhoneDisplayAttribute(): string
    {
        if (!empty(trim($this->groom_phone ?? ''))) {
            return $this->groom_phone;
        }
        return !empty(trim($this->user?->phone_number ?? '')) ? $this->user->phone_number : 'Belum Diisi';
    }

    public function getBridePhoneDisplayAttribute(): string
    {
        return !empty(trim($this->bride_phone ?? '')) ? $this->bride_phone : 'Belum Diisi';
    }

    public function getGroomEmailDisplayAttribute(): string
    {
        if (!empty(trim($this->groom_email ?? ''))) {
            return $this->groom_email;
        }
        return !empty(trim($this->user?->email ?? '')) ? $this->user->email : 'Belum Diisi';
    }

    public function getBrideEmailDisplayAttribute(): string
    {
        return !empty(trim($this->bride_email ?? '')) ? $this->bride_email : 'Belum Diisi';
    }

    public function getGroomGenderDisplayAttribute(): string
    {
        return !empty(trim($this->groom_gender ?? '')) ? $this->groom_gender : 'Laki-laki';
    }

    public function getBrideGenderDisplayAttribute(): string
    {
        return !empty(trim($this->bride_gender ?? '')) ? $this->bride_gender : 'Perempuan';
    }

    public function getGroomReligionDisplayAttribute(): string
    {
        return !empty(trim($this->groom_religion ?? '')) ? $this->groom_religion : 'Islam';
    }

    public function getBrideReligionDisplayAttribute(): string
    {
        return !empty(trim($this->bride_religion ?? '')) ? $this->bride_religion : 'Islam';
    }

    public function getGroomFatherNameDisplayAttribute(): string
    {
        return !empty(trim($this->groom_father_name ?? '')) ? $this->groom_father_name : 'Belum Diisi';
    }

    public function getGroomMotherNameDisplayAttribute(): string
    {
        return !empty(trim($this->groom_mother_name ?? '')) ? $this->groom_mother_name : 'Belum Diisi';
    }

    public function getBrideFatherNameDisplayAttribute(): string
    {
        return !empty(trim($this->bride_father_name ?? '')) ? $this->bride_father_name : 'Belum Diisi';
    }

    public function getBrideMotherNameDisplayAttribute(): string
    {
        return !empty(trim($this->bride_mother_name ?? '')) ? $this->bride_mother_name : 'Belum Diisi';
    }

    public function getGuardianNameDisplayAttribute(): string
    {
        return !empty(trim($this->guardian_name ?? '')) ? $this->guardian_name : 'Belum Diisi';
    }

    public function getGuardianNikDisplayAttribute(): string
    {
        return !empty(trim($this->guardian_nik ?? '')) ? $this->guardian_nik : 'Belum Diisi';
    }

    public function getGuardianAddressDisplayAttribute(): string
    {
        return !empty(trim($this->guardian_address ?? '')) ? $this->guardian_address : 'Belum Diisi';
    }
}
