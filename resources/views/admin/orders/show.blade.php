@extends('layouts.app')
@section('title', 'Order #' . $order->order_number)

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="mb-1">Order #{{ $order->order_number }}</h2>
            <small class="text-muted">Placed {{ $order->created_at->format('F d, Y \a\t g:i A') }}</small>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> All Orders
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- Update Status --}}
            <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                <h5 class="mb-3">Update Order Status</h5>
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="d-flex gap-3 align-items-end flex-wrap">
                    @csrf
                    <div style="flex:1; min-width:200px">
                        <label class="form-label small fw-bold">
                            Current:
                            <span class="badge bg-{{ $order->status_color }} ms-1">{{ ucfirst($order->status) }}</span>
                        </label>
                        <select name="status" class="form-select">
                            @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                            <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-check-lg me-1"></i>Update
                    </button>
                </form>
            </div>

            {{-- Order Items --}}
            <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                <h5 class="mb-4">Items in This Order</h5>
                @foreach($order->items as $item)
                <div class="d-flex justify-content-between align-items-center py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:55px;height:55px;background:#f0ece3;border-radius:8px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:1.2rem">
                            @if($item->product && $item->product->images && is_array($item->product->images))
                                <img src="{{ asset('storage/' . $item->product->images[0]) }}" style="width:100%;height:100%;object-fit:cover">
                            @else
                                🛍️
                            @endif
                        </div>
                        <div>
                            <div class="fw-bold">{{ $item->product_name }}</div>
                            <small class="text-muted">
                                Qty: {{ $item->quantity }}
                                @if($item->selected_size) | Size: {{ $item->selected_size }} @endif
                                @if($item->selected_color) | Color: {{ $item->selected_color }} @endif
                            </small>
                            <div><small class="text-muted">₦{{ number_format($item->unit_price, 2) }} each</small></div>
                        </div>
                    </div>
                    <strong style="color:var(--em-gold)">₦{{ number_format($item->total_price, 2) }}</strong>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4">
            {{-- Customer Info --}}
            <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                <h5 class="mb-3">Customer</h5>
                <div class="fw-bold">{{ $order->user->name }}</div>
                <div class="text-muted small mt-1">
                    <div><i class="bi bi-envelope me-2"></i>{{ $order->user->email }}</div>
                    @if($order->user->phone)
                    <div class="mt-1"><i class="bi bi-telephone me-2"></i>{{ $order->user->phone }}</div>
                    @endif
                </div>
            </div>

            {{-- Shipping Address --}}
            <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                <h5 class="mb-3">Shipping Address</h5>
                <address style="font-style:normal; line-height:1.8" class="text-muted mb-0">
                    <strong style="color:var(--em-text)">{{ $order->shipping_name }}</strong><br>
                    {{ $order->shipping_address }}<br>
                    {{ $order->shipping_city }}, {{ $order->shipping_state }}<br>
                    <i class="bi bi-telephone me-1"></i>{{ $order->shipping_phone }}
                </address>
                @if($order->notes)
                <div class="mt-3 pt-3 border-top">
                    <small><strong>Note:</strong> {{ $order->notes }}</small>
                </div>
                @endif
            </div>

            {{-- Totals --}}
            <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                <h5 class="mb-3">Order Totals</h5>
                <div class="d-flex justify-content-between mb-2 small"><span class="text-muted">Subtotal</span><span>₦{{ number_format($order->subtotal, 2) }}</span></div>
                <div class="d-flex justify-content-between mb-2 small"><span class="text-muted">Shipping</span><span>₦{{ number_format($order->shipping_fee, 2) }}</span></div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total</strong>
                    <strong style="color:var(--em-gold)">₦{{ number_format($order->total_amount, 2) }}</strong>
                </div>
                <div class="mt-3 p-2 rounded-3 text-center small" style="background:#f8f5ef">
                    {{ ucwords(str_replace('_', ' ', $order->payment_method)) }} —
                    <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection