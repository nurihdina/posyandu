@extends('layouts.kader')

@section('title', 'Tambah Anak')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="mb-8">
        <div class="flex items-center gap-3">
            <i class="bi bi-person-plus-fill text-blue-500 text-2xl"></i>

            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Tambah Data Anak
                </h1>

                <p class="text-sm text-gray-500">
                    Lengkapi data identitas anak Posyandu
                </p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 text-green-600 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">

        <form action="{{ route('pendaftaran.store') }}"
              method="POST"
              class="space-y-6">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Nama -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Nama Anak
                    </label>

                    <input type="text"
                           name="nama"
                           value="{{ old('nama') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                    @error('nama')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- NIK -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        NIK Anak
                    </label>

                    <input type="text"
                           name="nik_anak"
                           value="{{ old('nik_anak') }}"
                           maxlength="16"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">

                    @error('nik_anak')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- KK -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        No. KK
                    </label>

                    <input type="text"
                           name="no_kk"
                           value="{{ old('no_kk') }}"
                           maxlength="16"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">

                    @error('no_kk')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Tanggal Lahir -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Tanggal Lahir
                    </label>

                    <input type="date"
                           name="tanggal_lahir"
                           value="{{ old('tanggal_lahir') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">

                    @error('tanggal_lahir')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Jenis Kelamin
                    </label>

                    <select name="jenis_kelamin"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl">

                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>

                    </select>

                    @error('jenis_kelamin')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- BB -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        BB Lahir (kg)
                    </label>

                    <input type="number"
                           step="0.01"
                           name="bb_lahir"
                           value="{{ old('bb_lahir') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">

                    @error('bb_lahir')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- PB -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        TB Lahir (cm)
                    </label>

                    <input type="number"
                           step="0.01"
                           name="pb_lahir"
                           value="{{ old('pb_lahir') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">

                    @error('tb_lahir')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Orang Tua -->
                @if(auth()->user()->role == 'kader')
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Orang Tua
                    </label>

                    <select name="orang_tua_id"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl"
                            required>

                        <option value="">
                            -- Pilih Orang Tua --
                        </option>

                        @foreach($orangTua as $ot)
                            <option value="{{ $ot->id }}">
                                {{ $ot->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('orang_tua_id')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                @endif

            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-6 border-t">

                <a href="/anak"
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