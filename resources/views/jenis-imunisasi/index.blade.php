@extends('layouts.kader')

@section('title', 'Jenis Imunisasi')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex items-center gap-2 mb-4">
        <i class="bi bi-shield-plus text-blue-500 text-xl"></i>
        <h1 class="text-xl font-semibold">
            Jenis Imunisasi
        </h1>
    </div>

    <div class="flex justify-between items-center mb-6">

        <form method="GET" class="flex gap-2">
            <input type="text"
                   name="search"
                   placeholder="Cari jenis imunisasi..."
                   value="{{ request('search') }}"
                   class="border rounded-lg px-3 py-2 w-64">
        </form>

        <a href="{{ route('jenis-imunisasi.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded-xl text-sm flex items-center gap-2 hover:bg-blue-600 transition">
            <i class="bi bi-plus-lg"></i>
            Tambah Jenis Imunisasi

        </a>

    </div>

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gray-50 text-gray-500">
                <tr class="text-left">
                    <th class="p-4">No</th>
                    <th class="p-4">Jenis Imunisasi</th>
                    <th class="p-4">Umur Min</th>
                    <th class="p-4">Umur Max</th>
                    <th class="p-4">Usia Rekomendasi Min</th>
                     <th class="p-4">Usia Rekomendasi Max</th>
                    <th class="p-4">Usia Baduta Min</th>
                     <th class="p-4">Usia Baduta Max</th>
                      <th class="p-4">Usia Kejar Min</th>
                       <th class="p-4">Usia Kejar Max</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-gray-700">

                @forelse($data as $index => $d)

                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="p-4">
                        {{ $index + 1 }}
                    </td>

                    <td class="p-4 font-medium">
                        {{ $d->nama_imunisasi }}
                    </td>

                    <td class="p-4 text-gray-500">
                        {{ $d->umur_min ?? '-' }} bulan
                    </td>

                    <td class="p-4 text-gray-500">
                        {{ $d->umur_max ?? '-' }} bulan
                    </td>

                     <td class="p-4 text-gray-500">
                        {{ $d->usia_rekomendasi_min ? $d->usia_rekomendasi_min. ' bulan' : '-' }}
                    </td>

                    <td class="p-4 text-gray-500">
                        {{ $d->usia_rekomendasi_max ? $d->usia_rekomendasi_max . ' bulan' : '-' }}
                    </td>

                     <td class="p-4 text-gray-500">
                        {{ $d->usia_baduta_min ? $d->usia_baduta_min . ' bulan' : '-' }}
                    </td>

                     <td class="p-4 text-gray-500">
                        {{ $d->usia_baduta_max ? $d->usia_baduta_max . ' bulan' : '-' }}
                    </td>

                    <td class="p-4 text-gray-500">
                        {{ $d->usia_kejar_min ? $d->usia_kejar_min . ' bulan' : '-' }}
                    </td>

                     <td class="p-4 text-gray-500">
                        {{ $d->usia_kejar_max ? $d->usia_kejar_max . ' bulan' : '-' }}
                    </td>

                    <td class="p-4">

                        @if($d->aktif)
                            <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs">
                                Aktif
                            </span>
                        @else
                            <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-xs">
                                Nonaktif
                            </span>
                        @endif

                    </td>

                    <td class="p-4">
                        <div class="flex justify-center gap-2">

                            <a href="{{ route('jenis-imunisasi.edit', $d->id) }}"
                               class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-100 transition">

                                <i class="bi bi-pencil"></i>

                            </a>

                            <form action="{{ route('jenis-imunisasi.destroy', $d->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus?')">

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
                    <td colspan="7"
                        class="text-center p-6 text-gray-400 italic">

                        Belum ada jenis imunisasi

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection