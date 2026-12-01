<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateCategory extends Model
{
    protected $fillable = ['name', 'sort_order'];

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class)->orderBy('sort_order');
    }
}
