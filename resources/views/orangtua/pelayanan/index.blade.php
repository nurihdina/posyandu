@extends('layouts.ortu')

@section('title', 'Pelayanan Anak')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
            <i class="bi bi-capsule-pill text-blue-500"></i>
            Pelayanan Anak
        </h1>

    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gray-50 text-gray-500">
                <tr class="text-left">
                    <th class="p-4">No</th>
                    <th class="p-4">Nama Anak</th>
                    <th class="p-4">Jenis Kelamin</th>
                    <th class="p-4">Tanggal Lahir</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-gray-700">

                @forelse($anak as $index => $a)

                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="p-4">
                        {{ $index + 1 }}
                    </td>

                    <td class="p-4 font-medium">
                        {{ $a->nama }}
                    </td>

                    <td class="p-4 text-gray-500">
                        {{ $a->jenis_kelamin ?? '-' }}
                    </td>

                    <td class="p-4 text-gray-500">
                        {{ $a->tanggal_lahir }}
                    </td>

                    <td class="p-4">
                        <div class="flex justify-center">

                            <a href="/orangtua/pelayanan-anak/{{ $a->id }}"
                            title="Lihat Riwayat"
                            class="w-9 h-9 inline-flex items-center justify-center rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-200 transition">
                                <i class="bi bi-eye"></i>
                            </a>

                        </div>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="5"
                        class="text-center p-6 text-gray-400 italic">

                        Belum ada data anak

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection