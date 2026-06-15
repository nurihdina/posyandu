<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\JadwalImunisasi;
use App\Models\Anak;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\DB;

#[Signature('app:kirim-notif-imunisasi')]
#[Description('Kirim notifikasi H-1 imunisasi')]
class KirimNotifImunisasi extends Command
{
    public function handle()
    {
        $besok = now()->addDay()->toDateString();

        $jadwals = JadwalImunisasi::whereDate('tanggal', $besok)
            ->where('notified', false)
            ->get();

        foreach ($jadwals as $jadwal) {

            $anak = Anak::find($jadwal->anak_id);
            if (!$anak) continue;

            $user = User::find($anak->orang_tua_id);
            if (!$user || !$user->fcm_token) continue;

            $success = $this->kirimNotif(
                $user->fcm_token,
                "Pengingat Imunisasi",
                "Besok {$anak->nama} jadwal imunisasi {$jadwal->jenis_imunisasi}"
            );

            if ($success) {
                $jadwal->update(['notified' => true]);
    //SIMPAN RIWAYAT NOTIFIKASI
    DB::table('notifikasi')->insert([
        'user_id' => $user->id,
        'judul' => 'Pengingat Imunisasi',
        'pesan' => "Besok {$anak->nama} jadwal imunisasi {$jadwal->jenis_imunisasi}",
        'created_at' => now()
    ]);
            }
        }

        $this->info("Notif H-1 berhasil dikirim");
    }

    public function kirimNotif($token, $title, $body)
    {
        $jsonKey = json_decode(file_get_contents(storage_path('app/firebase.json')), true);

        $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];

        $credentials = new ServiceAccountCredentials($scopes, $jsonKey);
        $accessToken = $credentials->fetchAuthToken()['access_token'];

        $projectId = $jsonKey['project_id'];

        $response = Http::withToken($accessToken)
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
                "message" => [
                    "token" => $token,
                    "notification" => [
                        "title" => $title,
                        "body" => $body
                    ]
                ]
                
            ]);
            

        return $response->successful();
    }
}