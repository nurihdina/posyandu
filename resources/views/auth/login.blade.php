<!DOCTYPE html>
<html>
<head>
    <title>Login Posyandu</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-blue-100 flex items-center justify-center px-4 relative overflow-hidden">

    <!-- Background -->
    <div class="absolute w-80 h-80 bg-blue-200 rounded-full blur-3xl opacity-20 -top-10 -left-10"></div>
    <div class="absolute w-80 h-80 bg-cyan-200 rounded-full blur-3xl opacity-20 -bottom-10 -right-10"></div>

    <!-- Card Login -->
    <div class="relative z-10 w-full max-w-md">

        <div class="bg-white/90 backdrop-blur-md p-10 rounded-3xl shadow-2xl border border-white">

            <!-- Logo -->
            <div class="text-center mb-8">

                <div class="w-20 h-20 mx-auto rounded-full bg-blue-100 flex items-center justify-center shadow-md mb-4">

                    <i class="bi bi-heart-pulse-fill text-blue-600 text-4xl"></i>

                </div>

                <h1 class="text-3xl font-bold text-gray-800">
                    Login Posyandu
                </h1>

                <p class="text-gray-500 mt-2">
                    Masuk untuk melanjutkan ke sistem
                </p>

            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>

                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        Email
                    </label>

                    <div class="relative">

                        <i class="bi bi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="Masukkan email"
                            class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">

                    </div>

                    @error('email')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Password -->
                <div>

                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        Password
                    </label>

                    <div class="relative">

                        <i class="bi bi-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                        <input
                            type="password"
                            name="password"
                            required
                            placeholder="Masukkan password"
                            class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">

                    </div>

                    @error('password')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Remember -->
                <div class="flex items-center justify-between text-sm">

                    <label class="flex items-center gap-2 text-gray-500">

                        <input type="checkbox"
                               name="remember"
                               class="accent-blue-600">

                        Ingat saya

                    </label>

                    <a href="#"
                       class="text-blue-600 hover:underline">
                        Lupa password?
                    </a>

                </div>

                <!-- Button -->
                <button
                    type="submit"
                    class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-lg transition duration-300">

                    <i class="bi bi-box-arrow-in-right mr-2"></i>
                    Masuk

                </button>

                <!-- Register -->
                <p class="text-center text-sm text-gray-500">

                    Belum punya akun?

                    <a href="{{ route('register') }}"
                       class="text-blue-600 font-semibold hover:underline">

                        Daftar

                    </a>

                </p>

            </form>

        </div>

    </div>

</body>
</html>