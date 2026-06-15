@extends('layouts.ortu')

@section('title', 'Tambah Data Pertumbuhan Anak')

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
                    Catat hasil pengukuran pertumbuhan anak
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

        <form action="/orangtua/pertumbuhan/store"
              method="POST"
              class="space-y-6">

            @csrf

            <input type="hidden"
                   name="anak_id"
                   value="{{ $anak->id }}">

            <!-- DATA ANAK -->
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">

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

            <!-- INPUT -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Berat Badan -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Berat Badan (kg)
                    </label>

                    <input type="number"
                           step="0.1"
                           name="berat_badan"
                           required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Tinggi Badan -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Tinggi Badan (cm)
                    </label>

                    <input type="number"
                           step="0.1"
                           name="tinggi_badan"
                           required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Lingkar Kepala -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Lingkar Kepala (cm)
                    </label>

                    <input type="number"
                           step="0.1"
                           name="lingkar_kepala"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Tanggal Pemeriksaan -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">
                        Tanggal Pemeriksaan
                    </label>

                    <input type="date"
                           name="tanggal"
                           value="{{ date('Y-m-d') }}"
                           required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                </div>

            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-6 border-t">

                <a href="/orangtua/pertumbuhan"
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

document.getElementById('nama').innerText = "{{ $anak->nama }}";
document.getElementById('tgl').innerText = "{{ $anak->tanggal_lahir }}";
document.getElementById('ortu').innerText = "{{ $anak->orangTua->name ?? '-' }}";
document.getElementById('umur').innerText =hitungUmur("{{ $anak->tanggal_lahir }}");
document.getElementById('jk').innerText ="{{ $anak->jenis_kelamin }}";
</script>

@endsection