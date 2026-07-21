<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body class="bg-gray-50">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-bl-50 border-r border-blue-100 min-h-screen">

    <!-- Logo -->
    <div class="p-8 border-b border-blue-100">

    <div class="flex items-center gap-3">

        <i class="bi bi-heart-pulse-fill text-blue-600 text-4xl"></i>

        <div>
            <h1 class="text-3xl font-bold text-blue-700">
                Posyandu
            </h1>

            <p class="text-xs text-gray-400">
                Sistem Informasi Posyandu
            </p>
        </div>

    </div>

</div>

    <nav class="p-4 text-gray-700">

        <!-- DASHBOARD -->
        <a href="/dashboard-kader"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2
           {{ request()->is('dashboard-kader')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100 text-gray-700' }}">

            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <!-- DATA -->
        <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-blue-400">
            Data
        </p>

        <a href="/pendaftaran"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('pendaftaran*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-person-plus"></i>
            <span>Pendaftaran</span>
        </a>

        <a href="/anak"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('anak*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-people"></i>
            <span>Data Balita</span>
        </a>

        <a href="/kehamilan"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('kehamilan*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-heart-pulse"></i>
            <span>Data Ibu Hamil</span>
        </a>

        <!-- PELAYANAN -->
        <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-blue-400">
            Pelayanan
        </p>

        <a href="/pertumbuhan"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('pertumbuhan*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-activity"></i>
            <span>Pertumbuhan Anak</span>
        </a>

        <a href="/pelayanan-anak"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('pelayanan-anak*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-capsule-pill"></i>
            <span>Pelayanan Anak</span>
        </a>

        <!-- IMUNISASI -->
        <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-blue-400">
            Imunisasi
        </p>

        <a href="/jenis-imunisasi"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('jenis-imunisasi*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-shield-check"></i>
            <span>Jenis Imunisasi</span>
        </a>

        <a href="/jadwal"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('jadwal*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-calendar-check"></i>
            <span>Jadwal Imunisasi</span>
        </a>

        <!-- INFORMASI -->
        <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-blue-400">
            Informasi
        </p>

        <a href="/notifikasi"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
           {{ request()->is('notifikasi*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-bell"></i>
            <span>Notifikasi</span>
        </a>

        <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-blue-400">
            Laporan
        </p>
        <a href="/laporan"
        class="flex items-center gap-3 px-4 py-3 rounded-xl
        {{ request()->is('laporan*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Laporan</span>
        </a>

        <!-- AKUN -->
        <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-blue-400">
            Akun
        </p>

        <a href="{{ route('profile.edit') }}"
        class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
        {{ request()->is('profile')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-person-circle"></i>
            <span>Profil Saya</span>
        </a>

    </nav>

</aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col">

        <!-- HEADER -->
       <header class="bg-white border-b border-gray-100 px-8 h-24 flex justify-end items-center shadow-sm">

    <div class="flex items-center gap-4">

        <!-- ROLE -->
        <div class="px-4 py-2 bg-blue-100 text-blue-600 rounded-full text-sm font-medium flex items-center gap-2">
            <i class="bi bi-person-badge"></i>
            Kader
        </div>

        <!-- PEMBATAS -->
        <div class="h-10 border-l border-gray-200"></div>

        <!-- USER -->
        <div class="text-right">
            <p class="text-xs text-gray-400">
                Halo,
            </p>

            <p class="font-semibold text-gray-800">
                {{ auth()->user()->name }}
            </p>
        </div>

        <!-- AVATAR -->
        <div class="relative">
            <div class="w-12 h-12 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold text-lg shadow">
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </div>

            <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
        </div>

        <!-- LOGOUT -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                class="w-12 h-12 rounded-2xl border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-red-50 hover:text-red-500 transition duration-200">

                <i class="bi bi-box-arrow-right text-xl"></i>

            </button>
        </form>

    </div>

</header>
        <!-- CONTENT -->
        <main class="p-6">
            @yield('content')
        </main>

    </div>

</div>
</body>
</html>