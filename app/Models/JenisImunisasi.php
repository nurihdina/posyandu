<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class JenisImunisasi extends Model
{
    protected $table = 'jenis_imunisasi';

   protected $fillable = [

    'nama_imunisasi',

    'umur_min',
    'umur_max',

    'usia_rekomendasi_min',
    'usia_rekomendasi_max',

    'usia_baduta_min',
    'usia_baduta_max',

    'usia_kejar_min',
    'usia_kejar_max',

    'deskripsi',
    'aktif'
];

    public function jadwal()
    {
        return $this->hasMany(
            JadwalImunisasi::class,
            'jenis_imunisasi_id'
        );
    }
}