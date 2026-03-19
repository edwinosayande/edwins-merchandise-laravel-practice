@extends('layouts.app')

@section('title', "Edwin's Merchandise — Premium Shopping")

@push('styles')
<style>
    /* ══════════════════════════════════════
       BEAUTIFUL HERO SECTION
    ══════════════════════════════════════ */
    .hero-section {
        position: relative;
        min-height: 88vh;
        display: flex;
        align-items: center;
        background: #0f0f1e;
        overflow: hidden;
    }

    /* Animated gradient orbs in background */
    .hero-section::before {
        content: '';
        position: absolute;
        width: 600px; height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201,168,76,0.12) 0%, transparent 70%);
        top: -150px; right: -100px;
        animation: heroGlow 8s ease-in-out infinite alternate;
    }
    .hero-section::after {
        content: '';
        position: absolute;
        width: 400px; height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(83,74,183,0.1) 0%, transparent 70%);
        bottom: -100px; left: -100px;
        animation: heroGlow 10s ease-in-out infinite alternate-reverse;
    }
    @keyframes heroGlow {
        0%   { transform: scale(1) translate(0, 0); }
        100% { transform: scale(1.15) translate(20px, -20px); }
    }

    /* Dot grid pattern overlay */
    .hero-pattern {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(201,168,76,0.08) 1px, transparent 1px);
        background-size: 32px 32px;
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    /* Eyebrow label */
    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(201,168,76,0.1);
        border: 1px solid rgba(201,168,76,0.25);
        border-radius: 30px;
        padding: 6px 16px;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--em-gold);
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 1.5rem;
    }
    .hero-eyebrow .dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--em-gold);
        animation: pulse 2s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: 0.5; transform: scale(0.8); }
    }

    /* Hero headline */
    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        line-height: 1.15;
        color: #fff;
        margin-bottom: 1.5rem;
    }
    .hero-title .gold-text {
        color: var(--em-gold);
        position: relative;
        display: inline-block;
    }
    /* Underline accent on gold text */
    .hero-title .gold-text::after {
        content: '';
        position: absolute;
        bottom: -4px; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--em-gold), transparent);
        border-radius: 2px;
    }

    .hero-subtitle {
        color: #7878a0;
        font-size: 1.1rem;
        line-height: 1.8;
        max-width: 500px;
        margin-bottom: 2.5rem;
    }

    /* CTA Buttons */
    .hero-cta-primary {
        background: linear-gradient(135deg, var(--em-gold), #e8c96a);
        color: #1a1a2e;
        border: none;
        padding: 14px 36px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1rem;
        letter-spacing: 0.5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 4px 20px rgba(201,168,76,0.3);
    }
    .hero-cta-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(201,168,76,0.4);
        color: #1a1a2e;
    }

    .hero-cta-secondary {
        background: transparent;
        color: #ccc;
        border: 1px solid rgba(255,255,255,0.2);
        padding: 13px 32px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 1rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }
    .hero-cta-secondary:hover {
        border-color: var(--em-gold);
        color: var(--em-gold);
    }

    /* Trust badges */
    .hero-trust {
        display: flex;
        align-items: center;
        gap: 24px;
        margin-top: 3rem;
        flex-wrap: wrap;
    }
    .hero-trust-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #5a5a7a;
        font-size: 0.85rem;
    }
    .hero-trust-item i {
        color: var(--em-gold);
        font-size: 1rem;
    }

    /* Stats row on right side */
    .hero-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .hero-stat-card {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(201,168,76,0.12);
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        transition: border-color 0.2s, background 0.2s;
    }
    .hero-stat-card:hover {
        background: rgba(201,168,76,0.06);
        border-color: rgba(201,168,76,0.25);
    }
    .hero-stat-number {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        color: var(--em-gold);
        font-weight: 700;
        line-height: 1;
        margin-bottom: 4px;
    }
    .hero-stat-label {
        color: #5a5a7a;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    /* Scroll indicator */
    .hero-scroll {
        position: absolute;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        color: #3a3a5a;
        font-size: 0.75rem;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .hero-scroll-bar {
        width: 1px;
        height: 40px;
        background: linear-gradient(180deg, rgba(201,168,76,0.5), transparent);
        animation: scrollPulse 2s ease-in-out infinite;
    }
    @keyframes scrollPulse {
        0%, 100% { opacity: 0.3; transform: scaleY(1); }
        50%       { opacity: 1;   transform: scaleY(0.6); }
    }

    /* ── Categories section ── */
    .category-pill {
        background: #fff;
        border: 1px solid var(--em-border);
        border-radius: 50px;
        padding: 10px 20px;
        text-decoration: none;
        color: var(--em-text);
        font-size: 0.9rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .category-pill:hover {
        background: var(--em-dark);
        border-color: var(--em-dark);
        color: var(--em-gold);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
</style>
@endpush

@section('content')

{{-- ══════════════════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════════════════════ --}}
<section class="hero-section">
    <div class="hero-pattern"></div>

    <div class="container">
        <div class="row align-items-center g-5 py-5">

            {{-- Left: Text content --}}
            <div class="col-lg-6 hero-content">
                <div class="hero-eyebrow">
                    <span class="dot"></span>
                    New Collection 2025
                </div>

                <h1 class="hero-title">
                    Dress Better,<br>
                    Live <span class="gold-text">Bolder</span><br>
                    Shop Smarter
                </h1>

                <p class="hero-subtitle">
                    Discover premium clothing, electronics, and accessories curated just for you.
                    Over 500 products across 5 categories — delivered across Nigeria.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('products.index') }}" class="hero-cta-primary">
                        Shop Now
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ route('products.index') }}?on_sale=1" class="hero-cta-secondary">
                        <i class="bi bi-tag"></i>
                        View Sales
                    </a>
                </div>

                <div class="hero-trust">
                    <div class="hero-trust-item">
                        <i class="bi bi-shield-check"></i>
                        Secure Payments
                    </div>
                    <div class="hero-trust-item">
                        <i class="bi bi-truck"></i>
                        Nationwide Delivery
                    </div>
                    <div class="hero-trust-item">
                        <i class="bi bi-arrow-return-left"></i>
                        7-Day Returns
                    </div>
                </div>
            </div>

            {{-- Right: Stats cards --}}
            <div class="col-lg-5 offset-lg-1 hero-content">
                <div class="hero-stats">
                    <div class="hero-stat-card">
                        <div class="hero-stat-number">500+</div>
                        <div class="hero-stat-label">Products</div>
                    </div>
                    <div class="hero-stat-card">
                        <div class="hero-stat-number">5</div>
                        <div class="hero-stat-label">Categories</div>
                    </div>
                    <div class="hero-stat-card">
                        <div class="hero-stat-number">36</div>
                        <div class="hero-stat-label">States Covered</div>
                    </div>
                    <div class="hero-stat-card">
                        <div class="hero-stat-number">24/7</div>
                        <div class="hero-stat-label">Support</div>
                    </div>
                </div>

                {{-- Featured badge --}}
                <div class="mt-4 p-3 rounded-3 d-flex align-items-center gap-3"
                     style="background:rgba(201,168,76,0.08); border:1px solid rgba(201,168,76,0.15);">
                    <div style="font-size:1.8rem">🏆</div>
                    <div>
                        <div style="color:var(--em-gold); font-weight:600; font-size:.9rem">Trusted by Nigerians</div>
                        <div style="color:#5a5a7a; font-size:.8rem">Thousands of happy customers across Nigeria</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="hero-scroll">
        <span>Scroll</span>
        <div class="hero-scroll-bar"></div>
    </div>
</section>

{{-- ── CATEGORIES ──────────────────────────────────────────────────── --}}
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Browse Categories</h2>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">View All</a>
    </div>
    <div class="d-flex flex-wrap gap-3">
        @foreach($categories as $category)
        <a href="{{ route('category.show', $category->slug) }}" class="category-pill">
            @switch($category->slug)
                @case('mens-clothing')    👔 @break
                @case('womens-clothing')  👗 @break
                @case('electronics')      📱 @break
                @case('footwear')         👟 @break
                @case('accessories')      👜 @break
                @default                  🛍️
            @endswitch
            {{ $category->name }}
            <span style="color:#aaa; font-size:.8rem">({{ $category->products_count }})</span>
        </a>
        @endforeach
    </div>
</section>

{{-- ── FEATURED PRODUCTS ─────────────────────────────────────────── --}}
<section style="background:#fff; padding:4rem 0;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="mb-1">Featured Products</h2>
                <p class="text-muted mb-0 small">Hand-picked products just for you</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">View All Products</a>
        </div>

        <div class="row g-4">
            @forelse($featuredProducts as $product)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="product-card h-100">
                    <div class="position-relative">
                        @if($product->images && is_array($product->images) && count($product->images) > 0)
                            <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}">
                        @else
                            <div style="height:240px; background:linear-gradient(135deg,#e8e4da,#d4cfc7); display:flex; align-items:center; justify-content:center; font-size:3rem;">
                                🛍️
                            </div>
                        @endif
                        @if($product->isOnSale())
                            <span class="badge-sale position-absolute" style="top:10px; left:10px;">
                                -{{ $product->getDiscountPercentage() }}%
                            </span>
                        @endif
                    </div>
                    <div class="p-3">
                        <small class="text-muted">{{ $product->category->name }}</small>
                        <h6 class="mt-1 mb-2">
                            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none" style="color:var(--em-text)">
                                {{ $product->name }}
                            </a>
                        </h6>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="fw-bold" style="color:var(--em-gold); font-size:1.1rem">
                                ₦{{ number_format($product->active_price, 2) }}
                            </span>
                            @if($product->isOnSale())
                                <small class="text-muted text-decoration-line-through">₦{{ number_format($product->price, 2) }}</small>
                            @endif
                        </div>
                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-gold btn-sm w-100">
                            View Product
                        </a>
                    </div>
                </div>
            </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">
                    <p>No featured products yet. Add some from the admin panel!</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ── WHY CHOOSE US ────────────────────────────────────────────────── --}}
<section class="container py-5">
    <h2 class="text-center mb-5">Why Shop With Us?</h2>
    <div class="row g-4 text-center">
        @foreach([
            ['icon' => 'bi-truck',            'title' => 'Fast Delivery',    'text' => 'We deliver across all 36 states in Nigeria within 2–5 business days'],
            ['icon' => 'bi-shield-check',     'title' => 'Secure Shopping',  'text' => 'Your payments and personal data are fully protected'],
            ['icon' => 'bi-arrow-return-left','title' => 'Easy Returns',     'text' => '7-day hassle-free return policy on all products'],
            ['icon' => 'bi-headset',          'title' => '24/7 Support',     'text' => 'Our customer service team is always ready to help you'],
        ] as $feature)
        <div class="col-sm-6 col-md-3">
            <div class="p-4 rounded-3 h-100" style="background:#fff; border:1px solid var(--em-border);">
                <i class="bi {{ $feature['icon'] }}" style="font-size:2rem; color:var(--em-gold)"></i>
                <h6 class="mt-3 mb-2">{{ $feature['title'] }}</h6>
                <small class="text-muted">{{ $feature['text'] }}</small>
            </div>
        </div>
        @endforeach
    </div>
</section>

@endsection