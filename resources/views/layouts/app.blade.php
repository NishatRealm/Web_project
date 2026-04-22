<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AI TravelMate')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore-compat.js"></script>
</head>
<body>
    <div class="app-shell">
        @yield('content')
    </div>

    @unless (Request::routeIs('login') || Request::routeIs('signup'))
    <nav class="bottom-nav">
        <a href="{{ route('explore') }}" class="{{ Request::routeIs('explore') || Request::routeIs('destination.show') ? 'active' : '' }}">Explore</a>
        <a href="{{ route('planner') }}" class="{{ Request::routeIs('planner') ? 'active' : '' }}">Plan</a>
        <a href="{{ route('chat') }}" class="{{ Request::routeIs('chat') ? 'active' : '' }}">Chat</a>
        <a href="{{ route('journal') }}" class="{{ Request::routeIs('journal') ? 'active' : '' }}">Journal</a>
        <a href="{{ route('profile') }}" class="{{ Request::routeIs('profile') ? 'active' : '' }}">Profile</a>
    </nav>
    @endunless

    <script>
      window.firebaseWebConfig = {
        apiKey: "{{ env('FIREBASE_API_KEY', 'YOUR_FIREBASE_API_KEY') }}",
        authDomain: "{{ env('FIREBASE_AUTH_DOMAIN', 'YOUR_PROJECT.firebaseapp.com') }}",
        projectId: "{{ env('FIREBASE_PROJECT_ID', 'YOUR_PROJECT_ID') }}",
        storageBucket: "{{ env('FIREBASE_STORAGE_BUCKET', 'YOUR_PROJECT.appspot.com') }}",
        messagingSenderId: "{{ env('FIREBASE_MESSAGING_SENDER_ID', 'YOUR_SENDER_ID') }}",
        appId: "{{ env('FIREBASE_APP_ID', 'YOUR_APP_ID') }}",
      };
    </script>
    <script src="{{ asset('js/firebase.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
