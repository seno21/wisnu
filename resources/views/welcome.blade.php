<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PORTAL-BERITA') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-page text-body font-sans antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center">
        <h1 class="text-4xl font-bold">{{ config('app.name') }}</h1>
        <p class="text-muted mt-2">Website Portal CMS

        </p>
        <a href="{{ route('home') }}"
            class="mt-6 bg-primary text-white px-6 py-2 rounded-md font-medium hover:bg-primary-dark transition">Beranda</a>
    </div>
</body>

</html>
