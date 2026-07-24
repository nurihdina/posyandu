@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    {{-- Judul --}}
    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Rekapan Posyandu
        </h1>

        <p class="text-gray-500 mt-1">
            Ringkasan data pelayanan Posyandu dan laporan administrasi.
        </p>
    </div>

    {{-- ===================== CARD STATISTIK ===================== --}}

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        {{-- Balita --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">

            <div class="flex justify-between">

                <div>
                    <p class="text-gray-500 text-sm">
                        Total Balita
                    </p>

                    <h2 class="text-4xl font-bold mt-3">
                        {{ $totalAnak }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center">
                    <i class="bi bi-people text-blue-600 text-3xl"></i>
                </div>

            </div>

        </div>

        {{-- Ibu Hamil --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">

            <div class="flex justify-between">

                <div>
                    <p class="text-gray-500 text-sm">
                        Total Ibu Hamil
                    </p>

                    <h2 class="text-4xl font-bold mt-3">
                        {{ $totalIbuHamil }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-xl bg-pink-100 flex items-center justify-center">
                    <i class="bi bi-person-heart text-pink-500 text-3xl"></i>
                </div>

            </div>

        </div>

        {{-- Penimbangan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">

            <div class="flex justify-between">

                <div>
                    <p class="text-gray-500 text-sm">
                        Total Penimbangan
                    </p>

                    <h2 class="text-4xl font-bold mt-3">
                        {{ $totalPertumbuhan }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center">
                    <i class="bi bi-clipboard2-pulse text-green-600 text-3xl"></i>
                </div>

            </div>

        </div>

        {{-- Jadwal --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">

            <div class="flex justify-between">

                <div>
                    <p class="text-gray-500 text-sm">
                        Jadwal Imunisasi
                    </p>

                    <h2 class="text-4xl font-bold mt-3">
                        {{ $totalImunisasi }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-xl bg-red-100 flex items-center justify-center">
                    <i class="bi bi-calendar-check text-red-600 text-3xl"></i>
                </div>

            </div>

        </div>

    </div>

    {{-- ===================== LAPORAN ===================== --}}

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

        <div class="border-b p-6">

            <h2 class="text-2xl font-bold">
                Laporan Posyandu
            </h2>

            <p class="text-gray-500 mt-1">
                Unduh laporan pelayanan Posyandu dalam format PDF.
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
                    Cetak statistik keseluruhan pelayanan Posyandu.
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