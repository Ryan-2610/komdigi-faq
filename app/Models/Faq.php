<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    // Pilih salah satu: fillable atau guarded
    protected $fillable = ['question', 'answer', 'bidang_id', 'layanan_id'];
    // protected $guarded = []; // <-- ini bisa dihapus

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}
