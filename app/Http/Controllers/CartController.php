<?php

namespace App\Http\Controllers;
 
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
class CartController extends Controller
{
    // Show the cart page
    public function index()
    {
        $cartItems = CartItem::where('user_id', Auth::id())
                             ->with('product')
                             ->get();
 
        $subtotal = $cartItems->sum('line_total');
 
        return view('cart.index', compact('cartItems', 'subtotal'));
    }
 
    // Add a product to cart
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1|max:10',
        ]);
 
        $product = Product::findOrFail($request->product_id);
 
        if (!$product->inStock()) {
            return back()->with('error', 'Sorry, this product is out of stock.');
        }
 
        // Check if this item (same product + size + color) already in cart
        $existing = CartItem::where('user_id', Auth::id())
                            ->where('product_id', $request->product_id)
                            ->where('selected_size', $request->selected_size)
                            ->where('selected_color', $request->selected_color)
                            ->first();
 
        if ($existing) {
            // Increase quantity instead of creating duplicate
            $existing->increment('quantity', $request->quantity);
        } else {
            CartItem::create([
                'user_id'        => Auth::id(),
                'product_id'     => $request->product_id,
                'quantity'       => $request->quantity,
                'selected_size'  => $request->selected_size,
                'selected_color' => $request->selected_color,
            ]);
        }
 
        return redirect()->route('cart.index')->with('success', 'Item added to cart!');
    }
 
    // Update quantity of a cart item
    public function update(Request $request, int $id)
    {
        $item = CartItem::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $item->update(['quantity' => $request->quantity]);
 
        return back()->with('success', 'Cart updated.');
    }
 
    // Remove a single item from cart
    public function remove(int $id)
    {
        CartItem::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Item removed from cart.');
    }
 
    // Empty entire cart
    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();
        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }
}