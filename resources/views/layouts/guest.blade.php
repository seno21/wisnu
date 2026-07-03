<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'PORTAL-BERITA') }} — {{ $title ?? 'Login' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#ca2c3c] to-[#e17d3d] p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 md:p-10">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold tracking-tight text-[#ca2c3c]">{{ config('app.name', 'PORTAL-BERITA') }}
                </h1>
                <p class="text-gray-500 text-sm mt-2">Terupdate dan Terpercaya</p>
            </div>
            {{ $slot }}
        </div>
    </div>
</body>

</html>
