@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
<div class="container py-5">
    <h2 class="mb-5">My Orders</h2>

    @if($orders->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-bag-x" style="font-size:4rem; color:#ccc"></i>
            <h4 class="mt-3 text-muted">No orders yet</h4>
            <p class="text-muted">You haven't placed any orders. Start shopping!</p>
            <a href="{{ route('products.index') }}" class="btn btn-gold mt-2">Browse Products</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($orders as $order)
            <div class="col-12">
                <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-1">Order #{{ $order->order_number }}</h6>
                            <small class="text-muted">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</small>
                        </div>
                        <div class="d-flex align-items-center gap-3 mt-2 mt-md-0">
                            <span class="badge bg-{{ $order->status_color }} fs-6 px-3 py-2">
                                {{ ucfirst($order->status) }}
                            </span>
                            <a href="{{ route('orders.show', $order->order_number) }}" class="btn btn-sm btn-outline-secondary">
                                View Details
                            </a>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3 mb-3">
                        @foreach($order->items->take(3) as $item)
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:#f8f5ef; font-size:.85rem">
                            <span>{{ $item->product_name }}</span>
                            <span class="text-muted">× {{ $item->quantity }}</span>
                        </div>
                        @endforeach
                        @if($order->items->count() > 3)
                        <div class="d-flex align-items-center p-2 rounded-3 text-muted" style="background:#f8f5ef; font-size:.85rem">
                            +{{ $order->items->count() - 3 }} more items
                        </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <small class="text-muted">
                            {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}
                            | {{ $order->items->count() }} item(s)
                        </small>
                        <strong style="color:var(--em-gold); font-size:1.1rem">
                            ₦{{ number_format($order->total_amount, 2) }}
                        </strong>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection