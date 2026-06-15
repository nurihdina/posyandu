<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemeriksaanKehamilan extends Model
{
    protected $table = 'pemeriksaan_kehamilan';

    protected $fillable = [
        'kehamilan_id',
        'tanggal',
        'usia_kehamilan',
        'berat_badan',
        'tekanan_darah',
        'keluhan',
        'catatan',
        'sumber',
        'status'
    ];

    public function kehamilan()
    {
        return $this->belongsTo(Kehamilan::class);
    }
}