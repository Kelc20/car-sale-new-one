importScripts('https://www.gstatic.com/firebasejs/10.12.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.12.0/firebase-messaging-compat.js');

firebase.initializeApp({
   apiKey: "AIzaSyAQ5_OyhfVS58rPHl-ciy9Xq2NN3gjhlIc",
   projectId: "vehiclesell-562b3",
   messagingSenderId: "345965431074",
   appId: "1:345965431074:web:2c9fc6b0446e60c345fd7b",
});

const messaging = firebase.messaging();