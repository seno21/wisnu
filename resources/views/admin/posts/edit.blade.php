@extends('layouts.admin', ['title' => 'Edit Post'])

@section('content')
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.posts.index') }}"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-sm font-medium bg-gray-700 text-white hover:bg-gray-600 transition">&larr;
            Kembali</a>
        <h1 class="text-2xl font-bold">Edit Post</h1>
    </div>

    <div class="max-w-3xl bg-surface border border-border rounded-lg p-6">
        <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" id="postForm">
            @csrf
            @method('PATCH')

            <div class="mb-4">
                <label for="title" class="block text-sm text-muted mb-1">Judul</label>
                <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}"
                    class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                    required>
                @error('title')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="category" class="block text-sm text-muted mb-1">Kategori</label>
                <select name="category" id="category"
                    class="w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                    required>
                    @foreach (\App\Models\Category::byType('post')->active()->orderBy('sort_order')->get() as $cat)
                        <option value="{{ $cat->name }}"
                            {{ old('category', $post->category) === $cat->name ? 'selected' : '' }}>{{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="content" class="block text-sm text-muted mb-1">Konten</label>
                <textarea name="content" id="content" rows="10"
                    class="editor w-full bg-page border border-border rounded-md px-3 py-2 text-body focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                    required>{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            @if ($post->thumbnail)
                <div class="mb-4">
                    <p class="text-sm text-muted mb-2">Thumbnail saat ini:</p>
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" class="h-32 rounded">
                </div>
            @endif

            <div class="mb-4">
                <label for="thumbnail" class="block text-sm text-muted mb-1">Thumbnail baru (opsional, max 2MB)</label>
                <input type="file" name="thumbnail" id="thumbnail"
                    class="w-full text-sm text-muted file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-page file:text-body file:text-sm file:cursor-pointer">
                @error('thumbnail')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm text-muted mb-1">Gambar Post</label>

                @if ($post->images->count() > 0)
                    <div class="mb-3 grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach ($post->images as $img)
                            <div class="relative group aspect-video rounded overflow-hidden border border-border bg-page">
                                <img src="{{ asset('storage/' . $img->image) }}" class="w-full h-full object-cover">
                                <div
                                    class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition flex items-center justify-center opacity-0 group-hover:opacity-100">
                                    <label
                                        class="flex items-center gap-1.5 px-2 py-1 text-xs rounded bg-red-500/90 text-white hover:bg-red-600 transition cursor-pointer">
                                        <input type="checkbox" name="delete_images[]" value="{{ $img->id }}"
                                            class="accent-red-500">
                                        Hapus
                                    </label>
                                </div>
                                <div
                                    class="absolute top-1 right-1 bg-black/60 text-white text-[10px] px-1.5 py-0.5 rounded">
                                    #{{ $loop->iteration }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-muted mb-3">Belum ada gambar.</p>
                @endif

                <label class="block text-sm text-muted mb-1">Tambah Gambar Baru (max 2MB per gambar)</label>
                <input type="file" name="images[]" id="imageInput" multiple accept="image/*"
                    class="w-full text-sm text-muted file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-page file:text-body file:text-sm file:cursor-pointer">
                @error('images.*')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <input type="hidden" name="published_at" value="{{ date('Y-m-d') }}">

            <button type="submit"
                class="bg-primary text-white px-6 py-2 rounded-md font-medium hover:bg-primary-dark transition">Simpan</button>
        </form>
    </div>
@endsection
