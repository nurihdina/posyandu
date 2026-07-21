<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUser = User::count();
        $totalKader = User::where('role', 'kader')->count();
        $totalOrtu = User::where('role', 'orang_tua')->count();

        return view('admin.dashboard', compact(
            'totalUser',
            'totalKader',
            'totalOrtu'
        ));
    }
}