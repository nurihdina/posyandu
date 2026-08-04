<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\JadwalImunisasi;
use App\Models\User;

class Anak extends Model
{
    protected $table = 'anak';

protected $fillable = [
    'nama',
    'nik_anak',
    'no_kk',
    'tanggal_lahir',
    'bb_lahir',
    'pb_lahir',
    'jenis_kelamin',
    'orang_tua_id'
];
    public function jadwal(){
        return $this->hasMany(JadwalImunisasi::class, 'anak_id');
    }
    public function orangTua(){
        return $this->belongsTo(User::class, 'orang_tua_id');
    }
    public function pertumbuhan(){
        return $this->hasMany(\App\Models\Pertumbuhan::class);
    }
    public function pelayananAnak()
    {
        return $this->hasMany(PelayananAnak::class);
    }
}

