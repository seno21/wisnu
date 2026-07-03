@extends('layouts.admin', ['title' => 'Tambah Post'])

@section('content')
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.posts.index') }}"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-sm font-medium bg-gray-700 text-white hover:bg-gray-600 transition">&larr;
            Kembali</a>
        <h1 class="text-2xl font-bold">Tambah Post</h1>
    </div>

    <div class="max-w-3xl bg-surface border border-border rounded-lg p-6">
        <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" id="postForm">
            @csrf

            <div class="mb-4">
                <label for="title" class="block text-sm text-muted mb-1">Judul</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}"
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
                        <option value="{{ $cat->name }}" {{ old('category') === $cat->name ? 'selected' : '' }}>
                            {{ $cat->name }}</option>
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
                    required>{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="thumbnail" class="block text-sm text-muted mb-1">Thumbnail (opsional, max 2MB)</label>
                <input type="file" name="thumbnail" id="thumbnail"
                    class="w-full text-sm text-muted file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-page file:text-body file:text-sm file:cursor-pointer">
                @error('thumbnail')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm text-muted mb-1">Gambar Post (multiple, max 2MB per gambar)</label>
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
