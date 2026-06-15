<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex items-center justify-center px-6 relative">

    <!-- background soft -->
    <div class="absolute w-72 h-72 bg-blue-100 rounded-full blur-3xl opacity-30 top-10 left-10"></div>
    <div class="absolute w-72 h-72 bg-green-100 rounded-full blur-3xl opacity-30 bottom-10 right-10"></div>

    <div class="relative z-10 w-full max-w-md">

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">

            <!-- TITLE -->
            <div class="text-center mb-6">
                <h1 class="text-xl font-semibold text-gray-800">DAFTAR AKUN</h1>
                <p class="text-sm text-gray-400">Buat akun Posyandu</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- NAME -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Nama</label>
                    <input type="text" name="name" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">

                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- EMAIL -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Email</label>
                    <input type="email" name="email" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">

                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">

                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CONFIRM PASSWORD -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">

                    <!-- SHOW PASSWORD -->
                    <label class="flex items-center gap-2 mt-2 text-sm text-gray-500">
                        <input type="checkbox" onclick="togglePassword()" class="accent-blue-500">
                        Tampilkan password
                    </label>

                    @error('password_confirmation')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ROLE -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Pilih Role</label>
                    <select name="role"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        <option value="orang_tua">Orang Tua</option>
                        <option value="kader">Kader</option>
                    </select>
                </div>

                <!-- BUTTON -->
                <button
                    class="w-full bg-blue-500 text-white py-3 rounded-xl text-sm font-medium hover:bg-blue-600 transition">
                    Daftar
                </button>

            </form>

            <!-- LOGIN LINK -->
            <p class="text-center text-sm text-gray-400 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-500 hover:underline">
                    Login
                </a>
            </p>

        </div>

    </div>

    <!-- SCRIPT -->
    <script>
        function togglePassword() {
            const pass = document.getElementById("password");
            const confirm = document.getElementById("password_confirmation");

            if (pass.type === "password") {
                pass.type = "text";
                confirm.type = "text";
            } else {
                pass.type = "password";
                confirm.type = "password";
            }
        }
    </script>

</body>
</html>