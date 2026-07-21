<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Anak;
use App\Models\JenisImunisasi;

class JadwalImunisasi extends Model
{
    protected $table = 'jadwal_imunisasi';

    protected $fillable = [
    'anak_id',
    'jenis_imunisasi',
    'jenis_imunisasi_id',
    'tanggal',
    'kategori_imunisasi',
    'status_kehadiran',
    'alasan',
    ];

    public function anak()
    {
        return $this->belongsTo(Anak::class, 'anak_id');
    }
    public function jenisImunisasi()
    {
    return $this->belongsTo(
        JenisImunisasi::class,
        'jenis_imunisasi_id'
    );
    }
}