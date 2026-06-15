<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anak;
use Illuminate\Support\Facades\Auth;

class AnakController extends Controller
{

public function index(Request $request)
{
    $query = Anak::with('orangTua');

    // 🔍 SEARCH
    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('nama', 'like', '%' . $request->search . '%')
              ->orWhereHas('orangTua', function ($q2) use ($request) {
                  $q2->where('name', 'like', '%' . $request->search . '%');
              });
        });
    }

    $anak = $query->latest()->paginate(5)->withQueryString();

    return view('anak.index', compact('anak'));
}

public function indexOrtu()
{
    $anak = Anak::where('orang_tua_id', auth::id())->get();

    return view('orangtua.index', compact('anak'));
}

public function create()
    {
        $orangTua = \App\Models\User::where('role', 'orang_tua')->get();
        return view('anak.create', compact('orangTua'));
    }

public function createOrtu()
{
    return view('orangtua.create');
}

public function store(Request $request)
    {
        $request->validate([
        'nama' => 'required',
        'nik_anak' => 'nullable|digits:16|unique:anak,nik_anak',
        'no_kk' => 'nullable|digits:16',
        'tanggal_lahir' => 'required|date',
        'bb_lahir' => 'nullable|numeric',
        'tb_lahir' => 'nullable|numeric',
        'jenis_kelamin' => 'nullable|numeric',
        'orang_tua_id' => 'nullable|numeric',
    ]);

        $orangTuaId = Auth::user()->role == 'orang_tua'
            ? Auth::id()
            : $request->orang_tua_id;

        Anak::create([
            'nama' => $request->nama,
            'nik_anak' => $request->nik_anak,
            'no_kk' => $request->no_kk,
            'tanggal_lahir' => $request->tanggal_lahir,
            'bb_lahir' => $request->bb_lahir,
            'tb_lahir' => $request->pb_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'orang_tua_id' => $orangTuaId
        ]);

        return Auth::user()->role == 'orang_tua'
            ? redirect('/orangtua/anak')
            : redirect('/anak');
    }

public function storeOrtu(Request $request)
{
    $request->validate([
    'nama' => 'required',
    'nik_anak' => 'nullable|digits:16|unique:anak,nik_anak',
    'no_kk' => 'nullable|digits:16',
    'tanggal_lahir' => 'required|date',
    'bb_lahir' => 'nullable|numeric',
    'tb_lahir' => 'nullable|numeric',
    'jenis_kelamin' => 'required',
    ]);

    Anak::create([
    'nama' => $request->nama,
    'nik_anak' => $request->nik_anak,
    'no_kk' => $request->no_kk,
    'tanggal_lahir' => $request->tanggal_lahir,
    'bb_lahir' => $request->bb_lahir,
    'tb_lahir' => $request->pb_lahir,
    'jenis_kelamin' => $request->jenis_kelamin,
    'orang_tua_id' => auth::id()
    ]);

    return redirect()->route('orangtua.anak')->with('success', 'Anak berhasil ditambahkan');
}

    public function destroy($id)
{
    $anak = Anak::findOrFail($id);

    if (Auth::user()->role == 'orang_tua' &&
        $anak->orang_tua_id != Auth::id()) {
        abort(403);
    }
    $anak->delete();
    return redirect('/anak');
}

public function destroyOrtu($id)
{
    $anak = Anak::where('id', $id)
                ->where('orang_tua_id', auth::id())
                ->firstOrFail();

    $anak->delete();

    return redirect()->route('orangtua.anak');
}

public function edit($id)
{
    $anak = Anak::findOrFail($id);

    if (auth::user()->role == 'orang_tua' && $anak->orang_tua_id != auth::id()) {
        abort(403);
    }

    return view('anak.edit', compact('anak'));
}

public function editOrtu($id)
{
     $anak = Anak::findOrFail($id);

    if ($anak->orang_tua_id != auth::id()) {
        abort(403);
    }

    return view('orangtua.edit', compact('anak'));
}

public function update(Request $request, $id)
{
    $anak = Anak::findOrFail($id);

    // ❗ validasi untuk orang tua
    if (auth::user()->role == 'orang_tua') {

        if ($anak->orang_tua_id != auth::id()) {
            abort(403);
        }
    }

    $request->validate([
    'nama' => 'required',
    'nik_anak' => 'nullable|digits:16|unique:anak,nik_anak,' . $id,
    'no_kk' => 'nullable|digits:16',
    'tanggal_lahir' => 'required|date',
    'bb_lahir' => 'nullable|numeric',
    'tb_lahir' => 'nullable|numeric',
    'jenis_kelamin' => 'required',
    ]);

    $anak->update([
    'nama' => $request->nama,
    'nik_anak' => $request->nik_anak,
    'no_kk' => $request->no_kk,
    'tanggal_lahir' => $request->tanggal_lahir,
    'bb_lahir' => $request->bb_lahir,
    'tb_lahir' => $request->pb_lahir,
    'jenis_kelamin' => $request->jenis_kelamin,
    ]);

    return redirect('/anak')->with('success', 'Data berhasil diupdate');
}

public function updateOrtu(Request $request, $id)
{
    $anak = Anak::where('id', $id)
                ->where('orang_tua_id', auth::id())
                ->firstOrFail();

    $anak->update([
        'nama' => $request->nama,
        'nik_anak' => $request->nik_anak,
        'no_kk' => $request->no_kk,
        'tanggal_lahir' => $request->tanggal_lahir,
        'bb_lahir' => $request->bb_lahir,
        'tb_lahir' => $request->pb_lahir,
        'jenis_kelamin' => $request->jenis_kelamin,
    ]);

    return redirect()->route('orangtua.anak')
                     ->with('success', 'Data anak berhasil diupdate');
}

}