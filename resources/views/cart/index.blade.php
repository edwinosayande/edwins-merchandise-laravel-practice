@extends('layouts.app')
@section('title', 'My Cart')

@section('content')
<div class="container py-5">
    <h2 class="mb-5">My Shopping Cart</h2>

    @if($cartItems->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size:4rem; color:#ccc"></i>
            <h4 class="mt-3 text-muted">Your cart is empty</h4>
            <p class="text-muted">Looks like you haven't added anything yet.</p>
            <a href="{{ route('products.index') }}" class="btn btn-gold mt-2">Start Shopping</a>
        </div>
    @else
    <div class="row g-4">
        {{-- Cart Items Table --}}
        <div class="col-lg-8">
            <div class="rounded-4 overflow-hidden" style="border:1px solid var(--em-border)">
                <table class="table table-borderless mb-0">
                    <thead style="background:#f8f5ef;">
                        <tr>
                            <th>Product</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                        <tr style="border-bottom:1px solid var(--em-border)">
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-3">
                                    {{-- Product thumbnail --}}
                                    <div style="width:70px; height:70px; background:#f0ece3; border-radius:8px; overflow:hidden; flex-shrink:0">
                                        @if($item->product->images)
                                            <img src="{{ asset('storage/' . $item->product->images[0]) }}" style="width:100%;height:100%;object-fit:cover">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="font-size:1.5rem">🛍️</div>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        <small class="text-muted">
                                            @if($item->selected_size) Size: {{ $item->selected_size }} @endif
                                            @if($item->selected_color) | Color: {{ $item->selected_color }} @endif
                                        </small>
                                        <div class="mt-1" style="color:var(--em-gold); font-weight:600; font-size:.9rem">
                                            ₦{{ number_format($item->product->active_price, 2) }} each
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center align-middle">
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="10"
                                           class="form-control form-control-sm text-center" style="width:65px"
                                           onchange="this.form.submit()">
                                </form>
                            </td>
                            <td class="align-middle text-end fw-bold">
                                ₦{{ number_format($item->line_total, 2) }}
                            </td>
                            <td class="align-middle text-end">
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this item?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Continue Shopping / Clear Cart --}}
            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Continue Shopping
                </a>
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Clear entire cart?')">
                        <i class="bi bi-trash me-1"></i> Clear Cart
                    </button>
                </form>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border); position:sticky; top:20px">
                <h5 class="mb-4">Order Summary</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span>₦{{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping</span>
                    <span>₦1,500.00</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <strong>Total</strong>
                    <strong style="font-size:1.2rem; color:var(--em-gold)">
                        ₦{{ number_format($subtotal + 1500, 2) }}
                    </strong>
                </div>
                <a href="{{ route('checkout.index') }}" class="btn btn-gold w-100 btn-lg">
                    Proceed to Checkout <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
