@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h2 class="mb-5">Checkout</h2>

    <form action="{{ route('checkout.place') }}" method="POST">
        @csrf
        <div class="row g-4">

            {{-- Shipping Details Form --}}
            <div class="col-lg-7">
                <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-4">Shipping Information</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="shipping_name" class="form-control @error('shipping_name') is-invalid @enderror"
                                   value="{{ old('shipping_name', $user->name) }}" required>
                            @error('shipping_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="text" name="shipping_phone" class="form-control @error('shipping_phone') is-invalid @enderror"
                                   value="{{ old('shipping_phone', $user->phone) }}" required>
                            @error('shipping_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Delivery Address *</label>
                            <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror"
                                      rows="2" required>{{ old('shipping_address', $user->address) }}</textarea>
                            @error('shipping_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City *</label>
                            <input type="text" name="shipping_city" class="form-control"
                                   value="{{ old('shipping_city', $user->city) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">State *</label>
                            <input type="text" name="shipping_state" class="form-control"
                                   value="{{ old('shipping_state', $user->state) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Order Notes (optional)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Special instructions for delivery..."></textarea>
                        </div>
                    </div>

                    <h5 class="mt-5 mb-3">Payment Method</h5>
                    <div class="d-flex gap-3">
                        <div class="form-check form-check-inline p-3 rounded-3 border flex-fill" style="background:#f8f5ef">
                            <input type="radio" name="payment_method" id="cod" value="cash_on_delivery" class="form-check-input" checked>
                            <label for="cod" class="form-check-label">
                                <i class="bi bi-cash-coin me-2" style="color:var(--em-gold)"></i>
                                Cash on Delivery
                            </label>
                        </div>
                        <div class="form-check form-check-inline p-3 rounded-3 border flex-fill" style="background:#f8f5ef">
                            <input type="radio" name="payment_method" id="bank" value="bank_transfer" class="form-check-input">
                            <label for="bank" class="form-check-label">
                                <i class="bi bi-bank me-2" style="color:var(--em-gold)"></i>
                                Bank Transfer
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="col-lg-5">
                <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border); position:sticky; top:20px">
                    <h5 class="mb-4">Your Order</h5>
                    @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div>
                            <div class="fw-600 small">{{ $item->product->name }}</div>
                            <small class="text-muted">
                                Qty: {{ $item->quantity }}
                                @if($item->selected_size) | {{ $item->selected_size }} @endif
                                @if($item->selected_color) | {{ $item->selected_color }} @endif
                            </small>
                        </div>
                        <span class="fw-bold small">₦{{ number_format($item->line_total, 2) }}</span>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-between text-muted mb-2"><span>Subtotal</span><span>₦{{ number_format($subtotal, 2) }}</span></div>
                    <div class="d-flex justify-content-between text-muted mb-2"><span>Shipping</span><span>₦{{ number_format($shippingFee, 2) }}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong style="font-size:1.25rem; color:var(--em-gold)">₦{{ number_format($total, 2) }}</strong>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 btn-lg">
                        <i class="bi bi-bag-check me-2"></i>Place Order
                    </button>
                    <small class="text-muted d-block text-center mt-2">
                        By placing your order, you agree to our terms and conditions.
                    </small>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection