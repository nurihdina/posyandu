@extends('layouts.ortu')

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
                    Lengkapi data identitas anak untuk pemantauan Posyandu
                </p>
            </div>
        </div>
    </div>

    <!-- ERROR -->
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">

        <form action="{{ route('orangtua.anak.store') }}"
              method="POST"
              class="space-y-6">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Nama Anak -->
                <div class="md:col-span-2">
                    <label class="block text-sm text-gray-500 mb-2">
                        Nama Anak
                    </label>

                    <input type="text"
                           name="nama"
                           value="{{ old('nama') }}"
                           placeholder="Masukkan nama anak"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                    @error('nama')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- NIK Anak -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        NIK Anak
                    </label>

                    <input type="text"
                           name="nik_anak"
                           value="{{ old('nik_anak') }}"
                           maxlength="16"
                           placeholder="16 digit NIK"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">

                    @error('nik_anak')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- No KK -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        No. KK
                    </label>

                    <input type="text"
                           name="no_kk"
                           value="{{ old('no_kk') }}"
                           maxlength="16"
                           placeholder="16 digit nomor KK"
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

                        <option value="">
                            -- Pilih Jenis Kelamin --
                        </option>

                        <option value="Laki-laki"
                            {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </select>

                    @error('jenis_kelamin')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- BB Lahir -->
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

                <!-- PB Lahir -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        PB Lahir (cm)
                    </label>

                    <input type="number"
                           step="0.01"
                           name="pb_lahir"
                           value="{{ old('pb_lahir') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">

                    @error('pb_lahir')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-6 border-t">

                <a href="{{ route('orangtua.anak') }}"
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