@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Dashboard Admin
</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-xl shadow">
        <p>Total User</p>
        <h2 class="text-3xl font-bold">
            {{ $totalUser }}
        </h2>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <p>Total Kader</p>
        <h2 class="text-3xl font-bold">
            {{ $totalKader }}
        </h2>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <p>Total Orang Tua</p>
        <h2 class="text-3xl font-bold">
            {{ $totalOrtu }}
        </h2>
    </div>

</div>

@endsection