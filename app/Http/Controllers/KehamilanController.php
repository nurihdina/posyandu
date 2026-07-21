<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kehamilan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class KehamilanController extends Controller
{
    // =========================
    // KADER
    // =========================

    public function index()
    {
        $data = Kehamilan::with('user')->latest()->get();

        return view('kehamilan.index', compact('data'));
    }

    public function show($id)
    {
        $kehamilan = Kehamilan::with([
            'user',
            'pemeriksaan'
        ])->findOrFail($id);

        return view('kehamilan.show', compact('kehamilan'));
    }

    public function create()
    {
        $orangTua = User::where('role', 'orang_tua')->get();

        return view('kehamilan.create', compact('orangTua'));
    }

   public function destroy($id)
    {
        $kehamilan = Kehamilan::findOrFail($id);

        $kehamilan->delete();

        return redirect()
                ->route('kehamilan.index')
                ->with(
                    'success',
                    'Data ibu hamil berhasil dihapus.'
                );
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'no_jkn' => 'nullable',
            'nik' => 'nullable',
            'tanggal_lahir' => 'nullable',
            'gol_darah' => 'nullable',
            'alamat' => 'nullable',
            'telepon' => 'nullable',
            'nama_suami' => 'nullable',
            'anak_ke' => 'nullable',
            'hpht' => 'nullable|date',
            'hpl' => 'nullable|date',
        ]);

        $aktif = Kehamilan::where('user_id', $request->user_id)
        ->where('status', 'Aktif')
        ->exists();

    if ($aktif) {
        return back()
            ->withInput()
            ->with('error', 'Orang tua ini masih memiliki kehamilan aktif.');
    }


        Kehamilan::create([
            'user_id' => $request->user_id,
            'no_jkn' =>  $request->no_jkn,
            'nik' => $request->nik,
            'tanggal_lahir' =>$request->tanggal_lahir,
            'gol_darah' => $request->gol_darah,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'nama_suami' => $request->nama_suami,
            'anak_ke' => $request->anak_ke,
            'hpht' => $request->hpht,
            'hpl' => $request->hpl,
            'status' => 'Aktif',
        ]);

        return redirect('/kehamilan')
            ->with('success', 'Data kehamilan berhasil ditambahkan');
    }

    // =========================
    // ORANG TUA
    // =========================

    public function ortuIndex()
    {
    $kehamilan = Kehamilan::where('user_id', auth::id())
        ->where('status', 'Aktif')
        ->with('pemeriksaan')
        ->first();

    return view('orangtua.kehamilan.index', compact('kehamilan'));
    }

    public function ortuCreate()
    {
        return view('orangtua.kehamilan.create');
    }

    public function ortuStore(Request $request)
    {
        $request->validate([
            'no_jkn' => 'nullable',
            'nik' => 'nullable',
            'tanggal_lahir' => 'nullable',
            'gol_darah' => 'nullable',
            'alamat' => 'nullable',
            'telepon' => 'nullable',
            'nama_suami' => 'nullable',
            'anak_ke' => 'nullable',
            'hpht' => 'nullable|date',
            'hpl' => 'nullable|date',
        ]);

        $aktif = Kehamilan::where('user_id', auth::id())
            ->where('status', 'Aktif')
            ->exists();

        if ($aktif) {
            return back()
                ->withInput()
                ->with('error', 'Anda masih memiliki kehamilan aktif.');
        }

        Kehamilan::create([
            'user_id' => auth::id(),
            'no_jkn' =>  $request->no_jkn,
            'nik' => $request->nik,
            'tanggal_lahir' =>$request->tanggal_lahir,
            'gol_darah' => $request->gol_darah,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'nama_suami' => $request->nama_suami,
            'anak_ke' => $request->anak_ke,
            'hpht' => $request->hpht,
            'hpl' => $request->hpl,
            'status' => 'Aktif',
        ]);

        return redirect('/orangtua/kehamilan')
            ->with('success', 'Data kehamilan berhasil ditambahkan');
    }

    public function selesai($id)
{
    $kehamilan = Kehamilan::findOrFail($id);

    $kehamilan->update([
        'status' => 'Selesai'
    ]);

    return redirect('/kehamilan/' . $id)
        ->with('success', 'Status kehamilan berhasil diselesaikan');
}
}