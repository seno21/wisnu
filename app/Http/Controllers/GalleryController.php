<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $galleries = Gallery::latest()->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create(): View
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|max:150',
            'category' => 'nullable|max:100',
            'image' => 'required|image|max:5120',
        ]);

        $validated['image'] = $request->file('image')->store('galleries', 'public');

        $gallery = Gallery::create($validated);

        activity_log(
            $request->user(),
            'create',
            'Gallery',
            $gallery->id,
            "Membuat gallery {$gallery->title}",
            null,
            $validated,
            $request
        );

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery created successfully.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|max:150',
            'category' => 'nullable|max:100',
            'image' => 'nullable|image|max:5120',
        ]);

        $oldValues = $gallery->only(['title', 'category', 'image']);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($gallery->image);
            $validated['image'] = $request->file('image')->store('galleries', 'public');
        }

        $gallery->update($validated);

        activity_log(
            $request->user(),
            'update',
            'Gallery',
            $gallery->id,
            "Mengupdate gallery {$gallery->title}",
            $oldValues,
            $validated,
            $request
        );

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery updated successfully.');
    }

    public function destroy(Request $request, Gallery $gallery): RedirectResponse
    {
        $oldValues = $gallery->only(['title', 'category', 'image']);
        $title = $gallery->title;

        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();

        activity_log(
            $request->user(),
            'delete',
            'Gallery',
            $gallery->id,
            "Menghapus gallery {$title}",
            $oldValues,
            null,
            $request
        );

        return redirect()->route('admin.galleries.index')->with('success', 'Gallery deleted successfully.');
    }
}
