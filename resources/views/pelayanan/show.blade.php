@extends('layouts.kader')

@section('content')

<div class="p-6">

    <h1 class="text-xl font-semibold mb-2">
        Riwayat Pelayanan Anak
    </h1>

    <p class="text-gray-500 mb-6">
        {{ $anak->nama }}
    </p>

    <div class="flex justify-between mb-4">

        <a href="/pelayanan-anak"
           class="text-blue-500">
            ← Kembali
        </a>

        <a href="/pelayanan-anak/create/{{ $anak->id }}"
           class="bg-blue-500 text-white px-4 py-2 rounded-lg">
            Tambah Pelayanan
        </a>

    </div>

    <div class="bg-white rounded-2xl border overflow-hidden">

        <table class="w-full text-sm text-center">

            <thead class="bg-gray-50">

                <tr>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Jenis Pelayanan</th>
                    <th class="p-4">Keterangan</th>
                </tr>

            </thead>

            <tbody>

            @forelse($data as $d)

                <tr class="border-t">

                    <td class="p-4">
                        {{ $d->tanggal }}
                    </td>

                    <td class="p-4">
                        {{ $d->jenis_pelayanan }}
                    </td>

                    <td class="p-4">
                        {{ $d->keterangan ?? '-' }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="3"
                        class="text-center p-6 text-gray-400">

                        Belum ada data pelayanan

                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection