<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Posyandu App</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#f8fafc] text-gray-800">

    <!-- NAVBAR -->
    <nav class="px-10 py-5 flex justify-between items-center">
        <h1 class="text-lg font-medium tracking-wide flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
            Posyandu
        </h1>

        <div class="space-x-3">
            <a href="/login" class="text-gray-500 hover:text-black transition">
                Login
            </a>
            <a href="/register" class="px-5 py-2 bg-blue-500 text-white rounded-full text-sm hover:bg-blue-600 transition">
                Register
            </a>
        </div>
    </nav>

    <!-- HERO -->
<section class="py-32 px-6 text-center">

    <div class="max-w-2xl mx-auto">

        <!-- label kecil -->
        <p class="text-sm text-blue-500 mb-4 tracking-wide uppercase">
            Sistem Informasi Posyandu
        </p>

        <!-- heading -->
        <h1 class="text-4xl md:text-5xl font-semibold leading-tight mb-6">
            Pantau Kesehatan Anak
            <span class="block text-gray-400">Lebih Mudah & Teratur</span>
        </h1>

        <!-- deskripsi -->
        <p class="text-gray-500 mb-10 leading-relaxed">
            Membantu orang tua dan kader posyandu dalam mengelola data anak,
            jadwal imunisasi, serta notifikasi secara efisien dan terstruktur.
        </p>

        <!-- tombol -->
        <div class="flex justify-center gap-4">

            <a href="/login"
               class="bg-blue-500 text-white px-7 py-3 rounded-full text-sm font-medium hover:bg-blue-600 transition shadow-sm">
                Mulai Sekarang
            </a>

            <a href="#fitur"
               class="px-7 py-3 rounded-full text-sm text-gray-600 border border-gray-200 hover:bg-gray-100 transition">
                Pelajari Fitur
            </a>

        </div>

    </div>

</section>

    <!-- FITUR -->
    <section class="px-6 pb-24">

        <div class="max-w-6xl mx-auto">

            <div class="mb-12">
                <h2 class="text-2xl font-semibold mb-2">Fitur Utama</h2>
                <p class="text-gray-500 text-sm">
                    Dirancang untuk kemudahan dan efisiensi penggunaan
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-2xl border border-gray-100 hover:shadow-lg transition">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 mb-4">
                        👶
                    </div>
                    <h3 class="font-medium mb-2">Data Anak</h3>
                    <p class="text-gray-500 text-sm">
                        Penyimpanan data anak yang aman dan terstruktur
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 hover:shadow-lg transition">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 mb-4">
                        💉
                    </div>
                    <h3 class="font-medium mb-2">Jadwal Imunisasi</h3>
                    <p class="text-gray-500 text-sm">
                        Informasi jadwal imunisasi yang terorganisir
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 hover:shadow-lg transition">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-50 text-green-500 mb-4">
                        🔔
                    </div>
                    <h3 class="font-medium mb-2">Notifikasi</h3>
                    <p class="text-gray-500 text-sm">
                        Pengingat otomatis agar tidak ada jadwal terlewat
                    </p>
                </div>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="text-center py-6 text-gray-400 text-sm">
        © 2026 Posyandu App
    </footer>

</body>
</html>