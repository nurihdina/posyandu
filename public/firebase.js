console.log("firebase jalan");
const firebaseConfig = {
  apiKey: "AIzaSyAgXRI_o0paTgxegdi6DQeTOhvt4gbJMbM",
  messagingSenderId: "988755904187",
  projectId: "posyandu-notif",
  appId: "1:988755904187:web:e778f43030e843017b4b9e"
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

