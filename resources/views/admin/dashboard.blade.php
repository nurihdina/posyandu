@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Dashboard Admin
</h1>

{{-- Statistik --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-gray-500">Total User</p>
        <h2 class="text-3xl font-bold text-blue-600">{{ $totalUser }}</h2>
    </div>

    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-gray-500">Total Kader</p>
        <h2 class="text-3xl font-bold text-green-600">{{ $totalKader }}</h2>
    </div>

    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-gray-500">Total Orang Tua</p>
        <h2 class="text-3xl font-bold text-purple-600">{{ $totalOrtu }}</h2>
    </div>

    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-gray-500">Total Balita</p>
        <h2 class="text-3xl font-bold text-orange-600">{{ $totalAnak }}</h2>
    </div>

    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-gray-500">Ibu Hamil</p>
        <h2 class="text-3xl font-bold text-pink-600">{{ $totalIbuHamil }}</h2>
    </div>

    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-gray-500">Penimbangan</p>
        <h2 class="text-3xl font-bold text-cyan-600">{{ $totalPertumbuhan }}</h2>
    </div>

    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-gray-500">Jadwal Imunisasi</p>
        <h2 class="text-3xl font-bold text-red-600">{{ $totalImunisasi }}</h2>
    </div>

</div>

{{-- Monitoring --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">

    {{-- Monitoring Jadwal --}}
    <div class="bg-white rounded-xl shadow">

        <div class="p-5 border-b">
            <h2 class="font-bold text-lg">
                Monitoring Jadwal
            </h2>
        </div>

        <div class="p-5 space-y-4">

            <div class="flex justify-between">
                <span>Hari Ini</span>
                <span class="font-bold">{{ $jadwalHariIni }}</span>
            </div>

            <div class="flex justify-between">
                <span>Minggu Ini</span>
                <span class="font-bold">{{ $jadwalMingguIni }}</span>
            </div>

            <div class="flex justify-between">
                <span>Bulan Ini</span>
                <span class="font-bold">{{ $jadwalBulanIni }}</span>
            </div>

        </div>

    </div>

    {{-- Jadwal --}}
    <div class="bg-white rounded-xl shadow">

        <div class="p-5 border-b">
            <h2 class="font-bold text-lg">
                Jadwal Imunisasi Terdekat
            </h2>
        </div>

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr>
                    <th class="text-left p-3">Anak</th>
                    <th>Imunisasi</th>
                    <th>Tanggal</th>
                </tr>

            </thead>

            <tbody>

            @forelse($jadwalTerdekat as $jadwal)

                <tr class="border-b">

                    <td class="p-3">
                        {{ $jadwal->anak->nama }}
                    </td>

                    <td>
                        {{ $jadwal->jenis_imunisasi }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d-m-Y') }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="3" class="text-center p-4">
                        Tidak ada jadwal
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    {{-- Balita Terbaru --}}
    <div class="bg-white rounded-xl shadow">

        <div class="p-5 border-b">
            <h2 class="font-bold text-lg">
                Balita Terbaru
            </h2>
        </div>

        <table class="w-full">

            @foreach($balitaTerbaru as $anak)

            <tr class="border-b">

                <td class="p-3">
                    {{ $anak->nama }}
                </td>

                <td class="text-right pr-4">
                    {{ $anak->created_at->format('d-m-Y') }}
                </td>

            </tr>

            @endforeach

        </table>

    </div>

</div>

@endsection