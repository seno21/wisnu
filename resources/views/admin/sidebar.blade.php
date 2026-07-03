<aside
    class="fixed md:sticky top-0 left-0 z-40 h-dvh w-64 bg-surface border-r border-border flex flex-col transition-transform duration-300 ease-in-out -translate-x-full md:translate-x-0"
    :class="{ 'translate-x-0': sidebarOpen }">
    <div class="flex items-center justify-between p-6">
        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold tracking-tight text-body">PORTAL-BERITA</a>
        <button @click="sidebarOpen = false"
            class="md:hidden p-1 rounded-md text-muted hover:text-body hover:bg-page transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 px-4 pb-6 space-y-1 text-sm overflow-y-auto">
        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-md transition-all duration-200 ease-in-out {{ request()->routeIs('admin.dashboard') ? 'bg-page text-body font-medium border-l-2 border-primary' : 'text-muted hover:bg-page hover:text-body' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span>Dashboard</span>
        </a>

        @if (auth()->user()?->hasPermission('posts'))
            <a href="{{ route('admin.posts.index') }}"
                class="flex items-center gap-3 px-3 py-2 rounded-md transition-all duration-200 ease-in-out {{ request()->routeIs('admin.posts.*') ? 'bg-page text-body font-medium border-l-2 border-primary' : 'text-muted hover:bg-page hover:text-body' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                <span>Posts</span>
            </a>
        @endif

        @if (auth()->user()?->hasPermission('users') ||
                auth()->user()?->hasPermission('logs') ||
                auth()->user()?->hasPermission('categories'))
            <hr class="border-border my-2">
        @endif

        @if (auth()->user()?->hasPermission('users'))
            <a href="{{ route('admin.users.index') }}"
                class="flex items-center gap-3 px-3 py-2 rounded-md transition-all duration-200 ease-in-out {{ request()->routeIs('admin.users.*') ? 'bg-page text-body font-medium border-l-2 border-primary' : 'text-muted hover:bg-page hover:text-body' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span>Manajemen User</span>
            </a>
        @endif

        @if (auth()->user()?->hasPermission('logs'))
            <a href="{{ route('admin.logs.index') }}"
                class="flex items-center gap-3 px-3 py-2 rounded-md transition-all duration-200 ease-in-out {{ request()->routeIs('admin.logs.*') ? 'bg-page text-body font-medium border-l-2 border-primary' : 'text-muted hover:bg-page hover:text-body' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Log Aktivitas</span>
            </a>
        @endif
    </nav>

    <div class="px-4 pb-6 pt-3 mt-auto bg-surface">
        <hr class="border-border mb-3">
        <a href="{{ route('home') }}" target="_blank"
            class="flex items-center gap-3 px-3 py-2 rounded-md text-sm transition-all duration-200 ease-in-out text-muted hover:bg-page hover:text-body">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            <span>Lihat Website</span>
        </a>
        <a href="{{ route('admin.about') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-md text-sm transition-all duration-200 ease-in-out {{ request()->routeIs('admin.about') ? 'bg-page text-body font-medium border-l-2 border-primary' : 'text-muted hover:bg-page hover:text-body' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Tentang Aplikasi</span>
        </a>
    </div>
</aside>
