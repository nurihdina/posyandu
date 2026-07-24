@extends('layouts.kader')

@section('content')

<div class="space-y-8">

    {{-- Header --}}
    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Laporan Posyandu
        </h1>

        <p class="text-gray-500 mt-1">
            Unduh laporan pelayanan Posyandu dalam format PDF.
        </p>
    </div>

    {{-- Card Laporan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

        <div class="border-b px-6 py-5">

            <h2 class="text-2xl font-bold">
                Daftar Laporan
            </h2>

            <p class="text-gray-500 mt-1">
                Pilih laporan yang ingin dicetak.
            </p>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 p-6">

            {{-- Penimbangan --}}
            <a href="{{ route('laporan.penimbangan.pdf') }}"
               class="rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition p-6 group">

                <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center mb-5">
                    <i class="bi bi-bar-chart-line-fill text-blue-600 text-3xl"></i>
                </div>

                <h3 class="font-bold text-xl">
                    Laporan Penimbangan
                </h3>

                <p class="text-gray-500 mt-2">
                    Cetak seluruh data penimbangan balita.
                </p>

                <button
                    class="mt-6 bg-blue-500 group-hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                    <i class="bi bi-download me-1"></i>
                    Unduh PDF
                </button>

            </a>

            {{-- Imunisasi --}}
            <a href="{{ route('laporan.imunisasi.pdf') }}"
               class="rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition p-6 group">

                <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center mb-5">
                    <i class="bi bi-shield-check text-green-600 text-3xl"></i>
                </div>

                <h3 class="font-bold text-xl">
                    Laporan Imunisasi
                </h3>

                <p class="text-gray-500 mt-2">
                    Cetak seluruh jadwal imunisasi balita.
                </p>

                <button
                    class="mt-6 bg-green-500 group-hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                    <i class="bi bi-download me-1"></i>
                    Unduh PDF
                </button>

            </a>

            {{-- Kehamilan --}}
            <a href="{{ route('laporan.kehamilan.pdf') }}"
               class="rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition p-6 group">

                <div class="w-16 h-16 rounded-2xl bg-pink-100 flex items-center justify-center mb-5">
                    <i class="bi bi-heart-pulse-fill text-pink-600 text-3xl"></i>
                </div>

                <h3 class="font-bold text-xl">
                    Laporan Kehamilan
                </h3>

                <p class="text-gray-500 mt-2">
                    Cetak seluruh data pemeriksaan ibu hamil.
                </p>

                <button
                    class="mt-6 bg-pink-500 group-hover:bg-pink-600 text-white px-4 py-2 rounded-lg">
                    <i class="bi bi-download me-1"></i>
                    Unduh PDF
                </button>

            </a>

            {{-- Statistik --}}
            <a href="{{ route('laporan.statistik.pdf') }}"
               class="rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition p-6 group">

                <div class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center mb-5">
                    <i class="bi bi-graph-up-arrow text-purple-600 text-3xl"></i>
                </div>

                <h3 class="font-bold text-xl">
                    Statistik Posyandu
                </h3>

                <p class="text-gray-500 mt-2">
                    Cetak statistik keseluruhan Posyandu.
                </p>

                <button
                    class="mt-6 bg-purple-500 group-hover:bg-purple-600 text-white px-4 py-2 rounded-lg">
                    <i class="bi bi-download me-1"></i>
                    Unduh PDF
                </button>
            </a>
        </div>

    </div>

</div>

@endsection