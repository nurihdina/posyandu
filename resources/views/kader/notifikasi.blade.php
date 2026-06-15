@extends('layouts.kader')

@section('content')

<div class="p-6">

    <h1 class="text-xl font-semibold mb-6">
        Notifikasi
    </h1>

    <!-- ALERT -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- LIST -->
    <div class="bg-white rounded-2xl border overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4 w-52">Judul</th>
                    <th class="p-4 ">Pesan</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($notifikasi as $index => $n)

            <tr class="border-t hover:bg-gray-50">

                <!-- NOMOR -->
                <td class="p-4">
                    {{ $notifikasi->firstItem() + $index }}
                </td>

                <!-- JUDUL -->
                <td class="p-4">
                    <div class="flex items-center gap-2">
                        <i class="bi bi-bell-fill text-blue-500"></i>
                        <span class="font-medium">
                            {{ $n->judul }}
                        </span>
                    </div>
                </td>

                <!-- PESAN -->
                <td class="p-4 max-w-md">
                    {{ $n->pesan }}
                </td>
                    @if($n->status == 'failed')
                        <p class="text-xs text-red-500 mt-1">
                            {{ $n->error_message }}
                        </p>
                    @endif
                </td>

                <!-- STATUS -->
                <td class="p-4">
                    <span class="px-3 py-1 text-xs rounded-full
                        {{ $n->status == 'success'
                            ? 'bg-green-100 text-green-600'
                            : 'bg-red-100 text-red-600' }}">

                        {{ $n->status == 'success'
                            ? 'Terkirim'
                            : 'Gagal' }}

                    </span>
                </td>

                <!-- TANGGAL -->
                <td class="p-4 text-gray-500">
                    {{ \Carbon\Carbon::parse($n->sent_at)->format('d M Y H:i') }}
                </td>

                <!-- AKSI -->
                <td class="p-4 text-center">

                    @if($n->status == 'failed')

                        <form action="{{ route('notifikasi.retry', $n->id) }}"
                            method="POST">
                            @csrf

                            <button type="submit"
                                class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200">
                                Kirim Ulang
                            </button>
                        </form>

                    @else

                        <form action="/notifikasi/{{ $n->id }}"
                            method="POST"
                            onsubmit="return confirm('Hapus notifikasi?')">

                            @csrf
                            @method('DELETE')

                            <button
                                class="w-9 h-9 inline-flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    @endif

                </td>
                </td>

            </tr>

            @empty

            <tr>
                <td colspan="6" class="text-center p-6 text-gray-400">
                    Belum ada notifikasi
                </td>
            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $notifikasi->links() }}
    </div>

</div>

@endsection