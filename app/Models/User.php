<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'phone',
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

    public function isPemilik(): bool
    {
        return in_array($this->role, ['pemilik', 'admin'], true);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['pemilik', 'admin'], true);
    }

    public function isSales(): bool
    {
        return $this->role === 'sales';
    }

    public function canManage(): bool
    {
        return in_array($this->role, ['pemilik', 'admin'], true);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'pemilik', 'admin' => 'Admin',
            default => 'Sales',
        };
    }

    public function bookedMotors(): HasMany
    {
        return $this->hasMany(Motor::class, 'booked_by');
    }

    public function salesTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'sales_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
