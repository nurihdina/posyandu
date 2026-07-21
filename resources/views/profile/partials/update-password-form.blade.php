<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <!-- PASSWORD SAAT INI -->
        <div>
            <label
                for="update_password_current_password"
                class="block mb-2 text-sm font-medium text-gray-700">
                Password Saat Ini
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="w-full px-4 py-3 border border-gray-300 rounded-xl
                       text-gray-700 bg-white
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
            >

            @if($errors->updatePassword->has('current_password'))
                <p class="mt-2 text-sm text-red-500">
                    {{ $errors->updatePassword->first('current_password') }}
                </p>
            @endif
        </div>

        <!-- PASSWORD BARU -->
        <div>
            <label
                for="update_password_password"
                class="block mb-2 text-sm font-medium text-gray-700">
                Password Baru
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="w-full px-4 py-3 border border-gray-300 rounded-xl
                       text-gray-700 bg-white
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
            >

            @if($errors->updatePassword->has('password'))
                <p class="mt-2 text-sm text-red-500">
                    {{ $errors->updatePassword->first('password') }}
                </p>
            @endif
        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div>
            <label
                for="update_password_password_confirmation"
                class="block mb-2 text-sm font-medium text-gray-700">
                Konfirmasi Password Baru
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="w-full px-4 py-3 border border-gray-300 rounded-xl
                       text-gray-700 bg-white
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       focus:border-blue-500 transition"
            >
        </div>

        <!-- BUTTON -->
        <div class="flex items-center gap-4 pt-2">

            <button
                type="submit"
                class="px-6 py-3 bg-blue-500 text-white font-medium
                       rounded-xl hover:bg-blue-600 transition shadow-sm">
                <i class="bi bi-shield-check mr-2"></i>
                Ganti Password
            </button>

            @if (session('status') === 'password-updated')
                <span class="text-sm text-green-600">
                    <i class="bi bi-check-circle-fill mr-1"></i>
                    Password berhasil diperbarui.
                </span>
            @endif

        </div>

    </form>
</section>