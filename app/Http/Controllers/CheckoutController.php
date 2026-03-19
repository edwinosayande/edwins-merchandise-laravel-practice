<?php

namespace App\Http\Controllers;
 
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
 
class CheckoutController extends Controller
{
    // Show the checkout page
    public function index()
    {
        $cartItems = CartItem::where('user_id', Auth::id())->with('product')->get();
 
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
 
        $subtotal     = $cartItems->sum('line_total');
        $shippingFee  = 1500.00;   // Flat shipping rate (₦1,500)
        $total        = $subtotal + $shippingFee;
        $user         = Auth::user();
 
        return view('checkout.index', compact('cartItems', 'subtotal', 'shippingFee', 'total', 'user'));
    }
 
    // Process the order
    public function placeOrder(Request $request)
    {
        $request->validate([
            'shipping_name'    => 'required|string|max:100',
            'shipping_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city'    => 'required|string|max:50',
            'shipping_state'   => 'required|string|max:50',
            'payment_method'   => 'required|in:cash_on_delivery,bank_transfer',
        ]);
 
        $cartItems = CartItem::where('user_id', Auth::id())->with('product')->get();
 
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
 
        // Use DB transaction — if anything fails, nothing is saved (all or nothing)
        DB::transaction(function () use ($request, $cartItems) {
            $subtotal    = $cartItems->sum('line_total');
            $shippingFee = 1500.00;
            $total       = $subtotal + $shippingFee;
 
            // Create the order record
            $order = Order::create([
                'user_id'          => Auth::id(),
                'order_number'     => Order::generateOrderNumber(),
                'subtotal'         => $subtotal,
                'shipping_fee'     => $shippingFee,
                'total_amount'     => $total,
                'payment_method'   => $request->payment_method,
                'shipping_name'    => $request->shipping_name,
                'shipping_phone'   => $request->shipping_phone,
                'shipping_address' => $request->shipping_address,
                'shipping_city'    => $request->shipping_city,
                'shipping_state'   => $request->shipping_state,
                'notes'            => $request->notes,
            ]);
 
            // Save each cart item as an order item
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id'       => $order->id,
                    'product_id'     => $cartItem->product_id,
                    'product_name'   => $cartItem->product->name,  // snapshot the name
                    'quantity'       => $cartItem->quantity,
                    'unit_price'     => $cartItem->product->active_price,
                    'total_price'    => $cartItem->line_total,
                    'selected_size'  => $cartItem->selected_size,
                    'selected_color' => $cartItem->selected_color,
                ]);
 
                // Reduce stock
                $cartItem->product->decrement('stock_quantity', $cartItem->quantity);
            }
 
            // Empty the cart after order is placed
            CartItem::where('user_id', Auth::id())->delete();
 
            // Store order number in session to display on success page
            session(['last_order_number' => $order->order_number]);
        });
 
        return redirect()->route('orders.index')->with('success',
            'Order placed successfully! Order #' . session('last_order_number'));
    }
}