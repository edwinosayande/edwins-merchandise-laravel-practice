@extends('layouts.app')
@section('title', 'Shop All Products')

@section('content')
<div class="container py-5">
    <div class="row g-4">

        {{-- ── LEFT SIDEBAR: FILTERS ─────────────────────────────────────── --}}
        <div class="col-md-3">
            <div class="p-4 rounded-3" style="background:#fff; border:1px solid var(--em-border); position:sticky; top:20px;">
                <h5 class="mb-4">Filter Productss</h5>

                <form action="{{ route('products.index') }}" method="GET">
                    {{-- Category Filter --}}
                    <div class="mb-4">
                        <label class="form-label fw-600 small text-uppercase" style="letter-spacing:1px; color:#888">Category</label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Price Range --}}
                    <div class="mb-4">
                        <label class="form-label fw-600 small text-uppercase" style="letter-spacing:1px; color:#888">Price Range (₦)</label>
                        <div class="d-flex gap-2">
                            <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_price') }}">
                            <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_price') }}">
                        </div>
                    </div>

                    {{-- Sale Items toggle --}}
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="on_sale" value="1" id="onSale"
                                   {{ request('on_sale') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="onSale">Show Sale Items Only</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 btn-sm">Apply Filters</button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 btn-sm mt-2">Clear Filters</a>
                </form>
            </div>
        </div>

        {{-- ── RIGHT: PRODUCT GRID ──────────────────────────────────────── --}}
        <div class="col-md-9">
            {{-- Header + Sort --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">
                    {{ $products->total() }} Products Found
                </h4>
                <form method="GET" action="{{ route('products.index') }}">
                    @foreach(request()->except('sort') as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <select name="sort" class="form-select form-select-sm" style="width:180px" onchange="this.form.submit()">
                        <option value="newest"     {{ request('sort','newest') == 'newest'     ? 'selected' : '' }}>Newest First</option>
                        <option value="price_low"  {{ request('sort') == 'price_low'           ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high'          ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>

            <div class="row g-4">
                @forelse($products as $product)
                <div class="col-sm-6 col-lg-4">
                    <div class="product-card h-100">
                        <div class="position-relative">
                            @if($product->images)
                                <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}">
                            @else
                                <div style="height:220px; background:linear-gradient(135deg,#f0ece3,#e8e4da); display:flex; align-items:center; justify-content:center; font-size:2.5rem">🛍️</div>
                            @endif
                            @if($product->isOnSale())
                                <span class="badge-sale position-absolute" style="top:8px;left:8px">
                                    -{{ $product->getDiscountPercentage() }}%
                                </span>
                            @endif
                            @unless($product->inStock())
                                <div class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center top-0" style="background:rgba(0,0,0,0.4)">
                                    <span class="badge bg-secondary fs-6">Out of Stock</span>
                                </div>
                            @endunless
                        </div>
                        <div class="p-3">
                            <small class="text-muted">{{ $product->category->name }}</small>
                            <h6 class="mt-1 mb-2">
                                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none" style="color:var(--em-text)">
                                    {{ Str::limit($product->name, 45) }}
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
                @empty
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="bi bi-search" style="font-size:3rem"></i>
                        <p class="mt-3">No products found. Try adjusting your filters.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-5 d-flex justify-content-center">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

