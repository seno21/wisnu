<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('type')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'type' => 'required|in:gallery,post,finance',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Category::create($validated);

        activity_log(
            $request->user(),
            'create',
            'Category',
            null,
            "Membuat kategori {$validated['name']} ({$validated['type']})",
            null,
            $validated,
            $request
        );

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'type' => 'required|in:gallery,post,finance',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $oldValues = $category->only(['name', 'type', 'sort_order', 'is_active']);
        $category->update($validated);

        activity_log(
            $request->user(),
            'update',
            'Category',
            $category->id,
            "Mengupdate kategori {$category->name}",
            $oldValues,
            $validated,
            $request
        );

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $name = $category->name;
        $oldValues = $category->only(['name', 'type', 'sort_order', 'is_active']);
        $category->delete();

        activity_log(
            $request->user(),
            'delete',
            'Category',
            $category->id,
            "Menghapus kategori {$name}",
            $oldValues,
            null,
            $request
        );

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
