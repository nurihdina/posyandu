<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalImunisasi;
use App\Models\Anak;
use App\Models\User;
use App\Models\JenisImunisasi;
use App\Models\NotifikasiLog;
use App\Models\PelayananAnak;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Log;

class JadwalController extends Controller
{
    public function create()
    {
    $anak = Anak::with('orangTua')->get();
    $jenisImunisasi = JenisImunisasi::where('aktif', true)->get();

    return view('jadwal.create', compact(
        'anak',
        'jenisImunisasi'
    ));
    }

    public function store(Request $request)
    {
    // VALIDASI
    $request->validate([
        'tanggal' => 'required|date',
    ]);
    
    if ($request->broadcast) {
    $users = User::where('role', 'orang_tua')
        ->whereNotNull('fcm_token')
        ->get();
foreach ($users as $user) {
    $response = $this->kirimNotif(
        $user->fcm_token,
        "Pengumuman Posyandu",
        "Kegiatan Posyandu akan dilaksanakan pada {$request->tanggal}. Mohon hadir sesuai jadwal."
    );

    $status = ($response && $response->successful())
        ? 'success'
        : 'failed';

    $error = ($response && !$response->successful())
        ? $response->body()
        : null;

    $log=NotifikasiLog::create([
        'user_id' => $user->id,
        'judul' => 'Pengumuman Posyandu',
        'pesan' => "Kegiatan Posyandu akan dilaksanakan pada {$request->tanggal}. Mohon hadir sesuai jadwal.",
        'sent_at' => now(),
        'status' => $status,
        'error_message' => $error,
    ]);
    Log::info('LOG TERSIMPAN', [
    'id' => $log->id,
    'judul' => $log->judul,
]);
}
    return redirect('/jadwal')
        ->with('success', 'Pengumuman berhasil dikirim');
}

$request->validate([
    'anak_id' => 'required',
    'jenis_imunisasi_id' => 'required',
    'tanggal' => 'required|date',
]);

    $imunisasi = JenisImunisasi::findOrFail(
        $request->jenis_imunisasi_id
);

// CEK SUDAH IMUNISASI ATAU BELUM
$sudahImunisasi = PelayananAnak::where(
        'anak_id',
        $request->anak_id
    )
    ->whereRaw(
        'LOWER(jenis_pelayanan) = ?',
        [strtolower($imunisasi->nama_imunisasi)]
    )
    ->exists();

if ($sudahImunisasi) {
    return back()
        ->withInput()
        ->with(
            'error',
            'Anak sudah mendapatkan imunisasi ini.'
        );
}

    // CEK DUPLIKAT
    $cek = JadwalImunisasi::where('anak_id', $request->anak_id)
    ->where('jenis_imunisasi_id', $request->jenis_imunisasi_id)
    ->where('tanggal', $request->tanggal)
    ->exists();

    if ($cek) {
        return back()->with('error', 'Jadwal sudah ada!');
    }

    // AMBIL DATA ANAK
    $anak = Anak::findOrFail($request->anak_id);
    $umurBulan = Carbon::parse(
    $anak->tanggal_lahir)->diffInMonths(now());
    $statusKategori = '';
    if (
        $umurBulan >= $imunisasi->usia_rekomendasi_min &&
        $umurBulan <= $imunisasi->usia_rekomendasi_max
    ) {

        $statusKategori = 'Usia Rekomendasi';

    }
    elseif (
        $umurBulan >= $imunisasi->usia_baduta_min &&
        $umurBulan <= $imunisasi->usia_baduta_max
    ) {

        $statusKategori = 'Baduta';

    }
    elseif (
        $umurBulan >= $imunisasi->usia_kejar_min &&
        $umurBulan <= $imunisasi->usia_kejar_max
    ) {

        $statusKategori = 'Imunisasi Kejar';

    }
    else {

        $statusKategori = 'Lewat Batas';

    }

    $jadwal = JadwalImunisasi::create([

    'anak_id' => $request->anak_id,

    'jenis_imunisasi_id' => $imunisasi->id,

    'jenis_imunisasi' => $imunisasi->nama_imunisasi,

    'tanggal' => $request->tanggal,

    'kategori_imunisasi' => $statusKategori,

    'status_kehadiran' => 'Menunggu',

    'alasan' => null,

    ]);

    $user = User::find($anak->orang_tua_id);
    if ($user && $user->fcm_token) {

           $response = $this->kirimNotif(
            $user->fcm_token,
            "Pengingat Imunisasi",
            "{$anak->nama} dijadwalkan imunisasi {$imunisasi->nama_imunisasi} pada {$request->tanggal}"
        );

        $status = 'failed';
        $error = null;

        if ($response && $response->successful()) {
            $status = 'success';
        } else {
            $error = $response
                ? $response->body()
                : 'Tidak ada response dari Firebase';
        }

        NotifikasiLog::create([
            'user_id' => $user->id,
            'judul' => 'Jadwal Imunisasi',
            'pesan' => "Jadwal {$imunisasi->nama_imunisasi} untuk {$anak->nama} pada {$request->tanggal}",
            'sent_at' => now(),
            'status' => $status,
            'error_message' => $error
        ]);
    }
    return redirect('/jadwal')->with('success', 'Jadwal berhasil ditambahkan'); 
}

    public function kirimNotif($token, $title, $body)
{
    $jsonKey = json_decode(file_get_contents(storage_path('app/firebase.json')), true);

    $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];

    $credentials = new ServiceAccountCredentials($scopes, $jsonKey);

    $tokenData = $credentials->fetchAuthToken();

    if (!isset($tokenData['access_token'])) {
        Log::error('TOKEN ERROR', $tokenData);
        return null;
    }

    $accessToken = $tokenData['access_token'];
    $projectId = $jsonKey['project_id'];

    return Http::withToken($accessToken)
        ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
            "message" => [
                "token" => $token,
                "data" => [ 
                    "title" => $title,
                    "body" => $body,
                    "id" => uniqid()
                ]
            ]
        ]);
        
    }
    public function kirimNotifMassal($tokens, $title, $body)
{
    $jsonKey = json_decode(file_get_contents(storage_path('app/firebase.json')), true);

    $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];

    $credentials = new \Google\Auth\Credentials\ServiceAccountCredentials($scopes, $jsonKey);

    $tokenData = $credentials->fetchAuthToken();

    if (!isset($tokenData['access_token'])) {
        Log::error('TOKEN ERROR', $tokenData);
        return null;
    }

    $accessToken = $tokenData['access_token'];
    $projectId = $jsonKey['project_id'];

    foreach ($tokens as $token) {
        Http::withToken($accessToken)
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", [
                "message" => [
                    "token" => $token,
                    "data" => [
                    "title" => $title,
                    "body" => $body,
                    "id" => uniqid()
                ]
                ]
            ]);
    }
}

    public function indexOrangtua()
    {
        $jadwal = JadwalImunisasi::with('anak.orangTua')
            ->whereHas('anak', function ($query) {
                $query->where('orang_tua_id', auth::id());
            })
            ->get();

        return view('orangtua.jadwal', compact('jadwal'));
    }

    public function index(Request $request)
    {
        $query = JadwalImunisasi::with('anak.orangTua');

        // SEARCH
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('jenis_imunisasi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('anak', function ($q2) use ($request) {
                      $q2->where('nama', 'like', '%' . $request->search . '%');
                  });
            });
        }

        // FILTER ANAK
        if ($request->anak_id) {
            $query->where('anak_id', $request->anak_id);
        }

        $jadwal = $query->latest()->paginate(5)->withQueryString();
        $anak = Anak::all();

        return view('jadwal.index', compact('jadwal', 'anak'));
    }

    public function edit($id)
    {
        $jadwal = JadwalImunisasi::findOrFail($id);
        $anak = Anak::with('orangTua')->get();

        return view('jadwal.edit', compact('jadwal', 'anak'));
    }

    public function update(Request $request, $id)
    {
        // VALIDASI
        $request->validate([
            'anak_id' => 'required',
            'jenis_imunisasi' => 'required',
            'tanggal' => 'required|date',
        ]);

        $jenisImunisasi = $request->jenis_imunisasi;
        if ($jenisImunisasi == 'lainnya') {

            if (!$request->jenis_imunisasi_lain) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'jenis_imunisasi_lain' => 'Jenis imunisasi lain wajib diisi'
                    ]);
            }

            $jenisImunisasi = $request->jenis_imunisasi_lain;
        }

        // CEK DUPLIKAT
        $cek = JadwalImunisasi::where('anak_id', $request->anak_id)
            ->where('jenis_imunisasi', $jenisImunisasi)
            ->where('tanggal', $request->tanggal)
            ->where('id', '!=', $id)
            ->exists();

        if ($cek) {
            return back()->with('error', 'Jadwal sudah ada!');
        }

        $jadwal = JadwalImunisasi::findOrFail($id);

        $jadwal->update([
            'anak_id' => $request->anak_id,
            'jenis_imunisasi' => $jenisImunisasi,
            'tanggal' => $request->tanggal,
        ]);

        return redirect('/jadwal')->with('success', 'Jadwal berhasil diupdate');
    }

    public function destroy($id)
    {
        $jadwal = JadwalImunisasi::findOrFail($id);
        $jadwal->delete();

        return redirect('/jadwal')->with('success', 'Jadwal berhasil dihapus');
    }

    public function feedback(Request $request, $id)
{
    $request->validate([
        'status_kehadiran' => 'required',
        'alasan' => 'nullable'
    ]);

    $jadwal = JadwalImunisasi::findOrFail($id);

    $jadwal->update([
        'status_kehadiran' => $request->status_kehadiran,
        'alasan' => $request->alasan
    ]);

    return back()->with(
        'success',
        'Feedback berhasil dikirim'
    );
}
}