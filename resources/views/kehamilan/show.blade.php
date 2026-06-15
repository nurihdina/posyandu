@extends('layouts.kader')

@section('title', 'Detail Kehamilan')

@section('content')

<div class="p-6">

    <div class="flex items-center gap-2 mb-6">
        <i class="bi bi-heart-pulse text-pink-500 text-xl"></i>
        <h1 class="text-xl font-semibold">
            Detail Kehamilan
        </h1>
    </div>

    <div class="bg-white rounded-2xl border p-6">

        <div class="grid md:grid-cols-2 gap-6">

            <div>
                <label class="text-gray-500 text-sm">
                    Nama Ibu
                </label>

                <p class="font-medium">
                    {{ $kehamilan->user->name }}
                </p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">
                    Nama Suami
                </label>

                <p class="font-medium">
                    {{ $kehamilan->nama_suami ?? '-' }}
                </p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">
                    Anak Ke-
                </label>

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
                <label class="text-gray-500 text-sm">
                    Golongan Darah
                </label>

                <p class="font-medium">
                    {{ $kehamilan->gol_darah ?? '-' }}
                </p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">
                    HPHT
                </label>

                <p class="font-medium">
                    {{ $kehamilan->hpht }}
                </p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">
                    HPL
                </label>

                <p class="font-medium">
                    {{ $kehamilan->hpl }}
                </p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">
                    Telepon
                </label>

                <p class="font-medium">
                    {{ $kehamilan->telepon ?? '-' }}
                </p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">
                    Status
                </label>

                <p class="font-medium">
                    {{ $kehamilan->status }}
                </p>
            </div>

        </div>

    </div>

    <div class="mt-6">

       <div class="mt-6 flex gap-3">

    <a href="/kehamilan/{{ $kehamilan->id }}/pemeriksaan/create"
       class="bg-blue-500 text-white px-4 py-2 rounded-xl">
        + Tambah Pemeriksaan Kehamilan
    </a>

    @if($kehamilan->status == 'Aktif')

    <form action="/kehamilan/{{ $kehamilan->id }}/selesai"
          method="POST">

        @csrf

        <button
            onclick="return confirm('Yakin kehamilan ini sudah selesai?')"
            class="bg-green-500 text-white px-4 py-2 rounded-xl">

            Selesaikan Kehamilan

        </button>

    </form>

    @endif

</div>

    </div>

    <div class="bg-white rounded-3xl border mt-8 overflow-hidden">

    <div class="p-6 border-b">
        <h2 class="text-lg font-semibold">
            Riwayat Pemeriksaan Kehamilan
        </h2>
    </div>

    <table class="w-full">

        <thead class="bg-gray-50">
            <tr>
                <th class="p-4 text-left">Tanggal</th>
                <th class="p-4 text-left">Usia Kehamilan</th>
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
                <td colspan="5" class="p-6 text-center text-gray-400">
                    Belum ada pemeriksaan kehamilan
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</div>

@endsection