<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasis';

    protected $fillable = [
        'judul',
        'slug',
        'nama_siswa',
        'kelas',
        'nama_lomba',
        'tingkat',
        'juara',
        'tahun',
        'deskripsi',
        'gambar',
        'status',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'status' => 'boolean',
    ];
}