<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pertumbuhan;
use App\Models\Anak;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


class PertumbuhanController extends Controller{
public function index()
{
    $anak = \App\Models\Anak::withCount('pertumbuhan')->get();
    return view('pertumbuhan.index', compact('anak'));
}

public function ortuIndex()
{
    $anak = Anak::where('orang_tua_id', auth::id())
        ->withCount('pertumbuhan')
        ->get();

    return view('orangtua.pertumbuhan.index', compact('anak'));
}

public function create()
{
    $anak = Anak::with('orangTua')->get();
    return view('pertumbuhan.create', compact('anak'));
}

public function ortuCreate($id)
{
    $anak = Anak::findOrFail($id);

    return view('orangtua.pertumbuhan.create', compact('anak'));
}

public function store(Request $request)
{
    $request->validate([
        'anak_id' => 'required',
        'berat_badan' => 'required|numeric',
        'tinggi_badan' => 'required|numeric',
        'lingkar_kepala' => 'nullable|numeric',
        'tanggal' => 'required|date',
    ]);

    //ambil data sebelumnya
    $last = Pertumbuhan::where('anak_id', $request->anak_id)
        ->latest()
        ->first();

    $delta_bb = $last ? $request->berat_badan - $last->berat_badan : 0;
    $delta_tb = $last ? $request->tinggi_badan - $last->tinggi_badan : 0;
    $delta_lk = $last ? $request->lingkar_kepala - $last->lingkar_kepala : 0;

    $statusGizi = 'Baik';

    if ($request->berat_badan < 7) {
        $statusGizi = 'Gizi Kurang';
    }

    if ($request->tinggi_badan < 70) {
        $statusGizi = 'Risiko Stunting';
    }

    $anak = Anak::findOrFail($request->anak_id);
    $umurBulan = Carbon::parse($anak->tanggal_lahir)->diffInMonths(Carbon::parse($request->tanggal));

    Pertumbuhan::create([
    'tanggal' => $request->tanggal,
    'anak_id' => $request->anak_id,
    'umur_bulan' => $umurBulan,
    'berat_badan' => $request->berat_badan,
    'tinggi_badan' => $request->tinggi_badan,
    'lingkar_kepala' => $request->lingkar_kepala,
    'status_gizi' => $statusGizi,
    'sumber' => 'Kader',
    'status' => 'Disetujui'
]);

    return redirect('/pertumbuhan/anak/' . $request->anak_id)->with([
        'success' => 'Berhasil disimpan',
        'delta_bb' => $delta_bb,
        'delta_tb' => $delta_tb,
        'delta_lk' => $delta_lk,
    ]);
}

public function ortuStore(Request $request)
{
    $request->validate([
        'anak_id' => 'required',
        'tanggal' => 'required',
        'berat_badan' => 'required',
        'tinggi_badan' => 'required',
        'lingkar_kepala' => 'required'
    ]);

    $statusGizi = 'Baik';

    if ($request->berat_badan < 7) {
        $statusGizi = 'Gizi Kurang';
    }

    if ($request->tinggi_badan < 70) {
        $statusGizi = 'Risiko Stunting';
    }

    $anak = Anak::findOrFail($request->anak_id);
    $umurBulan = Carbon::parse($anak->tanggal_lahir)->diffInMonths(Carbon::parse($request->tanggal));

    Pertumbuhan::create([
        'tanggal' => $request->tanggal,
        'anak_id' => $request->anak_id,
        'umur_bulan' => $umurBulan,
        'berat_badan' => $request->berat_badan,
        'tinggi_badan' => $request->tinggi_badan,
        'lingkar_kepala' => $request->lingkar_kepala,
        'status_gizi' => $statusGizi,
        'sumber' => 'Orang Tua',
        'status' => 'Pending'
    ]);

    return redirect('/orangtua/pertumbuhan/' . $request->anak_id)
        ->with('success', 'Data berhasil ditambahkan');
}

public function show($id)
{
    $anak = Anak::with('orangTua')->findOrFail($id);
    $warnaGrafik = $anak->jenis_kelamin == 'Laki-laki'
    ? 'blue'
    : 'pink';

    if ($anak->jenis_kelamin == 'Laki-laki') {

        $standarBb = [
            3.3, 4.5, 5.6, 6.4, 7.0, 7.5,
            7.9, 8.3, 8.6, 8.9, 9.2, 9.4,
            9.6, 9.9, 10.1, 10.3, 10.5, 10.7,
            10.9, 11.1, 11.3, 11.5, 11.8, 12.0
        ];

    } else {

        $standarBb = [
            3.2, 4.2, 5.1, 5.8, 6.4, 6.9,
            7.3, 7.6, 7.9, 8.2, 8.5, 8.7,
            8.9, 9.2, 9.4, 9.6, 9.8, 10.0,
            10.2, 10.4, 10.6, 10.9, 11.1, 11.3
        ];

    }

    $umur = Carbon::parse($anak->tanggal_lahir)
        ->diff(Carbon::now());

    $data = Pertumbuhan::where('anak_id', $id)
        ->orderBy('tanggal', 'asc')
        ->get();

    $umurBulan = $data->pluck('umur_bulan');
    $bb = $data->pluck('berat_badan');
    $tb = $data->pluck('tinggi_badan');

    return view('pertumbuhan.show', compact(
        'anak',
        'data',
        'umur',
        'umurBulan',
        'bb',
        'tb',
        'warnaGrafik',
        'standarBb'
    ));
}

public function ortuShow($id)
{
    $anak = Anak::findOrFail($id);
    $warnaGrafik = $anak->jenis_kelamin == 'Laki-laki'
    ? 'blue'
    : 'pink';

    if ($anak->jenis_kelamin == 'Laki-laki') {

        $standarBb = [
            3.3, 4.5, 5.6, 6.4, 7.0, 7.5,
            7.9, 8.3, 8.6, 8.9, 9.2, 9.4,
            9.6, 9.9, 10.1, 10.3, 10.5, 10.7,
            10.9, 11.1, 11.3, 11.5, 11.8, 12.0
        ];

    } else {

        $standarBb = [
            3.2, 4.2, 5.1, 5.8, 6.4, 6.9,
            7.3, 7.6, 7.9, 8.2, 8.5, 8.7,
            8.9, 9.2, 9.4, 9.6, 9.8, 10.0,
            10.2, 10.4, 10.6, 10.9, 11.1, 11.3
        ];

    }

    $umur = Carbon::parse($anak->tanggal_lahir)
        ->diff(Carbon::now());

    $data = Pertumbuhan::where('anak_id', $id)
        ->orderBy('tanggal', 'asc')
        ->get();

    $umurBulan = $data->pluck('umur_bulan');
    $bb = $data->pluck('berat_badan');
    $tb = $data->pluck('tinggi_badan');

    return view('orangtua.pertumbuhan.show', compact(
        'anak',
        'data',
        'umur',
        'umurBulan',
        'bb',
        'tb',
        'warnaGrafik',
        'standarBb'
    ));
}

public function edit($id)
{
    $data = Pertumbuhan::findOrFail($id);
    $anak = Anak::all();

    return view('pertumbuhan.edit', compact('data', 'anak'));
}

public function update(Request $request, $id)
{
    $data = Pertumbuhan::findOrFail($id);

    $data->update([
        'anak_id' => $request->anak_id,
        'berat_badan' => $request->berat_badan,
        'tinggi_badan' => $request->tinggi_badan,
        'lingkar_kepala' => $request->lingkar_kepala,
        'tanggal' => $request->tanggal,
    ]);

   return redirect('/pertumbuhan/anak/' . $request->anak_id)
    ->with('success', 'Data berhasil diupdate');
}

public function destroy($id)
{
    $data = Pertumbuhan::findOrFail($id);
    $anak_id = $data->anak_id;

    $data->delete();

    return redirect('/pertumbuhan/anak/' . $anak_id)
        ->with('success', 'Data berhasil dihapus');
}

public function approve($id)
{
    $data = Pertumbuhan::findOrFail($id);

    $data->update([
        'status' => 'Disetujui'
    ]);

    return back()->with('success', 'Data berhasil disetujui');
}

}
