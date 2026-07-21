@extends('layouts.ortu')

@section('content')

<div class="p-6">

    <h1 class="text-xl font-semibold mb-6">
        Jadwal Imunisasi
    </h1>

    <!-- SEARCH -->
    <form method="GET" class="flex gap-3 mb-6">

        <input
            type="text"
            name="search"
            placeholder="Cari imunisasi..."
            value="{{ request('search') }}"
            class="border rounded-lg px-3 py-2 w-1/3">

        <button
            class="bg-blue-500 text-white px-4 rounded-lg">
            Cari
        </button>

    </form>

    <!-- ALERT -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-2xl border overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gray-50 text-gray-500">

                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4">Imunisasi</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Status Jadwal</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Feedback</th>
                    <th class="p-4">Aksi</th>
                </tr>

            </thead>

            <tbody>

            @forelse($jadwal as $index => $item)

            @php

                $tgl=\Carbon\Carbon::parse($item->tanggal);

                if($tgl->isToday()){
                    $status='Hari Ini';
                    $warna='bg-green-100 text-green-700';
                }

                elseif($tgl->isFuture()){
                    $status='Akan Datang';
                    $warna='bg-blue-100 text-blue-700';
                }

                else{
                    $status='Lewat';
                    $warna='bg-red-100 text-red-700';
                }

            @endphp

            <tr class="border-t hover:bg-gray-50">

                <td class="p-4">
                    {{ $loop->iteration }}
                </td>

                <td class="p-4">
                    {{ $item->jenis_imunisasi }}
                </td>

                <td class="p-4">
                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                </td>

                <!-- STATUS JADWAL -->
                <td class="p-4">

                    <span class="px-3 py-1 rounded-full text-xs {{ $warna }}">
                        {{ $status }}
                    </span>

                </td>

                <td class="p-4">
                    @if($item->kategori_imunisasi == 'Usia Rekomendasi')

                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs">
                            Usia Rekomendasi
                        </span>

                    @elseif($item->kategori_imunisasi == 'Baduta')

                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs">
                            Baduta
                        </span>

                    @elseif($item->kategori_imunisasi == 'Imunisasi Kejar')

                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs">
                            Imunisasi Kejar
                        </span>

                    @else

                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs">
                            Lewat Batas
                        </span>

                    @endif
                </td>


                <!-- FEEDBACK -->
                <td class="p-4">

                    @if($item->status_kehadiran=='Menunggu')

                        <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">
                            Menunggu
                        </span>

                    @elseif($item->status_kehadiran=='Hadir')

                        <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                            Hadir
                        </span>

                    @else

                        <div>

                            <span class="px-3 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                Tidak Hadir
                            </span>

                            @if($item->alasan)

                            <p class="text-xs text-gray-500 mt-2">

                                {{ $item->alasan }}

                            </p>

                            @endif

                        </div>

                    @endif

                </td>

                <!-- AKSI -->
                <td class="p-4">

                    @if($item->status_kehadiran=='Menunggu')

                    <form
                        action="{{ route('jadwal.feedback',$item->id) }}"
                        method="POST">

                        @csrf

                        <div class="flex gap-2">

                            <button
                                type="submit"
                                name="status_kehadiran"
                                value="Hadir"
                                class="bg-green-500 text-white px-3 py-2 rounded-lg">

                                Hadir

                            </button>

                            <button
                                type="button"
                                onclick="toggleAlasan({{ $item->id }})"
                                class="bg-red-500 text-white px-3 py-2 rounded-lg">

                                Tidak Hadir

                            </button>

                        </div>

                        <div
                            id="alasan-{{ $item->id }}"
                            class="hidden mt-3">

                            <textarea
                                name="alasan"
                                rows="2"
                                class="w-full border rounded-lg p-2"
                                placeholder="Masukkan alasan">
                            </textarea>

                            <button
                                type="submit"
                                name="status_kehadiran"
                                value="Tidak Hadir"
                                class="mt-2 bg-red-500 text-white px-3 py-2 rounded-lg">

                                Kirim

                            </button>

                        </div>

                    </form>

                    @else

                    <span class="text-gray-400">
                        Sudah dikirim
                    </span>

                    @endif

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6"
                    class="text-center p-8 text-gray-400">

                    Belum ada jadwal

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>

function toggleAlasan(id){

let form=document.getElementById('alasan-'+id);

form.classList.toggle('hidden');

}

</script>

@endsection