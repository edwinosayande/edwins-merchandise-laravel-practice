<?php

namespace App\Http\Controllers;
 
use App\Models\Product;
use App\Models\Category;
 
class HomeController extends Controller
{
    public function index()
    {
        // Fetch featured products for homepage (limit to 8)
        $featuredProducts = Product::active()
                                   ->featured()
                                   ->inStock()
                                   ->with('category')  // also load the category in same query
                                   ->latest()
                                   ->take(8)
                                   ->get();
 
        // Fetch all active categories
        $categories = Category::where('is_active', true)->withCount('products')->get();
 
        // Pass data to the view (resources/views/home.blade.php)
        return view('home', compact('featuredProducts', 'categories'));
    }
}
