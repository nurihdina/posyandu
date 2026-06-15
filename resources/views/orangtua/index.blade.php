@extends('layouts.ortu')

@section('title', 'Data Anak Saya')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
            <i class="bi bi-people text-blue-500"></i>
            Data Anak
        </h1>

        <a href="/orangtua/anak/create"
           class="bg-blue-500 text-white px-4 py-2 rounded-xl text-sm hover:bg-blue-600 transition flex items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            Tambah Anak
        </a>

    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">

        <table class="w-full text-sm">

            <!-- HEAD -->
            <thead class="bg-gray-50 text-gray-500">
                <tr class="text-left">
                    <th class="px-3 py-3 w-12">No</th>
                    <th class="px-3 py-3 w-52">Nama</th>
                    <th class="px-3 py-3">NIK Anak</th>
                    <th class="px-3 py-3">No KK</th>
                    <th class="px-3 py-3">Tgl Lahir</th>
                    <th class="px-3 py-3">JK</th>
                    <th class="px-3 py-3">BB (kg)</th>
                    <th class="px-3 py-3">TB (cm)</th>
                    <th class="px-3 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <!-- BODY -->
            <tbody class="text-gray-700">

                @forelse($anak as $index => $a)
                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="p-4">{{ $index + 1 }}</td>

                    <td class="p-4 font-medium">
                        {{ $a->nama }}
                    </td>

                    <td class="px-3 py-4 text-xs">
                        {{ $a->nik_anak ?? '-' }}
                    </td>

                    <td class="px-3 py-4 text-xs">
                        {{ $a->no_kk ?? '-' }}
                    </td>

                    <td class="px-3 py-4 whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($a->tanggal_lahir)->format('d/m/Y') }}
                </td>

                <td class="px-3 py-4">
                    <span class="px-2 py-1 rounded-full text-xs
                        {{ $a->jenis_kelamin == 'Laki-laki'
                            ? 'bg-blue-100 text-blue-600'
                            : 'bg-pink-100 text-pink-600' }}">
                        {{ $a->jenis_kelamin == 'Laki-laki' ? 'L' : 'P' }}
                    </span>
                </td>

                <td class="px-3 py-4">
                    {{ $a->bb_lahir ?? '-' }}
                </td>
                
                <td class="px-3 py-4">
                    {{ $a->tb_lahir ?? '-' }}
                </td>

                    <td class="p-4">
                        <div class="flex justify-center gap-2">

                            <!-- EDIT -->
                            <a href="/orangtua/anak/{{ $a->id }}/edit"
                                    class="bg-blue-500 text-white px-4 py-2 rounded-xl text-sm hover:bg-blue-600 transition flex items-center gap-2">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <!-- DELETE -->
                            <form action="/orangtua/anak/{{ $a->id }}" method="POST"
                                    onsubmit="return confirm('Anda yakin ingin hapus?')">
                                @csrf
                                @method('DELETE')

                                <button
                                    class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="5" class="text-center p-6 text-gray-400 italic">
                        Belum ada data anak
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>
@endsection