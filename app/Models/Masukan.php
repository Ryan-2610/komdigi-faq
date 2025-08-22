<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Masukan extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'saran',
        'bidang_id', // jika Anda ingin simpan bidang yang dipilih
    ];
}
