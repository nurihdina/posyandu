@extends('layouts.kader')

@section('title', 'Laporan')

@section('content')

<div class="p-6">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Laporan Posyandu
        </h1>

        <p class="text-gray-500 mt-2">
            Unduh laporan sistem Posyandu dalam format PDF
        </p>
    </div>

    <!-- Card Laporan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Penimbangan -->
        <a href="{{ route('laporan.penimbangan.pdf') }}"
           class="group bg-gradient-to-r from-blue-50 to-white border border-blue-100 rounded-3xl p-6 hover:shadow-xl transition duration-300">

            <div class="flex justify-between items-start">

                <div>
                    <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mb-4">
                        <i class="bi bi-clipboard2-pulse"></i>
                    </div>

                    <h2 class="text-xl font-semibold text-gray-800">
                        Laporan Penimbangan
                    </h2>

                    <p class="text-gray-500 text-sm mt-2">
                        Data pertumbuhan balita berdasarkan hasil penimbangan.
                    </p>
                </div>

                <i class="bi bi-download text-2xl text-blue-500 group-hover:scale-110 transition"></i>

            </div>
        </a>

        <!-- Imunisasi -->
        <a href="{{ route('laporan.imunisasi.pdf') }}"
           class="group bg-gradient-to-r from-green-50 to-white border border-green-100 rounded-3xl p-6 hover:shadow-xl transition duration-300">

            <div class="flex justify-between items-start">

                <div>
                    <div class="w-14 h-14 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center text-2xl mb-4">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h2 class="text-xl font-semibold text-gray-800">
                        Laporan Imunisasi
                    </h2>

                    <p class="text-gray-500 text-sm mt-2">
                        Riwayat jadwal dan pelaksanaan imunisasi anak.
                    </p>
                </div>

                <i class="bi bi-download text-2xl text-green-500 group-hover:scale-110 transition"></i>

            </div>
        </a>

        <!-- Ibu Hamil -->
        <a href="{{ route('laporan.kehamilan.pdf') }}"
           class="group bg-gradient-to-r from-pink-50 to-white border border-pink-100 rounded-3xl p-6 hover:shadow-xl transition duration-300">

            <div class="flex justify-between items-start">

                <div>
                    <div class="w-14 h-14 bg-pink-100 text-pink-600 rounded-2xl flex items-center justify-center text-2xl mb-4">
                        <i class="bi bi-person-heart"></i>
                    </div>

                    <h2 class="text-xl font-semibold text-gray-800">
                        Laporan Ibu Hamil
                    </h2>

                    <p class="text-gray-500 text-sm mt-2">
                        Data pemeriksaan dan status kehamilan ibu.
                    </p>
                </div>

                <i class="bi bi-download text-2xl text-pink-500 group-hover:scale-110 transition"></i>

            </div>
        </a>

        <!-- Statistik -->
        <a href="{{ route('laporan.statistik.pdf') }}"
           class="group bg-gradient-to-r from-purple-50 to-white border border-purple-100 rounded-3xl p-6 hover:shadow-xl transition duration-300">

            <div class="flex justify-between items-start">

                <div>
                    <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center text-2xl mb-4">
                        <i class="bi bi-bar-chart"></i>
                    </div>

                    <h2 class="text-xl font-semibold text-gray-800">
                        Statistik Posyandu
                    </h2>

                    <p class="text-gray-500 text-sm mt-2">
                        Ringkasan data balita, ibu hamil, dan imunisasi.
                    </p>
                </div>

                <i class="bi bi-download text-2xl text-purple-500 group-hover:scale-110 transition"></i>

            </div>
        </a>

    </div>

</div>

@endsection