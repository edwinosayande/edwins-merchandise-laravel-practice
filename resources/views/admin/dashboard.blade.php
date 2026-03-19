{{-- FILE LOCATION: resources/views/admin/dashboard.blade.php --}}

@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4" style="background:var(--em-cream); min-height:100vh">
    <div class="container-xl">

        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="mb-1">Admin Dashboard</h2>
                <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}!</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-gold">
                <i class="bi bi-plus-lg me-2"></i>Add New Product
            </a>
        </div>

        {{-- Stats Cards --}}
        <div class="row g-4 mb-5">
            @foreach([
                ['icon' => 'bi-bag-check',            'label' => 'Total Orders',   'value' => number_format($stats['total_orders']),    'color' => '#1a1a2e', 'link' => route('admin.orders.index')],
                ['icon' => 'bi-clock',                'label' => 'Pending Orders', 'value' => number_format($stats['pending_orders']),  'color' => '#e67e22', 'link' => route('admin.orders.index') . '?status=pending'],
                ['icon' => 'bi-box-seam',             'label' => 'Products',       'value' => number_format($stats['total_products']),  'color' => '#2980b9', 'link' => route('admin.products.index')],
                ['icon' => 'bi-people',               'label' => 'Customers',      'value' => number_format($stats['total_customers']), 'color' => '#27ae60', 'link' => '#'],
                ['icon' => 'bi-cash-stack',           'label' => 'Total Revenue',  'value' => '₦' . number_format($stats['total_revenue'], 0), 'color' => 'var(--em-gold)', 'link' => '#'],
                ['icon' => 'bi-exclamation-triangle', 'label' => 'Low Stock',      'value' => $stats['low_stock'],                      'color' => '#e74c3c', 'link' => route('admin.products.index')],
            ] as $card)
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ $card['link'] }}" class="text-decoration-none">
                    <div class="p-4 rounded-4 text-center h-100"
                         style="background:#fff; border:1px solid var(--em-border); transition: transform .2s"
                         onmouseover="this.style.transform='translateY(-3px)'"
                         onmouseout="this.style.transform=''">
                        <i class="bi {{ $card['icon'] }}" style="font-size:1.8rem; color:{{ $card['color'] }}"></i>
                        <h4 class="mt-2 mb-0" style="color:{{ $card['color'] }}">{{ $card['value'] }}</h4>
                        <small class="text-muted">{{ $card['label'] }}</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <div class="row g-4">
            {{-- Recent Orders --}}
            <div class="col-lg-8">
                <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0">Recent Orders</h5>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr>
                                    <td class="fw-bold small">{{ $order->order_number }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>₦{{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status_color }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Low Stock + Quick Actions --}}
            <div class="col-lg-4">
                <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-4">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>Low Stock
                    </h5>
                    @forelse($lowStockProducts as $product)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="small fw-bold">{{ Str::limit($product->name, 28) }}</div>
                            <small class="text-muted">{{ $product->sku }}</small>
                        </div>
                        <span class="badge {{ $product->stock_quantity == 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                            {{ $product->stock_quantity }} left
                        </span>
                    </div>
                    @empty
                    <p class="text-muted text-center py-3 mb-0">All products well stocked ✅</p>
                    @endforelse
                </div>

                <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-3">Quick Actions</h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-gold btn-sm">
                            <i class="bi bi-plus me-2"></i>Add New Product
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-tags me-2"></i>Manage Categories
                        </a>
                        <a href="{{ route('admin.orders.index') }}?status=pending" class="btn btn-outline-warning btn-sm">
                            <i class="bi bi-clock me-2"></i>Pending Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection