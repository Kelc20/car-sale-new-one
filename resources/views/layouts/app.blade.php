<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
<script type="module">
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";
import { getMessaging, getToken } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-messaging.js";


const firebaseConfig = {
  apiKey: "AIzaSyAQ5_OyhfVS58rPHl-ciy9Xq2NN3gjhlIc",
  authDomain: "vehiclesell-562b3.firebaseapp.com",
  projectId: "vehiclesell-562b3",
  storageBucket: "vehiclesell-562b3.firebasestorage.app",
  messagingSenderId: "345965431074",
  appId: "1:345965431074:web:2c9fc6b0446e60c345fd7b",
  measurementId: "G-52TVSRE3HN"
};


// Initialize Firebase
const app = initializeApp(firebaseConfig);
const messaging = getMessaging(app);

// Ask browser permission
Notification.requestPermission().then((permission) => {
  if (permission === "granted") {
    getToken(messaging, {
      vapidKey: "uOgsNnXuuehuH2oFpLqsyNMS8jJGoyyzoJvsw8F-nRc"
    }).then((currentToken) => {
      console.log("FCM Token:", currentToken);
    });
  }
});
</script>
        
    </body>
</html>
