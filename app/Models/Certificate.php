<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'issuer',
        'level',
        'file',
        'status',
        'rejection_reason',
        'approved_at',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
        ];
    }

    const LEVELS = [
        'lokal'          => ['label' => 'Lokal',          'points' => 1],
        'regional'       => ['label' => 'Regional',       'points' => 3],
        'nasional'       => ['label' => 'Nasional',       'points' => 5],
        'internasional'  => ['label' => 'Internasional',  'points' => 10],
    ];

    const STATUSES = ['pending', 'approved', 'rejected'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getPointsAttribute(): int
    {
        return self::LEVELS[$this->level]['points'] ?? 0;
    }

    public function getLevelLabelAttribute(): string
    {
        return self::LEVELS[$this->level]['label'] ?? $this->level;
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file ? asset('storage/' . $this->file) : null;
    }

    public function isPending(): bool  { return $this->status === 'pending'; }
    public function isApproved(): bool { return $this->status === 'approved'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }
}
