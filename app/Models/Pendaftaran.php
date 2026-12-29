<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';

    protected $fillable = [
        'nomor_pendaftaran',
        'tahun_ajaran',
        'nama_lengkap',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'asal_sekolah',
        'nama_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'no_hp_ortu',
        'email_ortu',
        'dokumen_kk',
        'dokumen_akta',
        'pas_foto',
        'status',
        'catatan_admin',
        'token_cetak',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];
}