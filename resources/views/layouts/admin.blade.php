<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
    <a href="/dashboard-admin"
       class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2
       {{ request()->is('dashboard-admin')
            ? 'bg-blue-800 text-white shadow'
            : 'hover:bg-blue-100 text-gray-700' }}">

        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <!-- USER -->
    <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-gray-400">
        Manajemen
    </p>

    <a href="{{ route('users.index') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2
       {{ request()->is('users*')
            ? 'bg-blue-800 text-white shadow'
            : 'hover:bg-blue-100 text-gray-700' }}">

        <i class="bi bi-people"></i>
        <span>Kelola Pengguna</span>
    </a>

    <a href="{{ route('admin.rekapan') }}"
   class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-100">
    <i class="bi bi-bar-chart"></i>
    <span>Rekapan</span>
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
            Admin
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