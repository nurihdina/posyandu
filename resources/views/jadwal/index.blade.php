@extends('layouts.kader')

@section('content')

<div class="p-6">

    <h1 class="text-xl font-semibold mb-6">Jadwal Imunisasi</h1>

    <!-- FILTER -->
    <form method="GET" class="flex gap-3 mb-6">

        <!-- SEARCH -->
        <input type="text" name="search" placeholder="Cari nama / imunisasi..."
               value="{{ request('search') }}"
               class="border rounded-lg px-3 py-2 w-1/3">

        <!-- FILTER ANAK -->
        <select name="anak_id" class="border rounded-lg px-3 py-2">
            <option value="">Semua Anak</option>
            @foreach($anak as $a)
                <option value="{{ $a->id }}" {{ request('anak_id') == $a->id ? 'selected' : '' }}>
                    {{ $a->nama }}
                </option>
            @endforeach
        </select>

        <button class="bg-blue-500 text-white px-4 rounded-lg">
            Filter
        </button>

    </form>

    <!-- NOTIF -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex justify-end mb-4">
    <a href="/jadwal/create"
       class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-600">
        <i class="bi bi-plus-lg"></i>
        Tambah Jadwal
    </a>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl border overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4">Anak</th>
                    <th class="p-4">Imunisasi</th>
                    <th class="p-4">Tanggal</th>
                     <th class="p-4">Kategori</th>
                    <th class="p-4">Status Jadwal</th>
                    <th class="p-4">Feedback</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($jadwal as $index => $j)

            @php
                $today = \Carbon\Carbon::today();
                $tgl = \Carbon\Carbon::parse($j->tanggal);

                if ($tgl->isToday()) {
                    $status = 'Hari Ini';
                    $warna = 'bg-green-100 text-green-600';
                } elseif ($tgl->isFuture()) {
                    $status = 'Akan Datang';
                    $warna = 'bg-blue-100 text-blue-600';
                } else {
                    $status = 'Lewat';
                    $warna = 'bg-red-100 text-red-600';
                }
            @endphp

            <tr class="border-t hover:bg-gray-50">

                <td class="p-4">{{ $jadwal->firstItem() + $index }}</td>

                <td class="p-4">
                    <div>
                        <p class="font-medium">{{ $j->anak->nama }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $j->anak->orangTua->name ?? '-' }}
                        </p>
                    </div>
                </td>

                <td class="p-4">{{ $j->jenis_imunisasi }}</td>

                <td class="p-4">
                    {{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}
                </td>

               <td class="p-4">
                @if($j->kategori_imunisasi == 'Usia Rekomendasi')
                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs">
                        Usia Rekomendasi
                    </span>
                @elseif($j->kategori_imunisasi == 'Baduta')
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs">
                         Baduta
                    </span>
                @elseif($j->kategori_imunisasi == 'Imunisasi Kejar')
                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs">
                        Imunisasi Kejar
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs">
                        Lewat Batas
                    </span>
                @endif
                </td>

                <td class="p-4">
                    <span class="px-3 py-1 text-xs rounded-full {{ $warna }}">
                        {{ $status }}
                    </span>
                </td>

                <td class="p-4">
                    @if($j->status_kehadiran == 'Menunggu')
                        <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                        Menunggu
                        </span>
                    @elseif($j->status_kehadiran == 'Hadir')
                        <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                        Hadir
                        </span>
                    @elseif($j->status_kehadiran == 'Tidak Hadir')
                        <div>
                            <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700">
                            Tidak Hadir
                            </span>
                        @if($j->alasan)
                            <p class="text-xs text-gray-500 mt-2">
                            Alasan: {{ $j->alasan }}
                            </p>
                        @endif
                    </div>
                @endif
            </td>

                <td class="p-4 text-center">
                    <div class="flex justify-center gap-2">

                        <a href="/jadwal/{{ $j->id }}/edit"
                           class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg">
                            Edit
                        </a>

                        <form action="/jadwal/{{ $j->id }}" method="POST"
                              onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="px-3 py-1 bg-red-50 text-red-600 rounded-lg">
                                Hapus
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center p-6 text-gray-400">
                    Tidak ada data
                </td>
            </tr>
            @endforelse

            </tbody>

        </table>
        <div class="mt-6">
                {{ $jadwal->links() }}
            </div>
    </div>

</div>

@endsection