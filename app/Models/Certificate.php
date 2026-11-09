<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'title',
        'issuer',
        'year',
        'image_path',
        'bg_color',
        'rotation',
        'sort_order',
    ];
}
