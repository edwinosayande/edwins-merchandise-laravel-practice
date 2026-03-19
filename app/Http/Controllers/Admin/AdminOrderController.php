<?php

namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
 
class AdminOrderController extends Controller
{
    // List all orders (with filter by status)
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();
 
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
 
        $orders = $query->paginate(20);
 
        return view('admin.orders.index', compact('orders'));
    }
 
    // View a single order detail
    public function show(int $id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }
 
    // Update order status (pending → processing → shipped → delivered)
    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);
 
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);
 
        return back()->with('success', 'Order #' . $order->order_number . ' status updated to ' . $request->status);
    }
}
 
