<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class WeddingInvitation extends Model
{
    protected $fillable = [
        'couple_profile_id',
        'wedding_theme_id',
        'slug',
        'subdomain',
        'groom_nickname',
        'bride_nickname',
        'groom_parents',
        'bride_parents',
        'quote_title',
        'quote_body',
        'audio_background',
        'gallery_photos',
        'event_details',
        'love_stories',
        'bank_accounts',
        'gift_address',
        'dress_code',
        'streaming_link',
        'enable_rsvp',
        'is_published',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'gallery_photos' => 'array',
            'event_details' => 'array',
            'love_stories' => 'array',
            'bank_accounts' => 'array',
            'enable_rsvp' => 'boolean',
            'is_published' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function coupleProfile(): BelongsTo
    {
        return $this->belongsTo(CoupleProfile::class);
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(WeddingTheme::class, 'wedding_theme_id');
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(InvitationWish::class)->latest();
    }

    public function albums(): HasMany
    {
        return $this->hasMany(InvitationAlbum::class)->orderBy('order_index');
    }

    public function photos(): HasManyThrough
    {
        return $this->hasManyThrough(InvitationPhoto::class, InvitationAlbum::class);
    }

    // Dynamic Sourcing Accessors (Single Source of Truth from CoupleProfile & MarriageApplication)
    public function getGroomNameAttribute(): string
    {
        return $this->coupleProfile?->groom_name ?: 'Belum diisi di Biodata';
    }

    public function getBrideNameAttribute(): string
    {
        return $this->coupleProfile?->bride_name ?: 'Belum diisi di Biodata';
    }

    public function getGroomNicknameAttribute($value): string
    {
        if (!empty($this->coupleProfile?->groom_nickname)) {
            return $this->coupleProfile->groom_nickname;
        }
        if (!empty($this->coupleProfile?->groom_name)) {
            $parts = explode(' ', trim($this->coupleProfile->groom_name));
            return $parts[0] ?: '-';
        }
        return ($value && $value !== 'Radit') ? $value : '-';
    }

    public function getBrideNicknameAttribute($value): string
    {
        if (!empty($this->coupleProfile?->bride_nickname)) {
            return $this->coupleProfile->bride_nickname;
        }
        if (!empty($this->coupleProfile?->bride_name)) {
            $parts = explode(' ', trim($this->coupleProfile->bride_name));
            return $parts[0] ?: '-';
        }
        return ($value && $value !== 'Anisa') ? $value : '-';
    }

    public function getGroomParentsAttribute($value): string
    {
        if ($this->coupleProfile && ($this->coupleProfile->groom_father_name || $this->coupleProfile->groom_mother_name)) {
            return $this->coupleProfile->groom_parents_formatted;
        }
        return ($value && !str_contains($value, 'Hendra') && !str_contains($value, 'Tercinta')) ? $value : '-';
    }

    public function getBrideParentsAttribute($value): string
    {
        if ($this->coupleProfile && ($this->coupleProfile->bride_father_name || $this->coupleProfile->bride_mother_name)) {
            return $this->coupleProfile->bride_parents_formatted;
        }
        return ($value && !str_contains($value, 'Bambang') && !str_contains($value, 'Tercinta')) ? $value : '-';
    }

    public function getGroomPhotoUrlAttribute(): string
    {
        if ($this->coupleProfile) {
            return $this->coupleProfile->groom_photo_url;
        }
        return asset('images/avatar-groom.svg');
    }

    public function getBridePhotoUrlAttribute(): string
    {
        if ($this->coupleProfile) {
            return $this->coupleProfile->bride_photo_url;
        }
        return asset('images/avatar-bride.svg');
    }

    // Dynamic Event Details (Sourced from active MarriageApplication & Schedule)
    public function getResolvedAkadAttribute(): array
    {
        $app = $this->coupleProfile?->applications()->with('schedule')->latest()->first();

        if ($app && $app->schedule) {
            $sched = $app->schedule;
            return [
                'date' => Carbon::parse($sched->scheduled_date)->locale('id')->isoFormat('dddd, D MMMM Y'),
                'raw_date' => Carbon::parse($sched->scheduled_date)->toDateString(),
                'time' => Carbon::parse($sched->scheduled_time)->format('H:i') . ' WIB - Selesai',
                'location' => $sched->location_name,
                'address' => $sched->location_address,
                'map_url' => 'https://maps.google.com/?q=' . urlencode($sched->location_name . ' ' . $sched->location_address),
            ];
        }

        if ($app) {
            $loc = $app->venue_type === 'di_kua' ? 'Balai Nikah Kantor Urusan Agama (KUA)' : 'Lokasi Pilihan Pemohon';
            return [
                'date' => Carbon::parse($app->proposed_date)->locale('id')->isoFormat('dddd, D MMMM Y'),
                'raw_date' => Carbon::parse($app->proposed_date)->toDateString(),
                'time' => Carbon::parse($app->proposed_time)->format('H:i') . ' WIB',
                'location' => $loc,
                'address' => $app->venue_address ?: 'Kantor Urusan Agama (KUA)',
                'map_url' => 'https://maps.google.com/?q=' . urlencode($loc . ' ' . ($app->venue_address ?: '')),
            ];
        }

        $fallback = $this->event_details['akad'] ?? [];
        return [
            'date' => $fallback['date'] ?? Carbon::now()->addDays(20)->locale('id')->isoFormat('dddd, D MMMM Y'),
            'raw_date' => Carbon::now()->addDays(20)->toDateString(),
            'time' => $fallback['time'] ?? '09:00 - 11:00 WIB',
            'location' => $fallback['location'] ?? 'Balai Nikah KUA',
            'address' => $fallback['address'] ?? 'Kantor Urusan Agama',
            'map_url' => 'https://maps.google.com/?q=' . urlencode($fallback['location'] ?? 'KUA'),
        ];
    }

    public function getResolvedResepsiAttribute(): array
    {
        $fallback = $this->event_details['resepsi'] ?? [];
        return [
            'date' => $fallback['date'] ?? Carbon::now()->addDays(20)->locale('id')->isoFormat('dddd, D MMMM Y'),
            'time' => $fallback['time'] ?? '13:00 - 17:00 WIB',
            'location' => $fallback['location'] ?? 'Gedung Resepsi',
            'address' => $fallback['address'] ?? 'Alamat Gedung Pertemuan',
            'map_url' => !empty($fallback['map_url']) ? $fallback['map_url'] : ('https://maps.google.com/?q=' . urlencode(($fallback['location'] ?? '') . ' ' . ($fallback['address'] ?? ''))),
        ];
    }
}
