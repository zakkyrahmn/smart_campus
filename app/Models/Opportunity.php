<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'organizer',
        'location',
        'start_date',
        'end_date',
        'deadline',
        'link',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date'   => 'date',
            'deadline'   => 'date',
            'is_active'  => 'boolean',
        ];
    }

    const CATEGORIES = ['magang', 'seminar', 'workshop', 'kompetisi', 'volunteer'];

    const CATEGORY_LABELS = [
        'magang'     => 'Magang',
        'seminar'    => 'Seminar',
        'workshop'   => 'Workshop',
        'kompetisi'  => 'Kompetisi',
        'volunteer'  => 'Volunteer',
    ];

    const CATEGORY_COLORS = [
        'magang'     => 'blue',
        'seminar'    => 'purple',
        'workshop'   => 'orange',
        'kompetisi'  => 'red',
        'volunteer'  => 'green',
    ];

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORY_LABELS[$this->category] ?? $this->category;
    }

    public function isExpired(): bool
    {
        return $this->deadline && $this->deadline->isPast();
    }
}
