<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'url',
        'cover_image',
        'cover_color',
        'tech',
        'sort_order',
    ];
    protected $casts = [
        'tech' => 'array',
    ];
}
