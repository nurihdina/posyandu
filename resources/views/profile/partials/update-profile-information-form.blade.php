<section>
    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <!-- NAMA -->
        <div>
            <label for="name" class="block mb-2 text-sm font-medium text-gray-700">
                Nama
            </label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autocomplete="name"
                class="w-full px-4 py-3 border border-gray-300 rounded-xl
                       text-gray-700 bg-white
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
            >

            @error('name')
                <p class="mt-2 text-sm text-red-500">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- EMAIL -->
        <div>
            <label for="email" class="block mb-2 text-sm font-medium text-gray-700">
                Email
            </label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                class="w-full px-4 py-3 border border-gray-300 rounded-xl
                       text-gray-700 bg-white
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
            >

            @error('email')
                <p class="mt-2 text-sm text-red-500">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- BUTTON -->
        <div class="flex items-center gap-4 pt-2">
            <button
                type="submit"
                class="px-6 py-3 bg-blue-500 text-white font-medium
                       rounded-xl hover:bg-blue-600 transition shadow-sm">
                <i class="bi bi-check-circle mr-2"></i>
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-sm text-green-600">
                    <i class="bi bi-check-circle-fill mr-1"></i>
                    Profil berhasil diperbarui.
                </span>
            @endif
        </div>

    </form>
</section>