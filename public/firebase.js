console.log("firebase jalan");
const firebaseConfig = {
  apiKey: "AIzaSyBrYlyn4FypRkmBrMQ1rSELDH5hzb6Yac8",
  messagingSenderId: "81787773357",
  projectId: "posyandu-app-348db",
  appId: "1:81787773357:web:f91e21cfdf91b5d72b8124"
};

firebase.initializeApp(firebaseConfig);
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('/firebase-messaging-sw.js')
    .then(function(registration) {
      console.log('Service Worker berhasil didaftarkan:', registration);
    })
    .catch(function(error) {
      console.log('Service Worker gagal:', error);
    });
}
const messaging = firebase.messaging();

Notification.requestPermission().then(permission => {
  if (permission === "granted") {
   navigator.serviceWorker.ready.then(function(registration) {
  messaging.getToken({
    vapidKey: "BJtjYe-WgTVbUlZB57Bm-38a96iIM5wZ_Herm2F_fOqMY1MRwPOD0wT2fNfEN0lqKkRbH9b0YD2NdkI-l-WEWnI",
    serviceWorkerRegistration: registration
  }).then((token) => {

    console.log("TOKEN:", token);

    fetch("/save-token", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ token: token })
    });

  }).catch((err) => {
        console.log("ERROR TOKEN:", err);
});
});
  }
});
messaging.onMessage((payload) => {
  
    console.log("Pesan diterima:", payload);

    const title = payload.notification.title;
    const options = {
        body: payload.notification.body
    };

    // 🔥 INI YANG MEMUNCULKAN NOTIF
    new Notification(title, options);
});

