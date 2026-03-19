<?php

namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
 
class AdminProductController extends Controller
{
    // List all products
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(20);
        return view('admin.products.index', compact('products'));
    }
 
    // Show create form
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }
 
    // Save new product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:200',
            'category_id'       => 'required|exists:categories,id',
            'sku'               => 'required|unique:products,sku',
            'short_description' => 'required|string|max:300',
            'description'       => 'required|string',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0|lt:price',
            'stock_quantity'    => 'required|integer|min:0',
            'brand'             => 'nullable|string|max:100',
            'is_featured'       => 'boolean',
            'is_active'         => 'boolean',
        ]);
 
        $validated['slug']   = Str::slug($request->name);
        $validated['sizes']  = $request->sizes  ? array_filter($request->sizes)  : null;
        $validated['colors'] = $request->colors ? array_filter($request->colors) : null;
 
        // Handle image uploads (stored in public/storage/products/)
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = $path;
            }
            $validated['images'] = $images;
        }
 
        Product::create($validated);
 
        return redirect()->route('admin.products.index')
                         ->with('success', 'Product "' . $request->name . '" created successfully!');
    }
 
    // Show edit form
    public function edit(int $id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }
 
    // Update product
    public function update(Request $request, int $id)
{
    $product = Product::findOrFail($id);

    $validated = $request->validate([
        'name'              => 'required|string|max:200',
        'category_id'       => 'required|exists:categories,id',
        'short_description' => 'required|string|max:300',
        'description'       => 'required|string',
        'price'             => 'required|numeric|min:0',
        'sale_price'        => 'nullable|numeric|min:0',
        'stock_quantity'    => 'required|integer|min:0',
        'brand'             => 'nullable|string|max:100',
    ]);

    // Handle image upload if new images were selected
    if ($request->hasFile('images')) {
        $images = [];
        foreach ($request->file('images') as $image) {
            $path = $image->store('products', 'public');
            $images[] = $path;
        }
        $validated['images'] = $images;
    }

    // Handle featured and active checkboxes
    $validated['is_featured'] = $request->boolean('is_featured');
    $validated['is_active']   = $request->boolean('is_active');

    $product->update($validated);

    return redirect()->route('admin.products.index')
                     ->with('success', 'Product updated successfully!');
}
 
    // Delete product
    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => false]);   // Soft-hide rather than delete
 
        return back()->with('success', 'Product removed from store.');
    }
}
 
