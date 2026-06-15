@extends('layouts.ortu')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <!-- SEARCH -->
        <form method="GET" class="flex gap-3">
            <input type="text" name="search"
                   placeholder="Cari nama anak..."
                   value="{{ request('search') }}"
                   class="border rounded-lg px-3 py-2 w-64">

            <button class="bg-blue-500 text-white px-4 rounded-lg">
                Cari
            </button>
        </form>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl border overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-4 text-center">No</th>
                    <th class="p-4 text-left">Nama Anak</th>
                    <th class="p-4 text-center">Jumlah Data</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($anak as $index => $a)
            <tr class="border-t align-top">

                <td class="p-4 text-center">{{ $index + 1 }}</td>

                <td class="p-4 font-medium text-left">
                    {{ $a->nama }}
                </td>

                <td class="p-4 text-center">
                    {{ $a->pertumbuhan_count }}
                </td>

                <td class="p-4 text-center">
                    <a href="/orangtua/pertumbuhan/{{ $a->id }}"
                    class="w-9 h-9 inline-flex items-center justify-center rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-200 transition">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center p-6 text-gray-400">
                    Belum ada data
                </td>
            </tr>
            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection