@extends('layouts.ortu')

@section('title', 'Dashboard Orang Tua')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-3xl p-8 mb-8">

    <h1 class="text-3xl font-bold text-gray-800">
        Selamat datang 
    </h1>

    <p class="text-gray-600 mt-2">
        Pantau jadwal imunisasi dan kesehatan anak dengan mudah.
    </p>

</div>

    <!-- MENU -->
    <div class="grid md:grid-cols-2 gap-5">

        <!-- DATA ANAK -->
        <a href="{{ route('orangtua.anak') }}"
           class="bg-white p-6 rounded-2xl border border-gray-100 hover:shadow transition">

            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i class="bi bi-person text-blue-500"></i>
                Data Anak
            </h3>

            <p class="text-gray-500 text-sm mt-1">
                Lihat data anak
            </p>

        </a>

        <!-- JADWAL -->
        <a href="{{ route('orangtua.jadwal') }}"
           class="bg-white p-6 rounded-2xl border border-gray-100 hover:shadow transition">

            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i class="bi bi-calendar-check text-blue-500"></i>
                Jadwal Imunisasi
            </h3>

            <p class="text-gray-500 text-sm mt-1">
                Lihat jadwal imunisasi
            </p>

        </a>

    </div>

    <!-- NOTIFIKASI (TETAP ADA) -->
    <div class="bg-white rounded-2xl border border-gray-100 p-5">

        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="bi bi-bell text-blue-500"></i>
            Riwayat Notifikasi
        </h3>

        @if(isset($notifikasi) && count($notifikasi) > 0)

            <div class="space-y-3">

                @foreach($notifikasi as $n)
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">

                    <p class="font-semibold text-gray-800">
                        {{ $n->judul }}
                    </p>

                    <p class="text-gray-500 text-sm">
                        {{ $n->pesan }}
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        {{ \Carbon\Carbon::parse($n->created_at)->format('d M Y H:i') }}
                    </p>

                </div>
                @endforeach

            </div>

        @else
            <p class="text-gray-400 italic text-sm">
                Belum ada notifikasi
            </p>
        @endif

    </div>

</div>

@endsection

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
    import { getMessaging, getToken } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-messaging.js";

    const firebaseConfig = {
        apiKey: "AIzaSyBrYlyn4FypRkmBrMQ1rSELDH5hzb6Yac8",
        authDomain: "posyandu-app-348db.firebaseapp.com",
        projectId: "posyandu-app-348db",
        messagingSenderId: "81787773357",
        appId: "1:81787773357:web:f91e21cfdf91b5d72b8124"
    };

    const app = initializeApp(firebaseConfig);
    const messaging = getMessaging(app);

    
    Notification.requestPermission().then((permission) => {
        console.log("IZIN:", permission);

        if (permission === "granted") {
            getToken(messaging, {
                vapidKey: "BCkuNyPXmDS3UWxMI0TBSwSyiATlcHPpbhcnGjpDFmQZXdZysIBefoyybcsnIFUSuTTn1xFOdFGZyKHhnMhdixQ"
            }).then((currentToken) => {

                if (currentToken) {
                    console.log("TOKEN:", currentToken);

                    fetch('/save-token', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ token: currentToken })
                    });

                } else {
                    console.log("Token tidak tersedia");
                }

            }).catch((err) => {
                console.log("ERROR TOKEN:", err);
            });
        }
    });
</script>