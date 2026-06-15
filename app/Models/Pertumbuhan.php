<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertumbuhan extends Model
{
    protected $table = 'pertumbuhan';

    protected $fillable = [
        'anak_id',
        'umur_bulan',
        'berat_badan',
        'tinggi_badan',
        'lingkar_kepala',
        'tanggal',
        'status_gizi',
        'sumber',
        'status'
    ];

    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }
}


