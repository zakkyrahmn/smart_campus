<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Point extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'type',
        'source_type',
        'source_id',
        'description',
        'awarded_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
        ];
    }

    // type: credit (add) | debit (spend)
    const TYPES = ['credit', 'debit'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function awardedBy()
    {
        return $this->belongsTo(User::class, 'awarded_by');
    }

    public function source()
    {
        return $this->morphTo();
    }
}
