<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\PelayananAnak;
use App\Models\JenisImunisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelayananAnakController extends Controller
{
    public function index()
    {
        $anak = Anak::all();

        return view('pelayanan.index', compact('anak'));
    }

    public function show($id)
    {
        $anak = Anak::findOrFail($id);

        $data = PelayananAnak::where('anak_id', $id)
            ->latest()
            ->get();

        return view('pelayanan.show', compact('anak', 'data'));
    }

    public function create($id)
    {
        $anak = Anak::findOrFail($id);

        $jenisImunisasi = JenisImunisasi::where(
            'aktif',
            true
        )->get();

        return view(
            'pelayanan.create',
            compact('anak', 'jenisImunisasi')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'anak_id' => 'required',
            'tanggal' => 'required',
            'jenis_pelayanan' => 'required',
        ]);

        PelayananAnak::create([
            'anak_id' => $request->anak_id,
            'tanggal' => $request->tanggal,
            'jenis_pelayanan' => $request->jenis_pelayanan,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/pelayanan-anak/' . $request->anak_id)
            ->with('success', 'Data pelayanan berhasil disimpan');
    }

    public function ortuIndex()
    {
        $anak = \App\Models\Anak::where(
            'orang_tua_id',auth::id()
        )->get();

        return view(
            'orangtua.pelayanan.index',
            compact('anak')
        );
    }

    public function ortuShow($id)
    {
        $anak = \App\Models\Anak::findOrFail($id);

        $data = \App\Models\PelayananAnak::where(
            'anak_id',$id
        )->latest()->get();

        return view(
            'orangtua.pelayanan.show', compact('anak', 'data')
        );
    }
}
