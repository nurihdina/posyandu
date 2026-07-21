<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotifikasiLog extends Model
{
    protected $table = 'notifikasi_logs';

    protected $fillable = [
        'user_id',
        'judul',
        'pesan',
        'sent_at',
        'status',
        'error_message'
    ];
}