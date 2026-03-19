@extends('layouts.app')
@section('title', 'Order #' . $order->order_number)

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="mb-1">Order #{{ $order->order_number }}</h2>
            <small class="text-muted">Placed on {{ $order->created_at->format('F d, Y') }}</small>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> All Orders
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- Order Status Timeline --}}
            <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                <h5 class="mb-4">Order Status</h5>
                <div class="d-flex justify-content-between align-items-center">
                    @foreach(['pending' => '📋 Pending', 'processing' => '⚙️ Processing', 'shipped' => '🚚 Shipped', 'delivered' => '✅ Delivered'] as $step => $label)
                    @php
                        $steps   = ['pending', 'processing', 'shipped', 'delivered'];
                        $current = array_search($order->status, $steps);
                        $index   = array_search($step, $steps);
                        $done    = $index <= $current && $order->status !== 'cancelled';
                    @endphp
                    <div class="text-center flex-fill">
                        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-2"
                             style="width:45px;height:45px;background:{{ $done ? 'var(--em-gold)' : '#e8e4da' }};color:{{ $done ? 'white' : '#aaa' }};font-size:.85rem">
                            {{ $index + 1 }}
                        </div>
                        <small class="{{ $done ? 'fw-bold' : 'text-muted' }}" style="font-size:.78rem">{{ $label }}</small>
                    </div>
                    @if(!$loop->last)
                        <div style="flex:1;height:2px;background:{{ $done ? 'var(--em-gold)' : '#e8e4da' }};margin:0 5px;margin-bottom:22px"></div>
                    @endif
                    @endforeach
                </div>
                @if($order->status === 'cancelled')
                    <div class="alert alert-danger mt-3 mb-0">
                        <i class="bi bi-x-circle me-2"></i>This order has been cancelled.
                    </div>
                @endif
            </div>

            {{-- Items --}}
            <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                <h5 class="mb-4">Items Ordered</h5>
                @foreach($order->items as $item)
                <div class="d-flex justify-content-between align-items-center py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:60px;height:60px;background:#f0ece3;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0">
                            @if($item->product && $item->product->images && is_array($item->product->images))
                                <img src="{{ asset('storage/' . $item->product->images[0]) }}" style="width:100%;height:100%;object-fit:cover;border-radius:10px">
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
            {{-- Order Summary --}}
            <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                <h5 class="mb-4">Order Summary</h5>
                <div class="d-flex justify-content-between mb-2 small"><span class="text-muted">Subtotal</span><span>₦{{ number_format($order->subtotal, 2) }}</span></div>
                <div class="d-flex justify-content-between mb-2 small"><span class="text-muted">Shipping</span><span>₦{{ number_format($order->shipping_fee, 2) }}</span></div>
                @if($order->discount_amount > 0)
                <div class="d-flex justify-content-between mb-2 small text-success"><span>Discount</span><span>-₦{{ number_format($order->discount_amount, 2) }}</span></div>
                @endif
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total Paid</strong>
                    <strong style="font-size:1.2rem; color:var(--em-gold)">₦{{ number_format($order->total_amount, 2) }}</strong>
                </div>
            </div>

            {{-- Shipping Address --}}
            <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                <h5 class="mb-3">Delivery Address</h5>
                <address style="font-style:normal; line-height:1.8" class="text-muted mb-0">
                    <strong style="color:var(--em-text)">{{ $order->shipping_name }}</strong><br>
                    {{ $order->shipping_address }}<br>
                    {{ $order->shipping_city }}, {{ $order->shipping_state }}<br>
                    <i class="bi bi-telephone me-1"></i>{{ $order->shipping_phone }}
                </address>
                @if($order->notes)
                <div class="mt-3 pt-3 border-top">
                    <small class="text-muted"><strong>Notes:</strong> {{ $order->notes }}</small>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection