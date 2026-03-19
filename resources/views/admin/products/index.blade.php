{{-- FILE LOCATION: resources/views/admin/products/index.blade.php --}}

@extends('layouts.app')
@section('title', 'Manage Products')

@section('content')
<div class="container-fluid py-4">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Manage Products</h2>
                <p class="text-muted mb-0">{{ $products->total() }} products in your store</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Dashboard
                </a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-gold">
                    <i class="bi bi-plus-lg me-2"></i>Add Product
                </a>
            </div>
        </div>

        <div class="rounded-4 overflow-hidden" style="background:#fff; border:1px solid var(--em-border)">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background:#f8f5ef;">
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width:50px;height:50px;background:#f0ece3;border-radius:8px;overflow:hidden;flex-shrink:0">
                                        @if($product->images && is_array($product->images))
                                            <img src="{{ asset('storage/' . $product->images[0]) }}" style="width:100%;height:100%;object-fit:cover">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="font-size:1.2rem">🛍️</div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold small">{{ $product->name }}</div>
                                        <small class="text-muted">SKU: {{ $product->sku }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle"><small>{{ $product->category->name }}</small></td>
                            <td class="align-middle">
                                <div class="fw-bold small" style="color:var(--em-gold)">₦{{ number_format($product->active_price, 0) }}</div>
                                @if($product->isOnSale())
                                    <small class="text-muted text-decoration-line-through">₦{{ number_format($product->price, 0) }}</small>
                                @endif
                            </td>
                            <td class="align-middle">
                                <span class="badge {{ $product->stock_quantity == 0 ? 'bg-danger' : ($product->stock_quantity <= 5 ? 'bg-warning text-dark' : 'bg-success') }}">
                                    {{ $product->stock_quantity }}
                                </span>
                            </td>
                            <td class="align-middle">
                                <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $product->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="align-middle">
                                @if($product->is_featured)
                                    <i class="bi bi-star-fill text-warning"></i>
                                @else
                                    <i class="bi bi-star text-muted"></i>
                                @endif
                            </td>
                            <td class="align-middle text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('products.show', $product->slug) }}" target="_blank"
                                       class="btn btn-sm btn-outline-secondary" title="View on site">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Hide this product from the store?')">
                                            <i class="bi bi-eye-slash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                No products yet. <a href="{{ route('admin.products.create') }}">Add your first product</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection