<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lansia extends Model
{
    protected $table = 'lansias';

    protected $fillable = [
        'nik',
        'nama',
        'umur',
        'alamat',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'latitude',
        'longitude',
        'status',
        'user_id' // ✔ INI WAJIB BIAR TIDAK ERROR
    ];
}