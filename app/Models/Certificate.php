<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    protected $fillable = [
        'certificate_category_id', 'title', 'issuer', 'year',
        'image_path', 'credential_url', 'sort_order',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(CertificateCategory::class, 'certificate_category_id');
    }

    // Tautan tombol ↗ di Experiences: pakai credential_url dulu,
    // kalau kosong pakai gambar sertifikat di public/ (image_path).
    // Dipanggil sebagai $certificate->link
    public function getLinkAttribute(): ?string
    {
        if ($this->credential_url) {
            return $this->credential_url;
        }

        if (! $this->image_path) {
            return null;
        }

        // encode per segmen supaya spasi di nama file aman
        return asset(implode('/', array_map('rawurlencode', explode('/', $this->image_path))));
    }
}