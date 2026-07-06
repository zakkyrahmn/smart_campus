<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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

    // Role helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    // Relationships
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function points()
    {
        return $this->hasMany(Point::class);
    }

    public function rewardClaims()
    {
        return $this->hasMany(RewardClaim::class);
    }

    public function getTotalPointsAttribute(): int
    {
        $credit = $this->points()->where('type', 'credit')->sum('amount');
        $debit  = $this->points()->where('type', 'debit')->sum('amount');

        return max(0, $credit - $debit);
    }
}
