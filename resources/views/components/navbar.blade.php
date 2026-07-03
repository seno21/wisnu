<nav class="bg-gradient-to-r from-[#ca2c3c] to-[#e17d3d]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <a href="{{ url('/') }}"
                class="text-xl font-bold tracking-tight text-white">{{ config('app.name', 'PORTAL-BERITA') }}</a>

            <div class="hidden md:flex items-center gap-6 text-sm">
                <a href="{{ url('/') }}" class="text-white/80 hover:text-white transition">Beranda</a>
                <a href="{{ url('/pengumuman') }}" class="text-white/80 hover:text-white transition">Berita</a>
                {{-- <a href="{{ url('/gallery') }}" class="text-white/80 hover:text-white transition">Gallery</a>
                <a href="{{ url('/struktur') }}" class="text-white/80 hover:text-white transition">Struktur</a>
                <a href="{{ url('/kontak') }}" class="text-white/80 hover:text-white transition">Kontak</a> --}}

                @auth
                    <a href="{{ route('admin.dashboard') }}"
                        class="bg-white text-[#ca2c3c] px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-100 transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-white text-[#ca2c3c] px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-100 transition">Login</a>
                @endauth
            </div>

            <button id="mobile-menu-btn" class="md:hidden text-white p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-2">
            <a href="{{ url('/') }}" class="block text-white/80 hover:text-white transition py-1">Beranda</a>
            <a href="{{ url('/pengumuman') }}" class="block text-white/80 hover:text-white transition py-1">Berita</a>
            {{-- <a href="{{ url('/gallery') }}" class="block text-white/80 hover:text-white transition py-1">Gallery</a>
            <a href="{{ url('/struktur') }}" class="block text-white/80 hover:text-white transition py-1">Struktur</a>
            <a href="{{ url('/kontak') }}" class="block text-white/80 hover:text-white transition py-1">Kontak</a> --}}
            @auth
                <a href="{{ route('admin.dashboard') }}"
                    class="block bg-white text-[#ca2c3c] px-4 py-2 rounded-md text-sm font-medium text-center hover:bg-gray-100 transition">Dashboard</a>
            @else
                <a href="{{ route('login') }}"
                    class="block bg-white text-[#ca2c3c] px-4 py-2 rounded-md text-sm font-medium text-center hover:bg-gray-100 transition">Login</a>
            @endauth
        </div>
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
