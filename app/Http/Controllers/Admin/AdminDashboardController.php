<?php

namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
 
class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistics for the dashboard cards
        $stats = [
            'total_orders'     => Order::count(),
            'pending_orders'   => Order::where('status', 'pending')->count(),
            'total_products'   => Product::count(),
            'low_stock'        => Product::where('stock_quantity', '<=', 5)->count(),
            'total_customers'  => User::where('role', 'customer')->count(),
            'total_revenue'    => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
        ];
 
        // Recent 10 orders
        $recentOrders = Order::with('user')->latest()->take(10)->get();
 
        // Low stock products (≤5 remaining)
        $lowStockProducts = Product::where('stock_quantity', '<=', 5)
                                   ->where('is_active', true)
                                   ->get();
 
        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }
}
 
