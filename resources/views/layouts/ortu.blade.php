<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orang Tua</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body class="bg-gray-50">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-bl-50 border-r border-blue-100 min-h-screen">

    <!-- LOGO -->
    <div class="p-8 border-b border-gray-100">
    <div class="flex items-center gap-4">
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
        <a href="/dashboard-orangtua"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2
           {{ request()->is('dashboard-orangtua')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <!-- DATA -->
        <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-blue-400">
            Data
        </p>

        <a href="{{ route('orangtua.anak') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('orangtua/anak*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-people"></i>
            <span>Data Anak</span>
        </a>

        <a href="/orangtua/kehamilan"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('orangtua/kehamilan*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-heart-pulse"></i>
            <span>Data Kehamilan</span>
        </a>

        <!-- PELAYANAN -->
        <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-blue-400">
            Pelayanan
        </p>

        <a href="/orangtua/pertumbuhan"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('orangtua/pertumbuhan*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-activity"></i>
            <span>Pertumbuhan Anak</span>
        </a>

        <a href="/orangtua/pelayanan-anak"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('orangtua/pelayanan-anak*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-capsule-pill"></i>
            <span>Pelayanan Anak</span>
        </a>

        <!-- IMUNISASI -->
        <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-blue-400">
            Imunisasi
        </p>

        <a href="/orangtua/jadwal"
           class="flex items-center gap-3 px-4 py-3 rounded-xl mb-1
           {{ request()->is('orangtua/jadwal*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-calendar-check"></i>
            <span>Jadwal Imunisasi</span>
        </a>

        <!-- INFORMASI -->
        <p class="mt-6 mb-2 px-4 text-xs font-bold uppercase text-blue-400">
            Informasi
        </p>

        <a href="/orangtua/notifikasi"
           class="flex items-center gap-3 px-4 py-3 rounded-xl
           {{ request()->is('orangtua/notifikasi*')
                ? 'bg-blue-500 text-white shadow'
                : 'hover:bg-blue-100' }}">

            <i class="bi bi-bell"></i>
            <span>Notifikasi</span>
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
    <div class="flex items-center gap-5">

        <!-- ROLE -->
        <!-- ROLE -->
<div class="px-4 py-2 bg-blue-100 text-blue-600 rounded-full text-sm font-medium flex items-center gap-2">
    <i class="bi bi-person-badge"></i>
    Orang Tua
</div>

<!-- GARIS -->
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

    <!-- indikator online -->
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
<script type="module">
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
import {
    getMessaging,
    getToken,
    isSupported
} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-messaging.js";

const firebaseConfig = {
    apiKey: "AIzaSyBrYlyn4FypRkmBrMQ1rSELDH5hzb6Yac8",
    authDomain: "posyandu-app-348db.firebaseapp.com",
    projectId: "posyandu-app-348db",
    messagingSenderId: "81787773357",
    appId: "1:81787773357:web:f91e21cfdf91b5d72b8124"
};

window.addEventListener("load", async () => {

    console.log("===== FIREBASE START =====");

    // Browser support
    if (!(await isSupported())) {
        console.error("Firebase Messaging tidak didukung browser ini");
        return;
    }

    if (!("serviceWorker" in navigator)) {
        console.error("Service Worker tidak didukung");
        return;
    }

    try {

        // Inisialisasi Firebase
        const app = initializeApp(firebaseConfig);

        const messaging = getMessaging(app);

        console.log("Firebase OK");
        console.log("Messaging:", messaging);

        // Register SW
        const registration = await navigator.serviceWorker.register("/firebase-messaging-sw.js");

        await navigator.serviceWorker.ready;

        console.log("Service Worker aktif");
        console.log(registration);

        // Cek subscription lama
        const subscription = await registration.pushManager.getSubscription();

        console.log("Subscription Lama:");
        console.log(subscription);

        // Permission
        const permission = await Notification.requestPermission();

        console.log("Permission:", permission);

        if (permission !== "granted") {
            console.error("User menolak notifikasi");
            return;
        }

        console.log("Mengambil Token...");

        const currentToken = await getToken(messaging, {
            vapidKey: "BCkuNyPXmDS3UWxMI0TBSwSyiATlcHPpbhcnGjpDFmQZXdZysIBefoyybcsnIFUSuTTn1xFOdFGZyKHhnMhdixQ",
            serviceWorkerRegistration: registration
        });

        console.log("TOKEN:");
        console.log(currentToken);

        if (!currentToken) {
            console.error("Token kosong");
            return;
        }

        const response = await fetch("/save-token", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                token: currentToken
            })
        });

        console.log("Status Save Token:", response.status);

        const result = await response.json();

        console.log("Response Laravel:");
        console.log(result);

    } catch (err) {

        console.error("===== ERROR =====");

        console.error(err);

        console.error("Name:", err.name);

        console.error("Message:", err.message);

        console.error("Stack:", err.stack);

        console.error("JSON:", JSON.stringify(err));

    }

});
</script>
</body>
</html>