@extends('layouts.kader')

@section('title', 'Laporan')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">
        Laporan Posyandu
    </h1>

    <div class="grid md:grid-cols-2 gap-4">

    <a href="{{ route('laporan.penimbangan.pdf') }}"
        class="p-5 bg-white rounded-xl border">

        📄 Laporan Penimbangan
    </a>

    <a href="{{ route('laporan.imunisasi.pdf') }}"
        class="p-5 bg-white rounded-xl border">

        💉 Laporan Imunisasi
    </a>

    <a href="{{ route('laporan.kehamilan.pdf') }}"
        class="p-5 bg-white rounded-xl border">

        🤰 Laporan Ibu Hamil
    </a>

    <a href="{{ route('laporan.statistik.pdf') }}"
        class="p-5 bg-white rounded-xl border">

        📊 Statistik Posyandu
    </a>

</div>
</div>

@endsection