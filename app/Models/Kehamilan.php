<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehamilan extends Model
{
    protected $table = 'kehamilan';

    protected $fillable = [
        'user_id',
        'no_jkn',
        'nik',
        'tanggal_lahir',
        'gol_darah',
        'alamat',
        'telepon',
        'nama_suami',
        'anak_ke',
        'hpht',
        'hpl',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pemeriksaan()
    {
        return $this->hasMany(PemeriksaanKehamilan::class);
    }
}