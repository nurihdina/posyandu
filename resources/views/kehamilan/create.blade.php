@extends('layouts.kader')

@section('title', 'Tambah Kehamilan')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="mb-8">
        <div class="flex items-center gap-3">
            <i class="bi bi-heart-pulse-fill text-blue-500 text-2xl"></i>

            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Tambah Data Kehamilan
                </h1>

                <p class="text-sm text-gray-500">
                    Lengkapi data ibu hamil Posyandu
                </p>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 text-red-600 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">

        <form action="/kehamilan/store"
              method="POST"
              class="space-y-6">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Orang Tua -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Orang Tua
                    </label>

                    <select name="user_id"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3">

                        <option value="">-- Pilih Orang Tua --</option>

                        @foreach($orangTua as $ot)
                            <option value="{{ $ot->id }}">
                                {{ $ot->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- No JKN -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        No. JKN
                    </label>

                    <input type="text"
                           name="no_jkn"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3">
                </div>

                <!-- NIK -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        NIK
                    </label>

                    <input type="text"
                           name="nik"
                           maxlength="16"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3">
                </div>

                <!-- Tanggal Lahir -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Tanggal Lahir
                    </label>

                    <input type="date"
                           name="tanggal_lahir"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3">
                </div>

                <!-- Golongan Darah -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Golongan Darah
                    </label>

                    <select name="gol_darah"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3">

                        <option value="">-- Pilih Golongan Darah --</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>

                    </select>
                </div>

                <!-- Telepon -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Telepon
                    </label>

                    <input type="text"
                           name="telepon"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3">
                </div>

                <!-- Nama Suami -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Nama Suami
                    </label>

                    <input type="text"
                           name="nama_suami"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3">
                </div>

                <!-- Anak Ke -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Anak Ke-
                    </label>

                    <input type="number"
                           name="anak_ke"
                           min="1"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3">
                </div>

                <!-- HPHT -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        HPHT
                    </label>

                    <input type="date"
                           name="hpht"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3">
                </div>

                <!-- HPL -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        HPL
                    </label>

                    <input type="date"
                           name="hpl"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3">
                </div>

                <!-- Alamat -->
                <div class="md:col-span-2">
                    <label class="block text-sm text-gray-500 mb-2">
                        Alamat
                    </label>

                    <textarea name="alamat"
                              rows="3"
                              class="w-full border border-gray-200 rounded-xl px-4 py-3"></textarea>
                </div>

            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-6 border-t">

                <a href="/kehamilan"
                   class="px-5 py-2 border border-gray-300 rounded-xl text-gray-600 hover:bg-gray-50">
                    Kembali
                </a>

                <button type="submit"
                        class="px-6 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600">
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection