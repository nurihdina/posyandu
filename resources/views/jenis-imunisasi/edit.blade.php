@extends('layouts.kader')

@section('title', 'Edit Jenis Imunisasi')

@section('content')

<div class="p-6 max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="mb-8">
        <div class="flex items-center gap-2">
            <i class="bi bi-pencil-square text-blue-500 text-2xl"></i>
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Jenis Imunisasi
            </h1>
        </div>

        <p class="text-gray-500 text-sm mt-1">
            Perbarui data jenis imunisasi yang tersedia.
        </p>
    </div>

    <!-- ERROR -->
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-600 p-4 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jenis-imunisasi.update', $data->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Nama Imunisasi -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Imunisasi
                </label>

                <input type="text"
                       name="nama_imunisasi"
                       value="{{ old('nama_imunisasi', $data->nama_imunisasi) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       required>
            </div>

            <!-- Umur Minimum -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Umur Minimum (bulan)
                </label>

                <input type="number"
                       name="umur_min"
                       min="0"
                       value="{{ old('umur_min', $data->umur_min) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Umur Maksimum -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Umur Maksimum (bulan)
                </label>

                <input type="number"
                       name="umur_max"
                       min="0"
                       value="{{ old('umur_max', $data->umur_max) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Usia Rekomendasi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Usia Rekomendasi Min (bulan)
                </label>

                <input type="number"
                    name="usia_rekomendasi_min"
                    min="0"
                    value="{{ old('usia_rekomendasi_min', $data->usia_rekomendasi_min) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Usia Rekomendasi Max (bulan)
                </label>

                <input type="number"
                    name="usia_rekomendasi_max"
                    min="0"
                    value="{{ old('usia_rekomendasi_max', $data->usia_rekomendasi_max) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Usia Baduta Min (bulan)
                </label>

                <input type="number"
                    name="usia_baduta_min"
                    min="0"
                    value="{{ old('usia_baduta_min', $data->usia_baduta_min) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Usia Baduta Max (bulan)
                </label>

                <input type="number"
                    name="usia_baduta_max"
                    min="0"
                    value="{{ old('usia_baduta_max', $data->usia_baduta_max) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Usia Kejar Min (bulan)
                </label>

                <input type="number"
                    name="usia_kejar_min"
                    min="0"
                    value="{{ old('usia_kejar_min', $data->usia_kejar_min) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Usia Kejar (bulan)
                </label>

                <input type="number"
                    name="usia_kejar_max"
                    min="0"
                    value="{{ old('usia_kejar_max', $data->usia_kejar_max) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-3 mt-8 border-t pt-6">

            <a href="{{ route('jenis-imunisasi.index') }}"
               class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                Kembali
            </a>

            <button type="submit"
                    class="px-6 py-2.5 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600 transition">
                Update
            </button>

        </div>

    </form>

</div>

@endsection