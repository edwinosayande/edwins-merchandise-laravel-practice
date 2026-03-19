
{{-- ====================================================================== --}}
{{-- FILE LOCATION: resources/views/products/show.blade.php                --}}
{{-- PURPOSE: Individual product detail page                                --}}
{{-- ====================================================================== --}}

@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container py-5">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Shop</a></li>
            <li class="breadcrumb-item"><a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        {{-- Product Image --}}
        <div class="col-md-5">
            <div class="rounded-4 overflow-hidden" style="border:1px solid var(--em-border)">
                @if($product->images && count($product->images) > 0)
                    <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="w-100" style="max-height:500px; object-fit:cover;">
                @else
                    <div style="height:400px; background:linear-gradient(135deg,#f0ece3,#e8e4da); display:flex; align-items:center; justify-content:center; font-size:5rem">🛍️</div>
                @endif
            </div>
        </div>

        {{-- Product Details + Add to Cart --}}
        <div class="col-md-7">
            <small class="text-muted">{{ $product->brand }}</small>
            <h1 class="mt-1 mb-2" style="font-size:1.8rem">{{ $product->name }}</h1>
            <p class="text-muted">{{ $product->short_description }}</p>

            {{-- Price --}}
            <div class="my-3">
                <span style="font-size:1.8rem; font-weight:700; color:var(--em-gold)">
                    ₦{{ number_format($product->active_price, 2) }}
                </span>
                @if($product->isOnSale())
                    <span class="text-muted text-decoration-line-through ms-2" style="font-size:1.2rem">
                        ₦{{ number_format($product->price, 2) }}
                    </span>
                    <span class="badge-sale ms-2">Save {{ $product->getDiscountPercentage() }}%</span>
                @endif
            </div>

            {{-- Stock status --}}
            <div class="mb-4">
                @if($product->inStock())
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>In Stock ({{ $product->stock_quantity }} left)</span>
                @else
                    <span class="badge bg-danger">Out of Stock</span>
                @endif
            </div>

            {{-- Add to Cart Form --}}
            @auth
                @if($product->inStock())
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    {{-- Size selector --}}
                    @if($product->sizes && is_array($product->sizes))
                    <div class="mb-3">
                        <label class="form-label fw-600">Select Size</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($product->sizes as $size)
                            <div>
                                <input type="radio" class="btn-check" name="selected_size" id="size_{{ $size }}" value="{{ $size }}" required>
                                <label class="btn btn-outline-secondary btn-sm" for="size_{{ $size }}">{{ $size }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Color selector --}}
                    @if($product->colors && is_array($product->colors))
                    <div class="mb-3">
                        <label class="form-label fw-600">Select Color</label>
                        <select name="selected_color" class="form-select" style="max-width:200px" required>
                            <option value="">-- Choose Color --</option>
                            @foreach($product->colors as $color)
                                <option value="{{ $color }}">{{ $color }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    {{-- Quantity --}}
                    <div class="mb-4">
                        <label class="form-label fw-600">Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock_quantity }}" style="max-width:100px">
                    </div>

                    <button type="submit" class="btn btn-gold btn-lg px-5">
                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                    </button>
                </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-gold btn-lg">
                    <i class="bi bi-person me-2"></i>Login to Purchase
                </a>
            @endauth

            {{-- Full Description --}}
            <div class="mt-5 pt-4 border-top">
                <h5>Product Description</h5>
                <p class="text-muted">{{ $product->description }}</p>
                <div class="mt-3">
                    <small class="text-muted">SKU: {{ $product->sku }} | Brand: {{ $product->brand ?? 'N/A' }}</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($related->count() > 0)
    <div class="mt-5 pt-4">
        <h4 class="mb-4">You Might Also Like</h4>
        <div class="row g-4">
            @foreach($related as $rel)
            <div class="col-6 col-md-3">
                <div class="product-card">
                    @if($rel->images)
                        <img src="{{ asset('storage/' . $rel->images[0]) }}" alt="{{ $rel->name }}">
                    @else
                        <div style="height:180px; background:#f0ece3; display:flex; align-items:center; justify-content:center; font-size:2rem">🛍️</div>
                    @endif
                    <div class="p-2">
                        <small>{{ Str::limit($rel->name, 40) }}</small>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span class="fw-bold small" style="color:var(--em-gold)">₦{{ number_format($rel->active_price, 0) }}</span>
                            <a href="{{ route('products.show', $rel->slug) }}" class="btn btn-gold btn-sm" style="font-size:.75rem">View</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection