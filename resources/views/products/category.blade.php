@extends('layouts.app')
@section('title', $category->name)

@section('content')
<div class="container py-5">

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Shop</a></li>
            <li class="breadcrumb-item active">{{ $category->name }}</li>
        </ol>
    </nav>

    <div class="mb-5 pb-4 border-bottom">
        <h2 class="mb-1">{{ $category->name }}</h2>
        @if($category->description)
            <p class="text-muted mb-0">{{ $category->description }}</p>
        @endif
        <small class="text-muted">{{ $products->total() }} products</small>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-5 text-muted">
            <div style="font-size:3rem">📦</div>
            <h5 class="mt-3">No products in this category yet.</h5>
            <a href="{{ route('products.index') }}" class="btn btn-gold mt-3">Browse All Products</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="product-card h-100">
                    <div class="position-relative">
                        @if($product->images && is_array($product->images))
                            <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}">
                        @else
                            <div style="height:220px; background:linear-gradient(135deg,#f0ece3,#e8e4da); display:flex; align-items:center; justify-content:center; font-size:2.5rem">🛍️</div>
                        @endif
                        @if($product->isOnSale())
                            <span class="badge-sale position-absolute" style="top:8px;left:8px">
                                -{{ $product->getDiscountPercentage() }}%
                            </span>
                        @endif
                    </div>
                    <div class="p-3">
                        <h6 class="mt-1 mb-2">
                            <a href="{{ route('products.show', $product->slug) }}"
                               class="text-decoration-none" style="color:var(--em-text)">
                                {{ $product->name }}
                            </a>
                        </h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold" style="color:var(--em-gold)">₦{{ number_format($product->active_price, 2) }}</span>
                                @if($product->isOnSale())
                                    <small class="text-muted text-decoration-line-through ms-1">₦{{ number_format($product->price, 2) }}</small>
                                @endif
                            </div>
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-gold btn-sm">View</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection