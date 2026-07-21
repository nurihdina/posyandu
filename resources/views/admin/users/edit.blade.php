@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')

<div class="p-6 max-w-2xl mx-auto">

    <!-- Judul -->
    <h1 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
        <i class="bi bi-pencil-square text-blue-500"></i>
        Edit Pengguna
    </h1>

    <!-- Error -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-xl mb-4">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}"
          method="POST"
          class="space-y-5">

        @csrf
        @method('PUT')

        <!-- Nama -->
        <div>
            <label class="block text-sm text-gray-600 mb-2">
                Nama Pengguna
            </label>

            <input type="text"
                   value="{{ $user->name }}"
                   disabled
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-gray-100 text-gray-600">
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm text-gray-600 mb-2">
                Email
            </label>

            <input type="text"
                   value="{{ $user->email }}"
                   disabled
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-gray-100 text-gray-600">
        </div>

        <!-- Role -->
        <div>
            <label class="block text-sm text-gray-600 mb-2">
                Role
            </label>

            <select name="role"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">

                <option value="admin"
                    {{ $user->role == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>

                <option value="kader"
                    {{ $user->role == 'kader' ? 'selected' : '' }}>
                    Kader
                </option>

                <option value="orang_tua"
                    {{ $user->role == 'orang_tua' ? 'selected' : '' }}>
                    Orang Tua
                </option>

            </select>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">

            <a href="{{ route('users.index') }}"
               class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition">
                Kembali
            </a>

            <button type="submit"
                    class="px-6 py-2.5 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition">

                <i class="bi bi-check-circle mr-1"></i>
                Simpan

            </button>

        </div>

    </form>

</div>

@endsection