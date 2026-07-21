@extends('layouts.kader')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow">

    <h2 class="text-lg font-semibold mb-4">
        Tambah Pelayanan Anak
    </h2>

    <form action="/pelayanan-anak/store" method="POST">
        @csrf

        <input type="hidden"
               name="anak_id"
               value="{{ $anak->id }}">

        <div class="mb-4">
            <label>Tanggal</label>
            <input type="date"
                   name="tanggal"
                   class="w-full border p-2 rounded"
                   required>
        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Jenis Pelayanan
            </label>

            <select
                name="jenis_pelayanan"
                class="w-full border border-gray-300 rounded-lg p-3"
                required>

                <option value="">-- Pilih Pelayanan --</option>

                <optgroup label="Imunisasi">
                    @foreach($jenisImunisasi as $imunisasi)
                        <option value="{{ $imunisasi->nama_imunisasi }}">
                            {{ $imunisasi->nama_imunisasi }}
                        </option>
                    @endforeach
                </optgroup>

                <optgroup label="Layanan Lain">
                    <option value="Vitamin A Biru">Vitamin A Biru</option>
                    <option value="Vitamin A Merah">Vitamin A Merah</option>
                    <option value="Penimbangan Berat Badan">Penimbangan Berat Badan</option>
                    <option value="Pengukuran Tinggi Badan">Pengukuran Tinggi Badan</option>
                </optgroup>

            </select>

        </div>
        <div class="mb-4">
            <label>Keterangan</label>

            <textarea name="keterangan"
                      class="w-full border p-2 rounded"></textarea>
        </div>

        <button
            class="bg-blue-500 text-white px-4 py-2 rounded">

            Simpan

        </button>

    </form>

</div>

@endsection