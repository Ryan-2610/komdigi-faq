<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bidang extends Model
{
    protected $fillable = [
        'nama_bidang',
        'foto_ketua_bidang',
        'deskripsi'
    ];

    // Relasi: satu bidang punya banyak layanan
    public function layanans(): HasMany
    {
        return $this->hasMany(Layanan::class, 'bidang_id');
    }

    // Relasi: satu bidang bisa punya banyak FAQ (opsional, kalau memang dibutuhkan langsung)
    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class, 'bidang_id');
    }
}
