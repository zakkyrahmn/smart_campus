<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nim',
        'photo',
        'program_studi',
        'angkatan',
        'bio',
        'phone',
        'linkedin',
        'github',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        return asset('images/default-avatar.png');
    }

    public function getCompletionPercentageAttribute(): int
    {
        $fields = ['nim', 'program_studi', 'angkatan', 'bio', 'phone', 'linkedin', 'github', 'photo'];
        $filled = collect($fields)->filter(fn($f) => !empty($this->$f))->count();
        return (int) round(($filled / count($fields)) * 100);
    }
}
