@extends('layouts.app')
@section('title', 'Search: ' . $term)

@section('content')
<div class="container py-5">
    <div class="mb-5">
        <h2>Search Results</h2>
        <p class="text-muted">
            {{ $products->total() }} result(s) for <strong>"{{ $term }}"</strong>
        </p>
        <form action="{{ route('products.search') }}" method="GET" class="d-flex gap-2 mt-3" style="max-width:500px">
            <input type="text" name="q" class="form-control" value="{{ $term }}" placeholder="Search again...">
            <button type="submit" class="btn btn-gold px-4">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-5">
            <div style="font-size:4rem">😕</div>
            <h4 class="mt-3 text-muted">No products found for "{{ $term }}"</h4>
            <p class="text-muted">Try different keywords or browse all products.</p>
            <a href="{{ route('products.index') }}" class="btn btn-gold mt-2">Browse All Products</a>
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
                        <small class="text-muted">{{ $product->category->name }}</small>
                        <h6 class="mt-1 mb-2">
                            <a href="{{ route('products.show', $product->slug) }}"
                               class="text-decoration-none" style="color:var(--em-text)">
                                {{ $product->name }}
                            </a>
                        </h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold" style="color:var(--em-gold)">
                                ₦{{ number_format($product->active_price, 2) }}
                            </span>
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-gold btn-sm">View</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $products->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection