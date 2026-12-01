<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'password',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return $this->roles->pluck('name')->intersect($roles)->isNotEmpty();
        }
        return $this->roles->contains('name', $roles);
    }

    public function assignRole(string $roleName): void
    {
        $role = Role::firstOrCreate(
            ['name' => $roleName],
            ['display_name' => ucwords(str_replace('_', ' ', $roleName))]
        );
        if (!$this->roles->contains($role->id)) {
            $this->roles()->attach($role->id);
        }
    }

    public function getPrimaryRoleAttribute(): string
    {
        $role = $this->roles->first();
        return $role ? $role->name : 'calon_pengantin';
    }

    public function getRoleDisplayNameAttribute(): string
    {
        $role = $this->roles->first();
        return $role ? $role->display_name : 'Calon Pengantin';
    }

    public function coupleProfile(): HasOne
    {
        return $this->hasOne(CoupleProfile::class);
    }

    public function officiant(): HasOne
    {
        return $this->hasOne(Officiant::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class)->latest();
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }
}
