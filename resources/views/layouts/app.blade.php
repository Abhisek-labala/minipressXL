<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Evonile — Availability Poster Studio')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/evonil_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/evonil_logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/evonil_logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @yield('content')
    @stack('scripts')
</body>
</html>
