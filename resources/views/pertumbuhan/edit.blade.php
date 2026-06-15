@extends('layouts.kader')

@section('title', 'Edit Pertumbuhan Anak')

@section('content')

<div class="p-6 max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="mb-8">
        <div class="flex items-center gap-2">
            <i class="bi bi-graph-up-arrow text-blue-500 text-2xl"></i>
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Pertumbuhan Anak
            </h1>
        </div>

        <p class="text-gray-500 text-sm mt-1">
            Perbarui data pertumbuhan anak.
        </p>
    </div>

    <form action="/pertumbuhan/{{ $data->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Anak -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Pilih Anak
                </label>

                <select name="anak_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    @foreach($anak as $a)
                        <option value="{{ $a->id }}"
                            {{ $data->anak_id == $a->id ? 'selected' : '' }}>
                            {{ $a->nama }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- Berat Badan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Berat Badan (kg)
                </label>

                <input type="number"
                       step="0.1"
                       name="berat_badan"
                       value="{{ old('berat_badan', $data->berat_badan) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Tinggi Badan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tinggi Badan (cm)
                </label>

                <input type="number"
                       step="0.1"
                       name="tinggi_badan"
                       value="{{ old('tinggi_badan', $data->tinggi_badan) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Lingkar Kepala -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Lingkar Kepala (cm)
                </label>

                <input type="number"
                       step="0.1"
                       name="lingkar_kepala"
                       value="{{ old('lingkar_kepala', $data->lingkar_kepala) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Tanggal Pemeriksaan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Pemeriksaan
                </label>

                <input type="date"
                       name="tanggal"
                       value="{{ old('tanggal', $data->tanggal) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-3 mt-8 border-t pt-6">

            <a href="/pertumbuhan"
               class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                Kembali
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition shadow">
                Update
            </button>

        </div>

    </form>

</div>

@endsection