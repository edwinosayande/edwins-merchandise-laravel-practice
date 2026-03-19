@extends('layouts.app')
@section('title', 'Manage Orders')

@section('content')
<div class="container-fluid py-4">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Manage Orders</h2>
                <p class="text-muted mb-0">{{ $orders->total() }} total orders</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>

        {{-- Status Filter Tabs --}}
        <div class="d-flex gap-2 mb-4 flex-wrap">
            @foreach(['all' => 'All Orders', 'pending' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $val => $label)
            <a href="{{ route('admin.orders.index') }}{{ $val !== 'all' ? '?status=' . $val : '' }}"
               class="btn btn-sm {{ (request('status') == $val || ($val === 'all' && !request('status'))) ? 'btn-gold' : 'btn-outline-secondary' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        <div class="rounded-4 overflow-hidden" style="background:#fff; border:1px solid var(--em-border)">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background:#f8f5ef">
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="fw-bold small align-middle">{{ $order->order_number }}</td>
                            <td class="align-middle">
                                <div class="small fw-bold">{{ $order->user->name }}</div>
                                <small class="text-muted">{{ $order->user->email }}</small>
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-light text-dark border">{{ $order->items->count() }} items</span>
                            </td>
                            <td class="align-middle fw-bold" style="color:var(--em-gold)">
                                ₦{{ number_format($order->total_amount, 2) }}
                            </td>
                            <td class="align-middle">
                                <small>{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</small><br>
                                <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size:.7rem">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-{{ $order->status_color }}">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td class="align-middle small text-muted">
                                {{ $order->created_at->format('M d, Y') }}
                            </td>
                            <td class="align-middle text-end">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">No orders found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $orders->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection