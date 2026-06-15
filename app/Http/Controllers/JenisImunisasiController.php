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
        'deskripsi' => 'nullable',
    ]);

    JenisImunisasi::create([
        'nama_imunisasi' => $request->nama_imunisasi,
        'umur_min' => $request->umur_min,
        'umur_max' => $request->umur_max,
        'deskripsi' => $request->deskripsi,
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
        'deskripsi' => 'nullable',
    ]);

    $data = JenisImunisasi::findOrFail($id);

    $data->update([
        'nama_imunisasi' => $request->nama_imunisasi,
        'umur_min' => $request->umur_min,
        'umur_max' => $request->umur_max,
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
