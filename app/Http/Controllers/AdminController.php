<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Anak;
use App\Models\Kehamilan;
use App\Models\Pertumbuhan;
use App\Models\JadwalImunisasi;
use Carbon\Carbon;
use App\Models\NotifikasiLog;

class AdminController extends Controller
{
    public function dashboard()
{
    // Ringkasan
    $totalUser = User::count();
    $totalKader = User::where('role','kader')->count();
    $totalOrtu = User::where('role','orang_tua')->count();

    $totalAnak = Anak::count();
    $totalIbuHamil = Kehamilan::count();
    $totalPertumbuhan = Pertumbuhan::count();
    $totalImunisasi = JadwalImunisasi::count();

    // Monitoring Jadwal
   $jadwalHariIni = JadwalImunisasi::whereDate('tanggal', Carbon::today())
    ->count();

$jadwalMingguIni = JadwalImunisasi::whereBetween(
    'tanggal',
    [
        Carbon::now()->startOfWeek(),
        Carbon::now()->endOfWeek()
    ]
)->count();
$jadwalBulanIni = JadwalImunisasi::whereMonth('tanggal', now()->month)
                                ->whereYear('tanggal', now()->year)
                                ->count();
$jadwalTerdekat = JadwalImunisasi::with('anak')
    ->whereDate('tanggal', '>=', today())
    ->orderBy('tanggal')
    ->take(5)
    ->get();

    // Aktivitas Terbaru
    $balitaTerbaru = Anak::latest()->limit(5)->get();

    return view('admin.dashboard', compact(
        'totalUser',
        'totalKader',
        'totalOrtu',
        'totalAnak',
        'totalIbuHamil',
        'totalPertumbuhan',
        'totalImunisasi',
        'jadwalHariIni',
        'jadwalBulanIni',
        'jadwalMingguIni',
        'jadwalTerdekat',
        'balitaTerbaru'
    ));
}

    public function rekapan()
{
    $totalAnak = Anak::count();

    $totalIbuHamil = Kehamilan::count();

    $totalPertumbuhan = Pertumbuhan::count();

    $totalImunisasi = JadwalImunisasi::count();

    return view(
        'admin.rekapan',
        compact(
            'totalAnak',
            'totalIbuHamil',
            'totalPertumbuhan',
            'totalImunisasi'
        )
    );
}
}