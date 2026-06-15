<!DOCTYPE html>
<html>
<head>
    <title>Login Posyandu</title>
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

    <!-- CARD -->
    <div class="relative z-10 w-full max-w-md">

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">

            <!-- HEADER -->
            <div class="text-center mb-8">
                <h1 class="text-xl font-semibold text-gray-800">
                    LOGIN POSYANDU
                </h1>
                <p class="text-sm text-gray-400 mt-2">
                    Masuk untuk melanjutkan
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- EMAIL -->
                <div>
                    <label class="block text-sm text-gray-500 mb-2">Email</label>

                    <div class="relative">
                        <input type="email" name="email"
                            placeholder="Masukkan email anda"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                </div>

                <!-- PASSWORD -->
               <div>
    <label class="block text-sm text-gray-500 mb-2">Password</label>

    <div class="relative">
        <input type="password" name="password"
            placeholder="Masukkan password"
            autocomplete="current-password"
            class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
    </div>
</div>

                <!-- REMEMBER -->
                <div class="flex items-center justify-between text-sm text-gray-500">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" class="accent-blue-500">
                        Ingat saya
                    </label>

                    <a href="#" class="text-blue-500 hover:underline">
                        Lupa?
                    </a>
                </div>

                <!-- BUTTON -->
                <button type="submit"
                    class="w-full bg-blue-500 text-white py-3 rounded-xl text-sm font-medium hover:bg-blue-600 transition">
                    Masuk
                </button>

                <!-- REGISTER -->
                <p class="text-center text-sm text-gray-400">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-blue-500 hover:underline">
                        Daftar
                    </a>
                </p>

            </form>

        </div>

    </div>
</body>
</html>