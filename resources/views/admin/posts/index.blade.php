@extends('layouts.admin', ['title' => 'Posts'])

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-sm font-medium bg-gray-700 text-white hover:bg-gray-600 transition">&larr; Kembali</a>
        <h1 class="text-2xl font-bold">Posts</h1>
    </div>
    <a href="{{ route('admin.posts.create') }}" class="bg-primary text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-primary-dark transition self-start sm:self-auto">+ Tambah Post</a>
</div>

<div class="bg-surface border border-border rounded-lg overflow-x-auto">
    <table class="w-full text-sm min-w-[500px]">
        <thead>
            <tr class="bg-surface text-body border-b border-border">
                <th class="text-left px-5 py-3">Judul</th>
                <th class="text-left px-5 py-3">Kategori</th>
                <th class="text-center px-5 py-3">Gambar</th>
                <th class="text-left px-5 py-3">Tanggal</th>
                <th class="text-right px-5 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
@forelse($posts as $post)
                <tr class="border-b border-border hover:bg-page">
                    <td class="px-5 py-3">{{ $post->title }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 rounded border border-border text-xs">{{ ucfirst($post->category) }}</span>
                    </td>
                    <td class="px-5 py-3 text-center text-muted text-xs">{{ $post->images_count }} gambar</td>
                    <td class="px-5 py-3 text-muted">{{ $post->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-muted hover:text-body transition mr-3">Edit</a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Hapus post ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-muted hover:text-body transition">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-muted">Belum ada post.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
