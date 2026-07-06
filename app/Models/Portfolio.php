<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'screenshot',
        'github_link',
        'demo_link',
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

    const CATEGORIES = [
        'personal'  => ['label' => 'Personal',  'points' => 2],
        'freelance' => ['label' => 'Freelance',  'points' => 5],
        'industri'  => ['label' => 'Industri',   'points' => 8],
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
        return self::CATEGORIES[$this->category]['points'] ?? 0;
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category]['label'] ?? $this->category;
    }

    public function getScreenshotUrlAttribute(): ?string
    {
        return $this->screenshot ? asset('storage/' . $this->screenshot) : null;
    }

    public function isPending(): bool  { return $this->status === 'pending'; }
    public function isApproved(): bool { return $this->status === 'approved'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }
}
