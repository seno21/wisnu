@extends('layouts.public', ['title' => 'Struktur Organisasi'])

@section('content')
    <section class="relative overflow-hidden py-20">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/10 via-transparent to-page/80 pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight">Struktur Organisasi</h1>
            <p class="mt-4 text-lg text-muted max-w-2xl mx-auto">Susunan kepengurusan
                {{ config('app.name', 'PORTAL-BERITA') }}
                periode saat ini</p>
            <div class="w-20 h-1 bg-primary mx-auto mt-6 rounded-full"></div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        @if ($teams->count())
            <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($teams as $team)
                    <div
                        class="bg-surface border border-border rounded-xl p-6 text-center hover:border-primary/40 transition group">
                        <div
                            class="w-24 h-24 mx-auto rounded-full overflow-hidden border-2 border-primary/20 group-hover:border-primary/50 transition">
                            @if ($team->photo)
                                <img src="{{ asset('storage/' . $team->photo) }}" alt="{{ $team->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <div
                                    class="w-full h-full bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                                    <span
                                        class="text-2xl font-bold text-primary">{{ strtoupper(substr($team->name, 0, 1)) }}</span>
                                </div>
                            @endif
                        </div>
                        <h3 class="mt-4 font-semibold text-lg">{{ $team->name }}</h3>
                        <p class="text-sm text-muted mt-1">{{ $team->position }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16 text-muted">
                <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <p class="text-lg">Belum ada data struktur organisasi.</p>
            </div>
        @endif
    </section>
@endsection
