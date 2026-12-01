<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name', 'roles', 'description', 'location',
        'available', 'cv', 'email', 'avatar', 'started_year',
    ];

    protected $casts = [
        'roles' => 'array',
        'available' => 'boolean',
    ];

    // Tahun belajar, dihitung otomatis: $profile->years_learning
    public function getYearsLearningAttribute(): int
    {
        return $this->started_year ? max(0, now()->year - (int) $this->started_year) : 0;
    }
}
