<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect()
                ->route('users.index')
                ->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view(
            'admin.users.edit',
            compact('user')
        );
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'role' => 'required'
        ]);

        $user->update([
            'role' => $request->role
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Role berhasil diubah');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        // Admin tidak boleh menghapus dirinya sendiri
        if($user->id == Auth::id()){
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        $user->delete();

        return back()->with(
            'success',
            'Pengguna berhasil dihapus.'
        );
    }
}
