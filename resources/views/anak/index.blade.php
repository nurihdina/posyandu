@extends('layouts.kader')

@section('title', 'Data Anak')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="p-6">

    <div class="flex items-center gap-2 mb-4">
        <i class="bi bi-people text-blue-500 text-xl"></i>
        <h1 class="text-xl font-semibold">Data Anak</h1>
    </div>
    <div class="flex justify-between items-center mb-6">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search"
                   placeholder="Cari nama anak / orang tua..."
                   value="{{ request('search') }}"
                   class="border rounded-lg px-3 py-2 w-64">
        </form>
    </div>
    
       <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    <table class="w-full text-sm">

        <!-- HEADER -->
        <thead class="bg-gray-50 text-gray-600">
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

                <!-- NO -->
                <td class="px-3 py-4">
                    {{ $anak->firstItem() + $index }}
                </td>

                <!-- NAMA -->
                <td class="px-3 py-4">
                    <p class="font-semibold text-gray-800">
                        {{ $a->nama }}
                    </p>

                    <p class="text-xs text-gray-400">
                        {{ $a->orangTua->name ?? '-' }}
                    </p>
                </td>

                <!-- NIK -->
                <td class="px-3 py-4 text-xs">
                    {{ $a->nik_anak ?? '-' }}
                </td>

                <!-- KK -->
                <td class="px-3 py-4 text-xs">
                    {{ $a->no_kk ?? '-' }}
                </td>

                <!-- TANGGAL -->
                <td class="px-3 py-4 whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($a->tanggal_lahir)->format('d/m/Y') }}
                </td>

                <!-- JK -->
                <td class="px-3 py-4">
                    <span class="px-2 py-1 rounded-full text-xs
                        {{ $a->jenis_kelamin == 'Laki-laki'
                            ? 'bg-blue-100 text-blue-600'
                            : 'bg-pink-100 text-pink-600' }}">
                        {{ $a->jenis_kelamin == 'Laki-laki' ? 'L' : 'P' }}
                    </span>
                </td>

                <!-- BB -->
                <td class="px-3 py-4">
                    {{ $a->bb_lahir ?? '-' }}
                </td>

                <!-- TB -->
                <td class="px-3 py-4">
                    {{ $a->tb_lahir ?? '-' }}
                </td>

                <!-- AKSI -->
                <td class="px-3 py-4">
                    <div class="flex justify-center gap-2">

                        <!-- EDIT -->
                        <a href="/anak/{{ $a->id }}/edit"
                           class="w-9 h-9 flex items-center justify-center rounded-lg
                                  bg-blue-50 text-blue-500 hover:bg-blue-100 transition">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <!-- DELETE -->
                        <form action="/anak/{{ $a->id }}" method="POST"
                              onsubmit="return confirm('Yakin hapus data?')">

                            @csrf
                            @method('DELETE')

                            <button
                                class="w-9 h-9 flex items-center justify-center rounded-lg
                                       bg-red-50 text-red-500 hover:bg-red-100 transition">
                                <i class="bi bi-trash"></i>
                            </button>

                        </form>

                    </div>
                </td>

            </tr>

            @empty

            <tr>
                <td colspan="9"
                    class="text-center py-8 text-gray-400 italic">
                    Belum ada data anak
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<!-- PAGINATION -->
<div class="mt-6">
    {{ $anak->links() }}
</div>
@endsection