<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::with('user')->withCount('images')->latest()->get();
        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|max:200',
            'content' => 'required',
            'category' => 'required|max:100',
            'thumbnail' => 'nullable|image|max:5120',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
            'published_at' => 'nullable|date',
        ]);

        $validated['user_id'] = $request->user()->id;
        $slug = Str::slug($validated['title']);
        $counter = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = Str::slug($validated['title']) . '-' . $counter++;
        }
        $validated['slug'] = $slug;
        $validated['published_at'] = now();

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $post = Post::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $image) {
                $path = $image->store('post-images', 'public');
                $post->images()->create([
                    'image' => $path,
                    'sort_order' => $i,
                ]);
            }
        }

        activity_log(
            $request->user(),
            'create',
            'Post',
            $post->id,
            "Membuat post {$post->title}",
            null,
            $validated,
            $request
        );

        return redirect()->route('admin.posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(Post $post): View
    {
        $post->load('images');
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|max:200',
            'content' => 'required',
            'category' => 'required|max:100',
            'thumbnail' => 'nullable|image|max:5120',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'integer|exists:post_images,id',
            'published_at' => 'nullable|date',
        ]);

        $oldValues = $post->only(['title', 'category', 'content', 'published_at']);
        $slug = Str::slug($validated['title']);
        $counter = 1;
        while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
            $slug = Str::slug($validated['title']) . '-' . $counter++;
        }
        $validated['slug'] = $slug;
        $validated['published_at'] = now();

        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $post->update($validated);

        // Delete removed images
        if ($request->filled('delete_images')) {
            $imagesToDelete = PostImage::whereIn('id', $request->delete_images)
                ->where('post_id', $post->id)
                ->get();
            foreach ($imagesToDelete as $img) {
                Storage::disk('public')->delete($img->image);
                $img->delete();
            }
        }

        // Upload new images
        if ($request->hasFile('images')) {
            $maxOrder = $post->images()->max('sort_order') ?? -1;
            foreach ($request->file('images') as $i => $image) {
                $path = $image->store('post-images', 'public');
                $post->images()->create([
                    'image' => $path,
                    'sort_order' => $maxOrder + 1 + $i,
                ]);
            }
        }

        activity_log(
            $request->user(),
            'update',
            'Post',
            $post->id,
            "Mengupdate post {$post->title}",
            $oldValues,
            $post->only(['title', 'category', 'content', 'published_at']),
            $request
        );

        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        if ($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnail);
        }

        foreach ($post->images as $img) {
            Storage::disk('public')->delete($img->image);
        }

        $oldValues = $post->only(['title', 'category', 'content', 'published_at']);
        $title = $post->title;
        $post->delete();

        activity_log(
            $request->user(),
            'delete',
            'Post',
            $post->id,
            "Menghapus post {$title}",
            $oldValues,
            null,
            $request
        );

        return redirect()->route('admin.posts.index')->with('success', 'Post deleted successfully.');
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'upload' => 'required|image|max:5120',
        ]);

        $path = $request->file('upload')->store('post-images', 'public');

        return response()->json([
            'url' => '/storage/' . $path,
        ]);
    }

    public function deleteImage(Request $request, Post $post, PostImage $image): RedirectResponse
    {
        if ($image->post_id !== $post->id) {
            abort(404);
        }

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Image deleted successfully.');
    }
}
