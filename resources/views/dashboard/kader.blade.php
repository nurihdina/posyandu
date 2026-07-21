@extends('layouts.kader')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-3xl p-8 mb-8">

    <h1 class="text-3xl font-bold text-gray-800">
        Dashboard kader 
    </h1>

    <p class="text-gray-600 mt-2">
        Selamat datang, {{ auth()->user()->name }} 👋
    </p>
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

    <!-- BALITA -->
    <div class="bg-white p-6 rounded-2xl border shadow-sm">
        <div class="flex justify-between">
            <div>
                <p class="text-gray-500 text-sm">
                    Total Balita
                </p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ $totalAnak }}
                </h2>
            </div>
            <i class="bi bi-people text-3xl text-blue-500"></i>
        </div>
    </div>

    <!-- IBU HAMIL -->
    <div class="bg-white p-6 rounded-2xl border shadow-sm">
        <div class="flex justify-between">
            <div>
                <p class="text-gray-500 text-sm">
                    Ibu Hamil
                </p>
                <h2 class="text-3xl font-bold mt-2">
                    {{ $totalIbuHamil }}
                </h2>
            </div>
            <i class="bi bi-person-heart text-3xl text-pink-500"></i>
        </div>
    </div>

    <!-- IMUNISASI -->
    <div class="bg-white p-6 rounded-2xl border shadow-sm">
        <div class="flex justify-between">
            <div>
                <p class="text-gray-500 text-sm">
                    Imunisasi Bulan Ini
                </p>
                <h2 class="text-3xl font-bold mt-2">
                    {{ $imunisasiBulanIni }}
                </h2>
            </div>
            <i class="bi bi-shield-check text-3xl text-green-500"></i>
        </div>
    </div>

    <!-- GIZI -->
    <div class="bg-white p-6 rounded-2xl border shadow-sm">
        <div class="flex justify-between">
            <div>
                <p class="text-gray-500 text-sm">
                    Status Gizi Buruk
                </p>
                <h2 class="text-3xl font-bold mt-2">
                    {{ $giziBuruk }}
                </h2>
                <p class="text-red-500 text-sm mt-2">
                    perlu penanganan
                </p>
            </div>
            <i class="bi bi-exclamation-triangle text-3xl text-red-500"></i>
        </div>
    </div>
</div>

    <!-- GRAFIK -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">

        <!-- Penimbangan Bulanan -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border shadow-sm">
            <h2 class="text-lg font-semibold mb-4">
                Penimbangan Bulanan 2026
            </h2>
            <canvas id="chartPenimbangan"></canvas>
        </div>

        <!-- Status Gizi -->
        <div class="bg-white p-6 rounded-2xl border shadow-sm">
            <h2 class="text-lg font-semibold mb-4">
                Status Gizi Balita
            </h2>
            <canvas id="chartGizi"></canvas>
        </div>
    </div>

    <!-- NOTIFIKASI + RINGKASAN -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">

        <!-- Statistik Notifikasi -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border shadow-sm">
            <h2 class="text-lg font-semibold mb-4">
                Statistik Notifikasi
            </h2>
            <canvas id="chartNotif"></canvas>
        </div>

        <!-- Ringkasan -->
        <div class="bg-white p-6 rounded-2xl border shadow-sm">
            <h2 class="text-lg font-semibold mb-6">
                Ringkasan
            </h2>

            <div class="space-y-5">
                <div class="flex justify-between">
                    <span class="text-gray-500">
                        Berhasil
                    </span>

                    <span class="font-semibold text-green-600">
                        {{ $success }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">
                        Gagal
                    </span>

                    <span class="font-semibold text-red-600">
                        {{ $failed }}
                    </span>
                </div>

                <hr>
                <div class="flex justify-between">
                    <span class="text-gray-500">
                        Tingkat Keberhasilan
                    </span>

                    <span class="font-semibold text-blue-600">
                        @php
                            $persen = ($success + $failed) > 0
                                ? round(($success / ($success + $failed)) * 100)
                                : 0;
                        @endphp
                        {{ $persen }}%
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- JADWAL HARI INI -->
    <div class="bg-white p-6 rounded-2xl border shadow-sm mt-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold">
                Jadwal Imunisasi Hari Ini
            </h2>

            <span class="text-sm text-gray-400">
                {{ now()->format('d M Y') }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="p-3 text-left">Nama Anak</th>
                        <th class="p-3 text-left">Imunisasi</th>
                        <th class="p-3 text-left">Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jadwalList as $j)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3 font-medium">
                            {{ $j->anak->nama }}
                        </td>

                        <td class="p-3">
                            {{ $j->jenis_imunisasi }}
                        </td>

                        <td class="p-3 text-gray-500">
                            {{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="3"
                            class="text-center p-6 text-gray-400">
                            Tidak ada jadwal imunisasi hari ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(document.getElementById('chartNotif'), {
    type: 'bar',
    data: {
        labels: ['Berhasil', 'Gagal'],
        datasets: [{
            label: 'Notifikasi',
            data: [{{ $success }}, {{ $failed }}],
            backgroundColor: [
                '#22c55e',
                '#ef4444'
            ],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

new Chart(document.getElementById('chartPenimbangan'), {
    type: 'bar',
    data: {
        labels: [
            'Jan','Feb','Mar','Apr',
            'Mei','Jun','Jul','Agu',
            'Sep','Okt','Nov','Des'
        ],
        datasets: [{
            label: 'Jumlah Penimbangan',
            data: [
                12, 18, 25, 20,
                30, 28, 35, 27,
                22, 19, 15, 10
            ],
            backgroundColor: '#3b82f6',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

new Chart(document.getElementById('chartGizi'), {
    type: 'pie',
    data: {
        labels: [
            'Gizi Baik',
            'Gizi Kurang',
            'Gizi Buruk'
        ],
        datasets: [{
            data: [
                20,
                5,
                {{ $giziBuruk }}
            ],
            backgroundColor: [
                '#22c55e',
                '#facc15',
                '#ef4444'
            ]
        }]
    },
    options: {
        responsive: true
    }
});

</script>
@endsection