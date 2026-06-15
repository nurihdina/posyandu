@extends('layouts.ortu')

@section('title', 'Data Kehamilan')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">
        Data Kehamilan
    </h1>

    @if($kehamilan)

    <div class="bg-white rounded-xl border p-6">

        <div class="grid md:grid-cols-2 gap-6">

            <div>
                <p class="text-gray-500 text-sm">Nama Suami</p>
                <p class="font-medium">
                    {{ $kehamilan->nama_suami ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Anak Ke-</p>
                <p class="font-medium">
                    {{ $kehamilan->anak_ke }}
                </p>
            </div>
            
            <div>
                <label class="text-gray-500 text-sm">
                    No JKN
                </label>

                <p class="font-medium">
                    {{ $kehamilan->no_jkn ?? '-' }}
                </p>
            </div>
            <div>
                <label class="text-gray-500 text-sm">
                    NIK
                </label>

                <p class="font-medium">
                    {{ $kehamilan->nik ?? '-' }}
                </p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">
                    Tanggal Lahir
                </label>

                <p class="font-medium">
                    {{ $kehamilan->tanggal_lahir ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Golongan Darah</p>
                <p class="font-medium">
                    {{ $kehamilan->gol_darah ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Telepon</p>
                <p class="font-medium">
                    {{ $kehamilan->telepon ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">HPHT</p>
                <p class="font-medium">
                    {{ $kehamilan->hpht }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">HPL</p>
                <p class="font-medium">
                    {{ $kehamilan->hpl }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Status</p>
                <p class="font-medium">
                    {{ $kehamilan->status }}
                </p>
            </div>

        </div>

    </div>

    <div class="bg-white rounded-xl border mt-8 overflow-hidden">

        <div class="p-4 border-b">
            <h2 class="font-semibold">
                Riwayat Pemeriksaan Kehamilan
            </h2>
        </div>

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr>
                    <th class="p-4 text-left">Tanggal</th>
                    <th class="p-4 text-left">Usia</th>
                    <th class="p-4 text-left">BB</th>
                    <th class="p-4 text-left">TD</th>
                    <th class="p-4 text-left">Keluhan</th>
                </tr>

            </thead>

            <tbody>

            @forelse($kehamilan->pemeriksaan as $p)

                <tr class="border-t">

                    <td class="p-4">
                        {{ $p->tanggal }}
                    </td>

                    <td class="p-4">
                        {{ $p->usia_kehamilan }} minggu
                    </td>

                    <td class="p-4">
                        {{ $p->berat_badan }} kg
                    </td>

                    <td class="p-4">
                        {{ $p->tekanan_darah }}
                    </td>

                    <td class="p-4">
                        {{ $p->keluhan }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5"
                        class="text-center p-6 text-gray-400">
                        Belum ada pemeriksaan kehamilan
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    @else

    <div class="bg-white border rounded-xl p-6 text-center text-gray-500">
        Belum ada data kehamilan aktif
    </div>

    @endif

</div>

@endsection