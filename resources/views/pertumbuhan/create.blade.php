@extends('layouts.kader')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="mb-8">
        <div class="flex items-center gap-3">
            <i class="bi bi-activity text-blue-500 text-2xl"></i>

            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Tambah Data Pertumbuhan Anak
                </h1>

                <p class="text-sm text-gray-500">
                    Catat hasil pemeriksaan pertumbuhan anak
                </p>
            </div>
        </div>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-700">
            <p class="font-semibold mb-2">
                Data berhasil disimpan
            </p>

            <ul class="text-sm space-y-1">
                <li>BB naik: {{ session('delta_bb') }} kg</li>
                <li>TB naik: {{ session('delta_tb') }} cm</li>
                <li>LK naik: {{ session('delta_lk') }} cm</li>
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">

        <form action="/pertumbuhan" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- PILIH ANAK -->
                <div class="md:col-span-2">
                    <label class="block text-sm text-gray-500 mb-2">
                        Pilih Anak
                    </label>

                    <select name="anak_id"
                            id="anakSelect"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl">

                        @foreach($anak as $a)
                            <option value="{{ $a->id }}"
                                {{ request('anak_id') == $a->id ? 'selected' : '' }}
                                data-nama="{{ $a->nama }}"
                                data-tgl="{{ $a->tanggal_lahir }}"
                                data-jk="{{ $a->jenis_kelamin }}"
                                data-ortu="{{ $a->orangTua->name ?? '-' }}">

                                {{ $a->nama }}

                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- INFORMASI ANAK -->
                <div class="md:col-span-2 bg-blue-50 border border-blue-100 rounded-xl p-4">

                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-sm">

                        <div>
                            <p class="text-gray-500">Nama</p>
                            <p class="font-medium" id="nama"></p>
                        </div>

                        <div>
                            <p class="text-gray-500">Tanggal Lahir</p>
                            <p class="font-medium" id="tgl"></p>
                        </div>

                        <div>
                            <p class="text-gray-500">Jenis Kelamin</p>
                            <p class="font-medium" id="jk"></p>
                        </div>

                        <div>
                            <p class="text-gray-500">Umur</p>
                            <p class="font-medium" id="umur"></p>
                        </div>

                        <div>
                            <p class="text-gray-500">Orang Tua</p>
                            <p class="font-medium" id="ortu"></p>
                        </div>

                    </div>

                </div>

                <!-- BB -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Berat Badan (kg)
                    </label>

                    <input type="number"
                           step="0.1"
                           name="berat_badan"
                           required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">
                </div>

                <!-- TB -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Tinggi Badan (cm)
                    </label>

                    <input type="number"
                           step="0.1"
                           name="tinggi_badan"
                           required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">
                </div>

                <!-- LK -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Lingkar Kepala (cm)
                    </label>

                    <input type="number"
                           step="0.1"
                           name="lingkar_kepala"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">
                </div>

                <!-- TANGGAL -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Tanggal Pemeriksaan
                    </label>

                    <input type="date"
                           name="tanggal"
                           required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl">
                </div>

            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-6 border-t">

                <a href="/pertumbuhan"
                   class="px-5 py-2 border border-gray-300 rounded-xl text-gray-600 hover:bg-gray-50">
                    Kembali
                </a>

                <button
                    class="px-6 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600">
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>
<!-- SCRIPT UMUR OTOMATIS -->
<script>
function hitungUmur(tgl){
    let lahir = new Date(tgl);
    let now = new Date();

    let tahun = now.getFullYear() - lahir.getFullYear();
    let bulan = now.getMonth() - lahir.getMonth();

    if (bulan < 0) {
        tahun--;
        bulan += 12;
    }

    return tahun + " tahun " + bulan + " bulan";
}

function updateData(){
    let select = document.getElementById('anakSelect');
    let selected = select.options[select.selectedIndex];

    document.getElementById('nama').innerText = selected.dataset.nama;
    document.getElementById('tgl').innerText = selected.dataset.tgl;
    document.getElementById('ortu').innerText = selected.dataset.ortu;
    document.getElementById('umur').innerText =hitungUmur(selected.dataset.tgl);
    document.getElementById('jk').innerText = selected.dataset.jk;
}

document.getElementById('anakSelect').addEventListener('change', updateData);
window.onload = updateData;
</script>

@endsection