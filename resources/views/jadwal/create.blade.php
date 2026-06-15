@extends('layouts.kader')

@section('title', 'Tambah Jadwal Imunisasi')
@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="mb-8">
        <div class="flex items-center gap-3">
            <i class="bi bi-calendar-plus text-blue-500 text-2xl"></i>

            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Tambah Jadwal Imunisasi
                </h1>

                <p class="text-sm text-gray-500">
                    Atur jadwal imunisasi anak Posyandu
                </p>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-600 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">

        <form action="/jadwal/store"
              method="POST"
              class="space-y-6">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- ANAK -->
                <div class="md:col-span-2">
                    <label class="block text-sm text-gray-500 mb-2">
                        Anak
                    </label>

                    <select
                        name="anak_id"
                        id="anak_id"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                        <option value="">
                            -- Pilih Anak --
                        </option>

                        @foreach($anak as $a)
                            <option
                                value="{{ $a->id }}"
                                data-umur="{{ (int) \Carbon\Carbon::parse($a->tanggal_lahir)->diffInMonths(now()) }}">

                                {{ $a->nama }}
                                ({{ (int) \Carbon\Carbon::parse($a->tanggal_lahir)->diffInMonths(now()) }} bulan)
                                - {{ $a->orangTua->name ?? '-' }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- JENIS IMUNISASI -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Jenis Imunisasi
                    </label>

                    <select
                        name="jenis_imunisasi_id"
                        id="jenis_imunisasi_id"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">

                        <option value="">
                            -- Pilih Imunisasi --
                        </option>

                        @foreach($jenisImunisasi as $j)

                            <option
                                value="{{ $j->id }}"
                                data-min="{{ $j->umur_min }}"
                                data-max="{{ $j->umur_max }}">

                                {{ $j->nama_imunisasi }}
                                ({{ $j->umur_min }} - {{ $j->umur_max }} bulan)

                            </option>

                        @endforeach

                    </select>
                </div>

                <!-- TANGGAL -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Tanggal Imunisasi
                    </label>

                    <input type="date"
                           name="tanggal"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500"
                           required>
                </div>

                <!-- BROADCAST -->
                <div class="md:col-span-2">

                    <label class="flex items-center gap-3 p-4 bg-blue-50 rounded-xl border border-blue-100">

                        <input
                            type="checkbox"
                            name="broadcast"
                            value="1"
                            class="w-4 h-4 text-blue-500">

                        <span class="text-sm text-gray-700">
                            Kirim pengumuman ke semua orang tua
                        </span>

                    </label>

                </div>

            </div>

            <!-- INFO -->
            <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-xl text-sm text-yellow-700">
                Anak yang tampil akan difilter berdasarkan rentang usia imunisasi yang dipilih.
            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-6 border-t">

                <a href="/jadwal"
                   class="px-5 py-2 border border-gray-300 rounded-xl text-gray-600 hover:bg-gray-50">
                    Kembali
                </a>

                <button
                    type="submit"
                    class="px-6 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600">
                    Simpan Jadwal
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
<script>
document.addEventListener('DOMContentLoaded', function () {

    const imunisasi = document.getElementById('jenis_imunisasi_id');
    const anak = document.getElementById('anak_id');

    imunisasi.addEventListener('change', function () {

        const selected =
            imunisasi.options[imunisasi.selectedIndex];

        const min = parseInt(selected.dataset.min);
        const max = parseInt(selected.dataset.max);

        if (isNaN(min) || isNaN(max)) {
            for (let option of anak.options) {
                option.hidden = false;
            }
            return;
        }

        for (let option of anak.options) {

            if (!option.dataset.umur) continue;

            const umur =
                parseInt(option.dataset.umur);

            if (umur >= min && umur <= max) {
                option.hidden = false;
            } else {
                option.hidden = true;
            }
        }

        anak.selectedIndex = 0;

    });

});
</script>