<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PertumbuhanController;
use App\Http\Controllers\KehamilanController;
use App\Http\Controllers\PemeriksaanKehamilanController;
use App\Http\Controllers\PelayananAnakController;
use App\Http\Controllers\JenisImunisasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD DEFAULT (redirect berdasarkan role nanti)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {

    if (auth::user()->role == 'admin') {
        return redirect('/dashboard-admin');
    }

    if (auth::user()->role == 'kader') {
        return redirect('/dashboard-kader');
    }

    if (auth::user()->role == 'orang_tua') {
        return redirect('/dashboard-orangtua');
    }

    abort(403);

})->middleware(['auth'])->name('dashboard');
/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ROLE ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard-admin', [AdminController::class, 'dashboard'])
        ->name('dashboard.admin');

    Route::resource('users', UserController::class);

    Route::get('/admin/rekapan', [AdminController::class, 'rekapan'])
        ->name('admin.rekapan');

});

// ROLE ORANG TUA

Route::middleware(['auth', 'role:orang_tua'])->group(function () {

    Route::get('/dashboard-orangtua', [DashboardController::class, 'orangtua'])->name('dashboard.orangtua');
    Route::get('/orangtua/anak', [AnakController::class, 'indexOrtu'])->name('orangtua.anak');
    Route::get('/orangtua/anak/create', [AnakController::class, 'createOrtu'])->name('orangtua.anak.create');
    Route::post('/orangtua/anak/store', [AnakController::class, 'storeOrtu'])->name('orangtua.anak.store');   
    Route::get('/orangtua/anak/{id}/edit', [AnakController::class, 'editOrtu']);
    Route::put('/orangtua/anak/{id}', [AnakController::class, 'updateOrtu'])->name('orangtua.anak.update');
    Route::delete('/orangtua/anak/{id}', [AnakController::class, 'destroyOrtu']);
    Route::get('/orangtua/jadwal', [JadwalController::class, 'indexOrangtua'])->name('orangtua.jadwal');
    Route::get('/orangtua/notifikasi', [DashboardController::class, 'notifikasi'])->name('orangtua.notifikasi');
    Route::get('/orangtua/pertumbuhan', [PertumbuhanController::class,'ortuIndex']);
    Route::get('/orangtua/pertumbuhan/{id}', [PertumbuhanController::class,'ortuShow']);
    Route::get('/orangtua/pertumbuhan/create/{id}', [PertumbuhanController::class,'ortuCreate']);
    Route::post('/orangtua/pertumbuhan/store', [PertumbuhanController::class,'ortuStore']);
    Route::get('/orangtua/pelayanan-anak',[PelayananAnakController::class, 'ortuIndex']);
    Route::get('/orangtua/pelayanan-anak/{id}',[PelayananAnakController::class, 'ortuShow']);
    Route::post('/orangtua/jadwal/{id}/feedback',[JadwalController::class, 'feedback'])->name('jadwal.feedback');

    // KEHAMILAN
    Route::get('/orangtua/kehamilan', [KehamilanController::class, 'ortuIndex']);
    Route::get('/orangtua/kehamilan/create', [KehamilanController::class, 'ortuCreate']);
    Route::post('/orangtua/kehamilan/store', [KehamilanController::class, 'ortuStore']);

});
/*
|--------------------------------------------------------------------------
| SAVE TOKEN (SEMUA USER LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:kader'])->group(function () {

    
    Route::get('/dashboard-kader', [DashboardController::class, 'kader'])
        ->name('dashboard.kader');

    //PENDAFTARAN
    Route::get('/pendaftaran', [AnakController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [AnakController::class, 'store'])->name('pendaftaran.store');

    // DATA ANAK KHUSUS KADER
    Route::get('/anak', [AnakController::class, 'index'])->name('anak.index');
    Route::get('/anak/create', [AnakController::class, 'create'])->name('anak.create');
    Route::post('/anak/store', [AnakController::class, 'store'])->name('anak.store');
    Route::get('/anak/{id}/edit', [AnakController::class, 'edit'])->name('anak.edit');
    Route::put('/anak/{id}', [AnakController::class, 'update'])->name('anak.update');
    Route::delete('/anak/{id}', [AnakController::class, 'destroy'])->name('anak.destroy');

    // JENIS IMUNISASI
    Route::resource( 'jenis-imunisasi', JenisImunisasiController::class);

    // JADWAL
    Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal/store', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit']);
    Route::put('/jadwal/{id}', [JadwalController::class, 'update']);
    Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy']);

    //NOTIFIKASI
    Route::get('/notifikasi', [DashboardController::class, 'notifikasiKader'])->name('kader.notifikasi');
    Route::post('/notifikasi/{id}/retry', [DashboardController::class, 'retryNotif'])->name('notifikasi.retry');

    //PERTUMBUHAN
    Route::get('/pertumbuhan', [PertumbuhanController::class, 'index']);
    Route::get('/pertumbuhan/create', [PertumbuhanController::class, 'create']);
    Route::post('/pertumbuhan', [PertumbuhanController::class, 'store']);
    Route::get('/pertumbuhan/anak/{id}', [PertumbuhanController::class, 'show']);
    Route::get('/pertumbuhan/{id}/edit', [PertumbuhanController::class, 'edit']);
    Route::put('/pertumbuhan/{id}', [PertumbuhanController::class, 'update']);
    Route::delete('/pertumbuhan/{id}', [PertumbuhanController::class, 'destroy']);
    Route::post('/pertumbuhan/{id}/approve',[PertumbuhanController::class, 'approve']);

    // PELAYANAN ANAK
    Route::get('/pelayanan-anak', [PelayananAnakController::class, 'index']);
    Route::get('/pelayanan-anak/{id}', [PelayananAnakController::class, 'show']);
    Route::get('/pelayanan-anak/create/{id}', [PelayananAnakController::class, 'create']);
    Route::post('/pelayanan-anak/store', [PelayananAnakController::class, 'store']);
    
    // KEHAMILAN
    Route::get('/kehamilan', [KehamilanController::class, 'index'])->name ('kehamilan.index');
    Route::get('/kehamilan/create', [KehamilanController::class, 'create']);
    Route::post('/kehamilan/store', [KehamilanController::class, 'store']);
    Route::delete('/kehamilan/{id}', [KehamilanController::class, 'destroy'])->name('kehamilan.destroy');
    Route::get('/kehamilan/{id}', [KehamilanController::class, 'show']);
    Route::post('/kehamilan/{id}/selesai',[KehamilanController::class, 'selesai']);
    Route::get('/kehamilan/{id}/pemeriksaan/create',[PemeriksaanKehamilanController::class, 'create']);
    Route::post('/kehamilan/{id}/pemeriksaan/store',[PemeriksaanKehamilanController::class, 'store']);
});

Route::middleware(['auth', 'role:admin|kader'])->group(function () {

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/penimbangan', [LaporanController::class, 'penimbangan'])->name('laporan.penimbangan');
    Route::get('/laporan/penimbangan/pdf',[LaporanController::class, 'penimbanganPdf'])->name('laporan.penimbangan.pdf');
    Route::get('/laporan/imunisasi/pdf',[LaporanController::class, 'imunisasiPdf'])->name('laporan.imunisasi.pdf');
    Route::get('/laporan/kehamilan/pdf',[LaporanController::class, 'kehamilanPdf'])->name('laporan.kehamilan.pdf');
    Route::post('/laporan/statistik/pdf',[LaporanController::class, 'statistikPdf'])->name('laporan.statistik.pdf');
    Route::get('/laporan/statistik', [LaporanController::class,'statistik'])->name('laporan.statistik');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::post('/save-token', function (Request $request) {

    /** @var \App\Models\User|null $user */
    $user = auth::user();

    if ($user && $user->fcm_token !== $request->token) {
        $user->update([
            'fcm_token' => $request->token
        ]);
    }

    return response()->json([
        'success' => true
    ]);

})->middleware('auth');
require __DIR__.'/auth.php';