@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="container py-5">
    <h2 class="mb-5">My Profile</h2>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                <div class="text-center mb-4 pb-4 border-bottom">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3"
                         style="width:80px;height:80px;background:var(--em-dark);font-size:1.8rem;color:var(--em-gold);font-family:'Playfair Display',serif">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <h5 class="mb-0">{{ auth()->user()->name }}</h5>
                    <small class="text-muted">{{ auth()->user()->email }}</small>
                    <br>
                    <span class="badge bg-{{ auth()->user()->role === 'admin' ? 'danger' : 'success' }} mt-2">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Full Name *</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', auth()->user()->name) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', auth()->user()->phone) }}" placeholder="08012345678">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Delivery Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', auth()->user()->address) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">City</label>
                            <input type="text" name="city" class="form-control"
                                   value="{{ old('city', auth()->user()->city) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">State</label>
                            <input type="text" name="state" class="form-control"
                                   value="{{ old('state', auth()->user()->state) }}">
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-gold w-100">
                                <i class="bi bi-check-lg me-2"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Recent Orders</h5>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">View All</a>
                </div>
                @forelse($orders as $order)
                <div class="d-flex justify-content-between align-items-center py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div>
                        <div class="fw-bold small">{{ $order->order_number }}</div>
                        <small class="text-muted">{{ $order->created_at->format('M d, Y') }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-{{ $order->status_color }}">{{ ucfirst($order->status) }}</span>
                        <strong class="small" style="color:var(--em-gold)">₦{{ number_format($order->total_amount, 0) }}</strong>
                        <a href="{{ route('orders.show', $order->order_number) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    <p class="mb-0">No orders yet.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-gold btn-sm mt-3">Start Shopping</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection