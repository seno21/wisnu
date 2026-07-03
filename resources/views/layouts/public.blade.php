<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PORTAL-BERITA') }} - @yield('title', 'Website RT')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-page text-body font-sans antialiased">
    @include('components.navbar')

    <main class="min-h-screen">
        @yield('content')
    </main>

    @include('components.footer')
</body>

</html>
