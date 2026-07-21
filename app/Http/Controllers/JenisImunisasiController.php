<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisImunisasi;

class JenisImunisasiController extends Controller
{
    public function index()
    {
    $data = JenisImunisasi::oldest()->get();

    return view('jenis-imunisasi.index', compact('data'));
    }

    public function create()
    {
        return view('jenis-imunisasi.create');
    }

    public function store(Request $request)
    {
    $request->validate([
        'nama_imunisasi' => 'required',
        'umur_min' => 'nullable|integer|min:0',
        'umur_max' => 'nullable|integer|min:0|gte:umur_min',
        'usia_rekomendasi_min' => 'required',
        'usia_rekomendasi_max' =>'required',
        'usia_baduta_min' => 'required',
        'usia_baduta_max' =>'required',
        'usia_kejar_min' => 'required',
        'usia_kejar_max' => 'required',
        'deskripsi' => 'nullable',
    ]);

    JenisImunisasi::create([
    'nama_imunisasi' => $request->nama_imunisasi,

    'umur_min' => $request->umur_min,
    'umur_max' => $request->umur_max,

    'usia_rekomendasi_min' => $request->usia_rekomendasi_min,
    'usia_rekomendasi_max' => $request->usia_rekomendasi_max,

    'usia_baduta_min' => $request->usia_baduta_min,
    'usia_baduta_max' => $request->usia_baduta_max,

    'usia_kejar_min' => $request->usia_kejar_min,
    'usia_kejar_max' => $request->usia_kejar_max,

    'aktif' => true,
    ]);

    return redirect('/jenis-imunisasi')
        ->with('success', 'Jenis imunisasi berhasil ditambahkan');
    }

    public function show(string $id)
    {
    return redirect('/jenis-imunisasi');
    }

    public function edit(string $id)
    {   
    $data = JenisImunisasi::findOrFail($id);

    return view(
        'jenis-imunisasi.edit',
        compact('data')
    );
    }

    public function update(Request $request, string $id)
    {
    $request->validate([
    'nama_imunisasi' => 'required',
    'umur_min' => 'nullable|integer|min:0',
    'umur_max' => 'nullable|integer|min:0|gte:umur_min',
    'usia_rekomendasi_min' => 'nullable|integer|min:0',
    'usia_rekomendasi_max' =>'nullable|integer|min:0',
    'usia_baduta_min' => 'nullable|integer|min:0',
    'usia_baduta_max' => 'nullable|integer|min:0',
    'usia_kejar_min' => 'nullable|integer|min:0',
    'usia_kejar_max' => 'nullable|integer|min:0',
    'deskripsi' => 'nullable',
]);
    $data = JenisImunisasi::findOrFail($id);

    $data->update([
    'nama_imunisasi' => $request->nama_imunisasi,
    'umur_min' => $request->umur_min,
    'umur_max' => $request->umur_max,
    'usia_rekomendasi_min' => $request->usia_rekomendasi_min,
    'usia_rekomendasi_max' => $request->usia_rekomendasi_max,
    'usia_baduta_min' => $request->usia_baduta_min,
    'usia_baduta_max' => $request->usia_baduta_max,
    'usia_kejar_min' => $request->usia_kejar_min,
    'usia_kejar_max' => $request->usia_kejar_max,
    'deskripsi' => $request->deskripsi,
]);

    return redirect('/jenis-imunisasi')
        ->with('success', 'Jenis imunisasi berhasil diperbarui');
    }

    public function destroy(string $id)
    {
    $data = JenisImunisasi::findOrFail($id);

    $data->delete();

    return back()->with(
        'success',
        'Jenis imunisasi berhasil dihapus'
    );
    }
}
