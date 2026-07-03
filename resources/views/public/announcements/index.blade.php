@extends('layouts.public', ['title' => 'Pengumuman'])

@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold">Pengumuman</h1>
        <p class="mt-2 text-muted mb-8">Informasi terkini berita bola</p>

        <div class="space-y-4">
            @forelse($posts as $post)
                <a href="{{ url('/pengumuman/' . $post->slug) }}"
                    class="block bg-surface border border-border rounded-lg p-6 hover:border-muted transition">
                    <div class="flex items-center gap-3 text-sm text-muted mb-2">
                        <span>{{ $post->published_at->format('d M Y') }}</span>
                        <span class="px-2 py-0.5 rounded border border-border text-xs">{{ ucfirst($post->category) }}</span>
                    </div>
                    <h2 class="text-lg font-semibold">{{ $post->title }}</h2>
                    <p class="mt-2 text-sm text-muted line-clamp-3 leading-relaxed">
                        {{ strip_tags(Str::limit($post->content, 200)) }}</p>
                </a>
            @empty
                <p class="text-muted">Belum ada pengumuman.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
