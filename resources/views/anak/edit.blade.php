@extends('layouts.kader')

@section('title', 'Edit Anak')

@section('content')

<div class="p-6 max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="mb-8">
        <div class="flex items-center gap-2">
            <i class="bi bi-pencil-square text-blue-500 text-2xl"></i>
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Data Anak
            </h1>
        </div>

        <p class="text-gray-500 text-sm mt-1">
            Perbarui data anak yang telah terdaftar.
        </p>
    </div>

    <form action="/anak/{{ $anak->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Nama Anak -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Anak
                </label>

                <input type="text"
                       name="nama"
                       value="{{ old('nama', $anak->nama) }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- NIK Anak -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    NIK Anak
                </label>

                <input type="text"
                       name="nik_anak"
                       value="{{ old('nik_anak', $anak->nik_anak) }}"
                       maxlength="16"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- No KK -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    No. KK
                </label>

                <input type="text"
                       name="no_kk"
                       value="{{ old('no_kk', $anak->no_kk) }}"
                       maxlength="16"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Tanggal Lahir -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Lahir
                </label>

                <input type="date"
                       name="tanggal_lahir"
                       value="{{ old('tanggal_lahir', $anak->tanggal_lahir) }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- BB Lahir -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    BB Lahir (kg)
                </label>

                <input type="number"
                       step="0.01"
                       name="bb_lahir"
                       value="{{ old('bb_lahir', $anak->bb_lahir) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- PB Lahir -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    PB/TB Lahir (cm)
                </label>

                <input type="number"
                       step="0.01"
                       name="pb_lahir"
                       value="{{ old('pb_lahir', $anak->pb_lahir) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Jenis Kelamin -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jenis Kelamin
                </label>

                <select name="jenis_kelamin"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500">

                    <option value="Laki-laki"
                        {{ $anak->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                        {{ $anak->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>

                </select>
            </div>

        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-3 mt-8 border-t pt-6">
        <a href="/anak"
        class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
            Kembali
        </a>
        <button type="submit"
                class="px-6 py-2.5 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
            Update Data
        </button>
    </div>

    </form>

</div>

@endsection