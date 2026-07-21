@extends('layouts.kader')

@section('title', 'Data Ibu Hamil')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex items-center gap-2 mb-4">
        <i class="bi bi-heart-pulse text-pink-500 text-xl"></i>
        <h1 class="text-xl font-semibold">Data Ibu Hamil</h1>
    </div>

    <div class="flex justify-between items-center mb-6">

        <p class="text-gray-500 text-sm">
            Data ibu hamil yang terdaftar di Posyandu
        </p>

        <a href="/kehamilan/create"
           class="bg-blue-500 text-white px-4 py-2 rounded-xl text-sm flex items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            Tambah Data
        </a>

    </div>

    <table class="w-full text-sm">

        <!-- HEAD -->
 <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

    <table class="w-full text-sm">

        <!-- HEAD -->
        <thead class="bg-gray-50 text-gray-500">
            <tr class="text-left">
                <th class="px-4 py-3 w-12">No</th>
                <th class="px-4 py-3">Nama Ibu</th>
                <th class="px-4 py-3">HPHT</th>
                <th class="px-4 py-3">HPL</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>

        <!-- BODY -->
        <tbody class="text-gray-700">

            @forelse($data as $index => $item)

            <tr class="border-t hover:bg-gray-50 transition">

                <td class="px-4 py-4">
                    {{ $index + 1 }}
                </td>

                <td class="px-4 py-4">
                    <div>
                        <p class="font-semibold text-gray-800">
                            {{ $item->user->name }}
                        </p>

                        <p class="text-xs text-gray-400">
                            Ibu Hamil
                        </p>
                    </div>
                </td>

                <td class="px-4 py-4 text-gray-500">
                    {{ \Carbon\Carbon::parse($item->hpht)->format('d/m/Y') }}
                </td>

                <td class="px-4 py-4 text-gray-500">
                    {{ \Carbon\Carbon::parse($item->hpl)->format('d/m/Y') }}
                </td>

                <td class="px-4 py-4">

                    @if($item->status == 'Aktif')
                        <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-600">
                            Aktif
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-600">
                            Selesai
                        </span>
                    @endif

                </td>

                <td class="px-4 py-4">
                <div class="flex justify-center gap-2">

                    <!-- Lihat -->
                    <a href="/kehamilan/{{ $item->id }}"
                    class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-100 transition">
                        <i class="bi bi-eye"></i>
                    </a>

                    <!-- Hapus -->
                    <form action="{{ route('kehamilan.destroy', $item->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus data ibu hamil ini?')">

                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 transition">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </td>
            </tr>
            @empty

            <tr>
                <td colspan="6"
                    class="text-center py-8 text-gray-400 italic">
                    Belum ada data ibu hamil
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection