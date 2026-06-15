<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:kirim-notif-jadwal')]
#[Description('Command description')]
class KirimNotifJadwal extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
{
    $jadwal = \App\Models\JadwalImunisasi::whereDate('tanggal', now()->addDay())
                ->where('notified', 0)
                ->get();

    foreach ($jadwal as $item) {

        $anak = $item->anak;
        $user = \App\Models\User::find($anak->orang_tua_id);

        if ($user && $user->fcm_token) {

            $controller = new \App\Http\Controllers\JadwalController();

            $response = $controller->kirimNotif(
                $user->fcm_token,
                "Reminder Imunisasi",
                "Besok {$anak->nama} jadwal imunisasi {$item->jenis_imunisasi}"
            );

            // simpan log
            \App\Models\NotifikasiLog::create([
                'user_id' => $user->id,
                'judul' => 'Reminder Imunisasi',
                'pesan' => "Besok {$anak->nama} jadwal imunisasi {$item->jenis_imunisasi}",
                'sent_at' => now(),
                'status' => $response->successful() ? 'success' : 'failed'
            ]);

            // tandai sudah dikirim
            $item->update(['notified' => 1]);
        }
    }

    $this->info('Notifikasi otomatis dijalankan');
}
}
