@extends('layouts.admin')

@section('content')

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">
            Kelola Pengguna
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Manajemen akun admin, kader, dan orang tua
        </p>
    </div>

    <a href="{{ route('users.create') }}"
       class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
        Tambah Pengguna
    </a>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABEL -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Nama</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Role</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $index => $user)

                    <tr class="border-t hover:bg-gray-50">

                        <td class="p-4">
                            {{ $users->firstItem() + $index }}
                        </td>

                        <td class="p-4 font-medium text-gray-800">
                            {{ $user->name }}
                        </td>

                        <td class="p-4 text-gray-600">
                            {{ $user->email }}
                        </td>

                        <td class="p-4">

                            @if($user->role == 'admin')
                                <span class="px-3 py-1 rounded-full text-xs bg-red-100 text-red-600">
                                    Admin
                                </span>

                            @elseif($user->role == 'kader')
                                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-600">
                                    Kader
                                </span>

                            @else
                                <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-600">
                                    Orang Tua
                                </span>
                            @endif

                        </td>

                        <td class="p-4 text-center">
                        <div class="flex justify-center gap-2">

                            <!-- Edit -->
                            <a href="{{ route('users.edit', $user->id) }}"
                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <!-- Hapus -->
                            <form action="{{ route('users.destroy', $user->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-red-500 text-white hover:bg-red-600 transition">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="5"
                            class="text-center p-6 text-gray-400">
                            Tidak ada data pengguna
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $users->links() }}
    </div>

</div>

@endsection