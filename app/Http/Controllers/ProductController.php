<?php

namespace App\Http\Controllers;
 
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
 
class ProductController extends Controller
{
    // Show all products with filtering and sorting
    public function index(Request $request)
    {
        $query = Product::active()->with('category');
 
        // Filter by category if selected
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
 
        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
 
        // Filter by brand
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }
 
        // Only show sale items
        if ($request->boolean('on_sale')) {
            $query->whereNotNull('sale_price');
        }
 
        // Sort products
        match($request->get('sort', 'newest')) {
            'price_low'  => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'popular'    => $query->orderBy('id', 'asc'),
            default      => $query->latest(),   // newest first
        };
 
        $products   = $query->paginate(12);    // 12 products per page
        $categories = Category::where('is_active', true)->get();
 
        return view('products.index', compact('products', 'categories'));
    }
 
    // Show a single product's detail page
    public function show(string $slug)
    {
        // Find product by slug or fail with 404
        $product = Product::active()->where('slug', $slug)->with('category')->firstOrFail();
 
        // Related products — same category, different product
        $related = Product::active()
                          ->where('category_id', $product->category_id)
                          ->where('id', '!=', $product->id)
                          ->take(4)
                          ->get();
 
        return view('products.show', compact('product', 'related'));
    }
 
    // Show products filtered by category
    public function byCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $products = Product::active()
                           ->where('category_id', $category->id)
                           ->paginate(12);
 
        return view('products.category', compact('category', 'products'));
    }
 
    // Search products
    public function search(Request $request)
    {
        $term     = $request->get('q', '');
        $products = Product::active()->search($term)->paginate(12);
 
        return view('products.search', compact('products', 'term'));
    }
}