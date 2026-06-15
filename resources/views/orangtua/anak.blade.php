@extends('layouts.ortu')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
            <i class="bi bi-person text-blue-500"></i>
            Data Anak Saya
        </h1>

        <a href="/anak/create"
           class="bg-blue-500 text-white px-4 py-2 rounded-xl text-sm hover:bg-blue-600 transition flex items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            Tambah Anak
        </a>

    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Nama</th>
                    <th class="p-4 text-left">Tanggal Lahir</th>
                    <th class="p-4 text-left">Jenis Kelamin</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-gray-700">

                @forelse($anak as $index => $a)
                <tr class="border-t hover:bg-gray-50">

                    <td class="p-4">{{ $index + 1 }}</td>

                    <td class="p-4 font-medium">
                        {{ $a->nama }}
                    </td>

                   <td class="p-4 text-gray-500">
                        {{ $a->tanggal_lahir }}
                    </td>

                    <td class="p-4">
                        {{ $a->jenis_kelamin }}
                    </td>

                    <td class="p-4">
                        <div class="flex justify-center gap-2">

                            <!-- EDIT -->
                            <a href="/orangtua/anak/{{ $a->id }}/edit"
                                class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-100 transition">
                                    <i class="bi bi-pencil"></i>
                            </a>

                            <!-- DELETE -->
                            <form action="/anak/{{ $a->id }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')

                                <button
                                    class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100">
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