@extends('layouts.kader')

@section('title', 'Pemeriksaan Kehamilan')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl border p-6">

        <h1 class="text-xl font-semibold mb-6">
            Tambah Pemeriksaan Kehamilan
        </h1>

        <form action="/kehamilan/{{ $kehamilan->id }}/pemeriksaan/store"
              method="POST">

            @csrf

            <div class="grid md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2 text-sm">
                        Tanggal Pemeriksaan
                    </label>

                    <input type="date"
                           name="tanggal"
                           class="w-full border rounded-xl px-4 py-2"
                           required>
                </div>

                <div>
                    <label class="block mb-2 text-sm">
                        Usia Kehamilan (minggu)
                    </label>

                    <input type="number"
                           name="usia_kehamilan"
                           class="w-full border rounded-xl px-4 py-2"
                           required>
                </div>

                <div>
                    <label class="block mb-2 text-sm">
                        Berat Badan (kg)
                    </label>

                    <input type="number"
                           step="0.1"
                           name="berat_badan"
                           class="w-full border rounded-xl px-4 py-2"
                           required>
                </div>

                <div>
                    <label class="block mb-2 text-sm">
                        Tekanan Darah
                    </label>

                    <input type="text"
                           name="tekanan_darah"
                           placeholder="120/80"
                           class="w-full border rounded-xl px-4 py-2"
                           required>
                </div>

            </div>

            <div class="mt-4">

                <label class="block mb-2 text-sm">
                    Keluhan
                </label>

                <textarea
                    name="keluhan"
                    rows="3"
                    class="w-full border rounded-xl px-4 py-2"></textarea>

            </div>

            <div class="mt-4">

                <label class="block mb-2 text-sm">
                    Catatan
                </label>

                <textarea
                    name="catatan"
                    rows="3"
                    class="w-full border rounded-xl px-4 py-2"></textarea>

            </div>

            <div class="mt-6 flex gap-3">

                <a href="/kehamilan/{{ $kehamilan->id }}"
                   class="px-4 py-2 bg-gray-200 rounded-xl">
                    Kembali
                </a>

                <button
                    class="px-4 py-2 bg-blue-500 text-white rounded-xl">
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection