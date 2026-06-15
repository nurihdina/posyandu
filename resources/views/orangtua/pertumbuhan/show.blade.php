@extends('layouts.ortu')

@section('content')

<div class="p-6">

    
    <div class="flex justify-between items-center mb-4">

        <a href="/orangtua/pertumbuhan"
           class="text-sm text-blue-500">
            ← Kembali
        </a>

        <a href="/orangtua/pertumbuhan/create/{{ $anak->id }}"
           class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm">
           <i class="bi bi-plus-lg"></i>
            Tambah Data
        </a>

    </div>

    <!-- GRAFIK -->
    <div class="bg-white p-4 rounded-2xl mb-6">

        <h2 class="text-lg font-semibold mb-2">
            Grafik Pertumbuhan Anak
        </h2>

        <canvas id="grafikPertumbuhan"></canvas>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl border overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-4 text-center">Tanggal</th>
                    <th class="p-4 text-center">Umur (bulan)</th>
                    <th class="p-4 text-center">BB</th>
                    <th class="p-4 text-center">TB</th>
                    <th class="p-4 text-center">LK</th>
                    <th class="p-4 text-center">Status Gizi</th>
                    <th class="p-4 text-center">Sumber</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-left">Perubahan</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($data as $d)

            @php
                $prev = \App\Models\Pertumbuhan::where('anak_id', $d->anak_id)
                    ->where('tanggal', '<', $d->tanggal)
                    ->orderBy('tanggal', 'desc')
                    ->first();
            @endphp

            <tr class="border-t align-top">

                <!-- TANGGAL -->
                <td class="p-4 text-center align-top">
                    {{ $d->tanggal }}
                </td>

                <td class="p-4 text-center">
                    {{ $d->umur_bulan }}
                </td>

                <!-- BB -->
                <td class="p-4 text-center align-top">
                    {{ number_format($d->berat_badan, 0) }}
                </td>

                <!-- TB -->
                <td class="p-4 text-center align-top">
                    {{ number_format($d->tinggi_badan, 0) }}
                </td>

                <!-- LK -->
                <td class="p-4 text-center align-top">
                    {{ number_format($d->lingkar_kepala, 0) }}
                </td>

               <td class="p-4 text-center align-top">

                    @if($d->status_gizi == 'Baik')
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                            Baik
                        </span>

                    @elseif($d->status_gizi == 'Gizi Kurang')
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                            Gizi Kurang
                        </span>

                    @elseif($d->status_gizi == 'Risiko Stunting')
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs">
                            Risiko Stunting
                        </span>
                    @endif

                </td>

                <!-- SUMBER -->
                <td class="p-4 text-center align-top">
                    <span class="text-xs px-2 py-1 rounded-full
                        {{ $d->sumber == 'Kader'
                            ? 'bg-blue-100 text-blue-600'
                            : 'bg-green-100 text-green-600' }}">
                        {{ $d->sumber }}
                    </span>
                </td>

                <td class="p-4 text-center align-top">

                    <span class="px-3 py-1 rounded-full text-xs font-medium

                        {{ $d->status == 'Pending'
                            ? 'bg-yellow-100 text-yellow-700'
                            : 'bg-green-100 text-green-700' }}">

                        {{ $d->status }}

                    </span>

                </td>
                <!-- PERUBAHAN -->
                <td class="p-4 align-top text-sm">

                    @if($prev)
                        BB: {{ number_format($d->berat_badan - $prev->berat_badan, 1) }} <br>

                        TB: {{ number_format($d->tinggi_badan - $prev->tinggi_badan, 1) }} <br>

                        LK: {{ number_format($d->lingkar_kepala - $prev->lingkar_kepala, 1) }}
                    @else
                        -
                    @endif

                </td>

                <!-- AKSI -->
                <td class="p-4 text-center align-top">
                    -
                </td>

            </tr>

            @empty
            <tr>
                <td colspan="8" class="text-center p-6 text-gray-400">
                    Belum ada data
                </td>
            </tr>
            @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById('grafikPertumbuhan');

    if (!ctx) {
        console.error("Canvas tidak ditemukan");
        return;
    }

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($umurBulan),
            datasets: [
                {
                    label: 'Berat Badan (kg)',
                    data: @json($bb),
                    borderColor: @json($warnaGrafik),
                    backgroundColor: @json($warnaGrafik),
                    tension: 0.3
                },

                {
                    label: 'Standar WHO',
                    data: @json($standarBb),
                    borderColor: 'green',
                    backgroundColor: 'green',
                    tension: 0.3
                }
            ]
        }
    });

});
</script>

@endsection