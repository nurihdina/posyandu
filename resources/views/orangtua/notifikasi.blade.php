@extends('layouts.ortu')

@section('content')

<div class="p-6 max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i class="bi bi-bell text-blue-500"></i>
            Notifikasi
        </h1>
        <p class="text-gray-500 text-sm">
            Riwayat pemberitahuan jadwal imunisasi anak
        </p>
    </div>

    @forelse ($notifikasi as $item)

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-4 hover:shadow-md transition">

            <div class="flex justify-between items-start gap-4">

                <!-- LEFT -->
                <div class="flex gap-3">

                    <!-- ICON (SIDEBAR STYLE) -->
                    <div class="text-lg mt-1 
                        {{ $item->status == 'success' ? 'text-blue-500' : 'text-red-500' }}">
                        
                        <i class="bi {{ $item->status == 'success' ? 'bi-check-circle' : 'bi-exclamation-circle' }}"></i>

                    </div>

                    <!-- TEXT -->
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            {{ $item->judul }}
                        </h3>

                        <p class="text-gray-600 text-sm mt-1">
                            {{ $item->pesan }}
                        </p>

                        <p class="text-xs text-gray-400 mt-2">
                           {{ \Carbon\Carbon::parse($item->sent_at)->format('d M Y • H:i') }}
                        </p>
                    </div>

                </div>

                <!-- STATUS -->
                <span class="
                    text-xs px-3 py-1 rounded-full font-medium
                    {{ $item->status == 'success'
                        ? 'bg-green-100 text-green-600'
                        : 'bg-red-100 text-red-600' }}
                ">
                    {{ $item->status == 'success' ? 'Berhasil' : 'Gagal' }}
                </span>

            </div>

        </div>

    @empty

        <div class="text-center py-16">
            <div class="text-4xl mb-3">🔔</div>
            <p class="text-gray-500">Belum ada notifikasi</p>
        </div>

    @endforelse
    @if($notifikasi->hasPages())
        <div class="mt-6">
            {{ $notifikasi->links() }}
        </div>
    @endif
</div>
@endsection