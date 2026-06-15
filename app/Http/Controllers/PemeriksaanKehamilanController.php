<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kehamilan;
use App\Models\PemeriksaanKehamilan;

class PemeriksaanKehamilanController extends Controller
{
    public function create($id)
    {
        $kehamilan = Kehamilan::findOrFail($id);

        return view(
            'pemeriksaan_kehamilan.create',
            compact('kehamilan')
        );
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'usia_kehamilan' => 'required|numeric',
            'berat_badan' => 'required|numeric',
            'tekanan_darah' => 'required',
            'keluhan' => 'nullable',
            'catatan' => 'nullable',
        ]);

        PemeriksaanKehamilan::create([
            'kehamilan_id' => $id,
            'tanggal' => $request->tanggal,
            'usia_kehamilan' => $request->usia_kehamilan,
            'berat_badan' => $request->berat_badan,
            'tekanan_darah' => $request->tekanan_darah,
            'keluhan' => $request->keluhan,
            'catatan' => $request->catatan,
            'sumber' => 'Kader',
            'status' => 'Disetujui',
        ]);

        return redirect('/kehamilan/' . $id)
            ->with('success', 'Pemeriksaan berhasil ditambahkan');
    }
}