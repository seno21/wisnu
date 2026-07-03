<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PORTAL-BERITA') }} - @yield('title', 'Admin')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .ck-editor__editable {
            min-height: 300px;
        }
    </style>
    @php
        $flashMsgs = [];
        if (session('success')) {
            $flashMsgs[] = ['type' => 'success', 'text' => session('success')];
        }
        if (session('error')) {
            $flashMsgs[] = ['type' => 'error', 'text' => session('error')];
        }
    @endphp
    @if ($flashMsgs)
        <script>
            window.flashMessages = @json($flashMsgs)
        </script>
    @endif
</head>

<body class="bg-page text-body font-sans antialiased" x-data="{ sidebarOpen: false }">
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-black/50 md:hidden transition-opacity">
    </div>

    <div class="flex min-h-screen">
        @include('admin.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('layouts.navigation')

            <main class="flex-1 p-4 md:p-6">
                @include('components.alert')
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>

</html>
