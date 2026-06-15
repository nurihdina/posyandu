<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Posyandu App</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-blue-600 text-white flex flex-col">
        <div class="p-5 text-2xl font-bold border-b border-blue-500">
            🏥 Posyandu
        </div>

        <nav class="flex-1 p-4 space-y-2">

            <a href="/dashboard-orangtua"
               class="block p-3 rounded-lg hover:bg-blue-500 transition">
                📊 Dashboard
            </a>

        <a href="{{ route('orangtua.notifikasi') }}" 
   class="block p-3 rounded-lg hover:bg-blue-500 transition">
    🔔 Notifikasi
</a>

            <a href="{{ route('orangtua.anak') }}"
               class="block p-3 rounded-lg hover:bg-blue-500 transition">
                👶 Data Anak
            </a>

             <a href="{{ route('orangtua.jadwal') }}" 
                class="block p-3 rounded-lg hover:bg-blue-500 transition">
        💉 Jadwal Imunisasi
    </a>
        </nav>

        <div class="p-4 border-t border-blue-500">
            <form method="POST" action="/logout">
                @csrf
                <button class="w-full text-left p-2 hover:bg-blue-500 rounded">
                    🚪 Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 flex flex-col">

        {{-- NAVBAR --}}
        <header class="bg-white shadow p-4 flex justify-between items-center">

            <h1 class="text-lg font-semibold text-gray-700">
                Dashboard Orang Tua
            </h1>

            <div class="flex items-center gap-3">
                <span class="text-gray-600">
                    {{ auth()->user()->name }}
                </span>

                <div class="w-8 h-8 bg-blue-500 text-white flex items-center justify-center rounded-full">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>

        </header>

        {{-- CONTENT --}}
        <main class="p-6 overflow-y-auto">
            @yield('content')
        </main>

    </div>

</div>
<script type="module">
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
import { getMessaging, getToken } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-messaging.js";

const firebaseConfig = {
    apiKey: "AIzaSyBrYlyn4FypRkmBrMQ1rSELDH5hzb6Yac8",
    authDomain: "posyandu-app-348db.firebaseapp.com",
    projectId: "posyandu-app-348db",
    messagingSenderId: "81787773357",
    appId: "1:81787773357:web:f91e21cfdf91b5d72b8124"
};

const app = initializeApp(firebaseConfig);
const messaging = getMessaging(app);

// 🔥 REGISTER SERVICE WORKER
navigator.serviceWorker.register('/firebase-messaging-sw.js')
.then((registration) => {
    console.log("Service Worker berhasil");

    Notification.requestPermission().then((permission) => {
        if (permission === "granted") {

            getToken(messaging, {
                serviceWorkerRegistration: registration
            }).then((token) => {

                console.log("TOKEN:", token);

                fetch('/save-token', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ token: token })
                });

            }).catch((err) => {
                console.log("ERROR TOKEN:", err);
            });

        }
    });
});
</script>
    </body>
</html>
