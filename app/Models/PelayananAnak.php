<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelayananAnak extends Model
{
    protected $table = 'pelayanan_anak';

    protected $fillable = [
        'anak_id',
        'tanggal',
        'jenis_pelayanan',
        'keterangan'
    ];

    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }
}
