<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Category "' . $request->name . '" added!');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name'      => $request->name,
            'is_active' => $request->filled('is_active') ? (bool)$request->is_active : false,
        ]);

        return back()->with('success', 'Category updated!');
    }

    public function destroy(int $id)
    {
        $category = Category::withCount('products')->findOrFail($id);

        if ($category->products_count > 0) {
            return back()->with('error',
                'Cannot delete "' . $category->name . '" — it has ' .
                $category->products_count . ' product(s). Remove those products first.'
            );
        }

        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}