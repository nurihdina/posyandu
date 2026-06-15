<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Anak;
use App\Models\PelayananAnak;
use App\Models\Pertumbuhan;
use App\Models\Kehamilan;
use App\Models\JadwalImunisasi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function orangtua()
{
    $anak = Anak::with('jadwal')
                ->where('orang_tua_id', Auth::id())
                ->get();

    $notifikasi = DB::table('notifikasi')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

    return view('dashboard.orangtua', compact('anak', 'notifikasi'));
}

    public function notifikasi()
{
    $userId = auth::id();

    $notifikasi = \App\Models\NotifikasiLog::where('user_id', $userId)
                    ->latest()
                    ->paginate(10);

    return view('orangtua.notifikasi', compact('notifikasi'));
}
    public function kader()
{
    $totalAnak = \App\Models\Anak::count();
    $jadwalHariIni = \App\Models\JadwalImunisasi::whereDate('tanggal', now())->count();
    $imunisasiBulanIni = PelayananAnak::whereMonth('created_at', now()->month)->count();
    $totalIbuHamil = \App\Models\Kehamilan::where('status', 'Aktif') ->count();
    $giziBuruk = Pertumbuhan::where('status_gizi','Buruk')->count();
    $jadwalList = \App\Models\JadwalImunisasi::with('anak')->whereDate('tanggal', now())->get();
    $totalNotif = \App\Models\NotifikasiLog::count();
    $success = \App\Models\NotifikasiLog::where('status', 'success')->count();
    $failed = \App\Models\NotifikasiLog::where('status', 'failed')->count();

    return view('dashboard.kader', compact(
        'totalAnak',
        'jadwalHariIni',
        'imunisasiBulanIni',
        'totalIbuHamil',
        'giziBuruk',
        'jadwalList',
        'totalNotif',
        'success',
        'failed'
    ));
}

    public function notifikasiKader(){
        $notifikasi = \App\Models\NotifikasiLog::latest()
            ->paginate(5);
        return view('kader.notifikasi', compact('notifikasi'));
    }

    public function retryNotif($id){
    $notif = \App\Models\NotifikasiLog::findOrFail($id);

    // ambil user
    $user = \App\Models\User::find($notif->user_id);

    if (!$user || !$user->fcm_token) {
        return back()->with('error', 'User tidak memiliki token');
    }

    // kirim ulang (pakai fungsi dari JadwalController)
    $jadwalController = new \App\Http\Controllers\JadwalController();

    $response = $jadwalController->kirimNotif(
        $user->fcm_token,
        $notif->judul,
        $notif->pesan
    );

    if ($response && $response->status() == 200) {
        $notif->status = 'success';
        $notif->save();

        return back()->with('success', 'Notifikasi berhasil dikirim ulang');
    }

    return back()->with('error', 'Gagal mengirim ulang');
    }
}
