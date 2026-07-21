@extends('layouts.kader')

@section('title', 'Tambah Jenis Imunisasi')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="mb-8">
        <div class="flex items-center gap-3">
            <i class="bi bi-shield-plus text-blue-500 text-2xl"></i>

            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Tambah Jenis Imunisasi
                </h1>

                <p class="text-sm text-gray-500">
                    Tambahkan jenis imunisasi beserta rentang usia pemberiannya
                </p>
            </div>
        </div>
    </div>

    <!-- ERROR -->
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-600 p-4 rounded-xl">
            <ul class="list-disc ml-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM -->
    <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">

        <form action="{{ route('jenis-imunisasi.store') }}"
              method="POST"
              class="space-y-6">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Nama Imunisasi -->
                <div class="md:col-span-2">
                    <label class="block text-sm text-gray-500 mb-2">
                        Nama Imunisasi
                    </label>

                    <input type="text"
                           name="nama_imunisasi"
                           value="{{ old('nama_imunisasi') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Contoh: Campak-Rubella (MR)"
                           required>

                    @error('nama_imunisasi')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Umur Minimum -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Umur Minimum (bulan)
                    </label>

                    <input type="number"
                           name="umur_min"
                           value="{{ old('umur_min') }}"
                           min="0"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                    @error('umur_min')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Umur Maksimum -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Umur Maksimum (bulan)
                    </label>

                    <input type="number"
                           name="umur_max"
                           value="{{ old('umur_max') }}"
                           min="0"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                    @error('umur_max')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Usia Rekomendasi Min (bulan)
                    </label>

                    <input type="number"
                           name="usia_rekomendasi_min"
                           value="{{ old('usia_rekomendasi_min') }}"
                           min="0"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                    @error('umur_max')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Usia Rekomendasi Max (bulan)
                    </label>

                    <input type="number"
                           name="usia_rekomendasi_max"
                           value="{{ old('usia_rekomendasi_max') }}"
                           min="0"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                    @error('umur_max')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Usia Baduta Min (bulan)
                    </label>

                    <input type="number"
                           name="usia_baduta_min"
                           value="{{ old('usia_baduta_min') }}"
                           min="0"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                    @error('umur_max')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Usia Baduta Max (bulan)
                    </label>

                    <input type="number"
                           name="usia_baduta_max"
                           value="{{ old('usia_baduta_max') }}"
                           min="0"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                    @error('umur_max')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Usia Kejar Min (bulan)
                    </label>

                    <input type="number"
                           name="usia_kejar_min"
                           value="{{ old('usia_kejar_min') }}"
                           min="0"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                    @error('umur_max')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Usia Kejar Max (bulan)
                    </label>

                    <input type="number"
                           name="usia_kejar_max"
                           value="{{ old('usia_kejar_max') }}"
                           min="0"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                    @error('umur_max')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            <!-- KETERANGAN -->
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-sm text-blue-700">
                <i class="bi bi-info-circle me-1"></i>
                Rentang usia digunakan untuk membantu penjadwalan imunisasi dan imunisasi kejar.
            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-6 border-t">

                <a href="{{ route('jenis-imunisasi.index') }}"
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