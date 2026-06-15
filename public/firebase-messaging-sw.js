importScripts('https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.12.2/firebase-messaging-compat.js');

firebase.initializeApp({
  apiKey: "AIzaSyBrYlyn4FypRkmBrMQ1rSELDH5hzb6Yac8",
  authDomain: "posyandu-app-348db.firebaseapp.com",
  projectId: "posyandu-app-348db",
  messagingSenderId: "81787773357",
  appId: "1:81787773357:web:f91e21cfdf91b5d72b8124"
});

// 🔥 HANYA PAKAI INI
self.addEventListener('push', function(event) {

    console.log("Push event:", event);

    let data = {};

    try {
        data = event.data.json();
    } catch (e) {
        console.error("Push error:", e);
    }

    const title =
        data.data?.title ||
        data.notification?.title ||
        "Notifikasi";

    const body =
        data.data?.body ||
        data.notification?.body ||
        "";

    event.waitUntil(

    self.registration.getNotifications().then(function(notifications) {

        notifications.forEach(function(notification) {
            notification.close();
        });

        return self.registration.showNotification(title, {
            body: body,
            icon: '/icon.png',
            tag: 'jadwal-imunisasi'
        });

    })

);

})