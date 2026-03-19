<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', "Edwin's Merchandise") — Shop Premium Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --em-dark:   #1a1a2e;
            --em-gold:   #c9a84c;
            --em-gold2:  #e8c96a;
            --em-cream:  #faf8f3;
            --em-text:   #333344;
            --em-border: #e8e4da;
        }

        body { font-family: 'DM Sans', sans-serif; background-color: var(--em-cream); color: var(--em-text); }
        h1, h2, h3, .brand-font { font-family: 'Playfair Display', serif; }

        /* ── NAVBAR ── */
        .navbar { background: var(--em-dark) !important; box-shadow: 0 2px 12px rgba(0,0,0,0.2); }
        .navbar-brand span { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--em-gold); letter-spacing: 0.5px; }
        .navbar .nav-link { color: #ccc !important; font-weight: 500; transition: color 0.2s; }
        .navbar .nav-link:hover { color: var(--em-gold) !important; }

        /* ── BUTTONS ── */
        .btn-gold { background: var(--em-gold); color: #fff; border: none; font-weight: 600; letter-spacing: 0.5px; transition: background 0.2s; }
        .btn-gold:hover { background: #b8933f; color: #fff; }

        /* ── PRODUCT CARDS ── */
        .product-card { background: #fff; border: 1px solid var(--em-border); border-radius: 12px; overflow: hidden; transition: transform 0.25s, box-shadow 0.25s; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.1); }
        .product-card img { height: 240px; object-fit: cover; width: 100%; }
        .badge-sale { background: #e74c3c; color: white; padding: 3px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; }

        /* ══════════════════════════════════════
           BEAUTIFUL FOOTER
        ══════════════════════════════════════ */
        .site-footer {
            background: linear-gradient(180deg, #0f0f1e 0%, #1a1a2e 60%, #12122a 100%);
            color: #b8b8cc;
            padding: 0;
            margin-top: 5rem;
            position: relative;
            overflow: hidden;
        }

        /* Decorative gold top border */
        .site-footer::before {
            content: '';
            display: block;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--em-gold), var(--em-gold2), var(--em-gold), transparent);
        }

        /* Subtle background pattern */
        .site-footer::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: radial-gradient(circle at 20% 50%, rgba(201,168,76,0.04) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(201,168,76,0.03) 0%, transparent 40%);
            pointer-events: none;
        }

        .footer-main {
            padding: 4rem 0 3rem;
            position: relative;
            z-index: 1;
        }

        /* Brand column */
        .footer-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--em-gold);
            margin-bottom: 0.75rem;
        }

        .footer-tagline {
            color: #7878a0;
            font-size: 0.9rem;
            line-height: 1.7;
            max-width: 240px;
        }

        /* Social icons */
        .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px; height: 36px;
            border-radius: 50%;
            border: 1px solid rgba(201,168,76,0.25);
            color: #7878a0;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.25s;
            margin-right: 8px;
        }
        .footer-social a:hover {
            background: var(--em-gold);
            border-color: var(--em-gold);
            color: #fff;
        }

        /* Footer headings */
        .footer-heading {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: var(--em-gold);
            margin-bottom: 1.2rem;
            padding-bottom: 0.6rem;
            border-bottom: 1px solid rgba(201,168,76,0.2);
            letter-spacing: 0.5px;
        }

        /* Footer links */
        .footer-links { list-style: none; padding: 0; margin: 0; }
        .footer-links li { margin-bottom: 0.6rem; }
        .footer-links a {
            color: #7878a0;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s, padding-left 0.2s;
            display: inline-block;
        }
        .footer-links a:hover { color: var(--em-gold); padding-left: 4px; }
        .footer-links a::before {
            content: '›';
            margin-right: 6px;
            color: rgba(201,168,76,0.4);
            transition: color 0.2s;
        }
        .footer-links a:hover::before { color: var(--em-gold); }

        /* Contact items */
        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 0.85rem;
        }
        .footer-contact-icon {
            width: 30px; height: 30px;
            border-radius: 6px;
            background: rgba(201,168,76,0.1);
            border: 1px solid rgba(201,168,76,0.15);
            display: flex; align-items: center; justify-content: center;
            color: var(--em-gold);
            font-size: 0.8rem;
            flex-shrink: 0;
        }
        .footer-contact-text {
            color: #9898b8;
            font-size: 0.88rem;
            line-height: 1.5;
            padding-top: 4px;
        }
        .footer-contact-text strong {
            display: block;
            color: #b8b8cc;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1px;
        }

        /* Divider */
        .footer-divider {
            border: none;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(201,168,76,0.2), transparent);
            margin: 0;
        }

        /* Copyright bar */
        .footer-copyright {
            padding: 1.2rem 0;
            position: relative;
            z-index: 1;
        }
        .footer-copyright p {
            color: #4a4a6a;
            font-size: 0.82rem;
            margin: 0;
        }
        .footer-copyright a {
            color: rgba(201,168,76,0.6);
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-copyright a:hover { color: var(--em-gold); }

        /* Copyright badge */
        .copyright-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(201,168,76,0.08);
            border: 1px solid rgba(201,168,76,0.12);
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 0.8rem;
            color: #5a5a7a;
        }
        .copyright-badge .em-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--em-gold);
            opacity: 0.6;
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ── NAVBAR ────────────────────────────────────────────────────── --}}
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span>Edwin's Merchandise</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Shop</a></li>
            </ul>

            <form class="d-flex me-3" action="{{ route('products.search') }}" method="GET">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Search products..." style="width:220px">
                <button class="btn btn-gold btn-sm ms-1" type="submit"><i class="bi bi-search"></i></button>
            </form>

            <ul class="navbar-nav">
                @auth
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3 fs-5" style="color:#ddd"></i>
                            @php $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity'); @endphp
                            @if($cartCount > 0)
                                <span class="badge bg-danger rounded-pill position-absolute" style="top:0;right:0;font-size:.65rem">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle" style="color:#ddd"></i>
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile') }}">My Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}">My Orders</a></li>
                            @if(auth()->user()->role === 'admin')
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-warning" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn btn-gold btn-sm ms-2" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- ── FLASH MESSAGES ──────────────────────────────────────────────── --}}
<div class="container mt-2">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

{{-- ── PAGE CONTENT ─────────────────────────────────────────────────── --}}
@yield('content')

{{-- ══════════════════════════════════════════════════════════════════
     BEAUTIFUL FOOTER
════════════════════════════════════════════════════════════════════ --}}
<footer class="site-footer">
    <div class="footer-main">
        <div class="container">
            <div class="row g-5">

                {{-- Column 1: Brand --}}
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand-name">Edwin's Merchandise</div>
                    <p class="footer-tagline">
                        Your trusted destination for premium clothing, electronics, and accessories. Quality you can feel, prices you will love.
                    </p>
                    <div class="footer-social mt-4">
                        <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" title="Twitter/X"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                {{-- Column 2: Quick Links --}}
                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="footer-heading">Shop</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('products.index') }}">All Products</a></li>
                        <li><a href="{{ route('products.index') }}?on_sale=1">Sale Items</a></li>
                        <li><a href="{{ route('category.show', 'mens-clothing') }}">Men's Clothing</a></li>
                        <li><a href="{{ route('category.show', 'womens-clothing') }}">Women's Clothing</a></li>
                        <li><a href="{{ route('category.show', 'electronics') }}">Electronics</a></li>
                        <li><a href="{{ route('category.show', 'footwear') }}">Footwear</a></li>
                    </ul>
                </div>

                {{-- Column 3: Account --}}
                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="footer-heading">Account</h6>
                    <ul class="footer-links">
                        @auth
                            <li><a href="{{ route('profile') }}">My Profile</a></li>
                            <li><a href="{{ route('orders.index') }}">My Orders</a></li>
                            <li><a href="{{ route('cart.index') }}">My Cart</a></li>
                        @else
                            <li><a href="{{ route('register') }}">Create Account</a></li>
                            <li><a href="{{ route('login') }}">Login</a></li>
                        @endauth
                        <li><a href="{{ route('products.index') }}">Browse Products</a></li>
                    </ul>
                </div>

                {{-- Column 4: Contact --}}
                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-heading">Get In Touch</h6>

                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="footer-contact-text">
                            <strong>Address</strong>
                            Plot 1178 Durumi District, Abuja, Nigeria
                        </div>
                    </div>

                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="footer-contact-text">
                            <strong>Phone</strong>
                            +234 806 128 6691
                        </div>
                    </div>

                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="footer-contact-text">
                            <strong>Email</strong>
                            info@edwinsmerchandise.com
                        </div>
                    </div>

                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div class="footer-contact-text">
                            <strong>Business Hours</strong>
                            Mon – Sat: 8:00 AM – 8:00 PM
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <hr class="footer-divider">

    {{-- Copyright Bar --}}
    <div class="footer-copyright">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="copyright-badge">
                    <span class="em-dot"></span>
                    &copy; {{ date('Y') }} Edwin's Merchandise. All rights reserved.
                </div>
                <div style="font-size:0.8rem; color:#3a3a5a">
                    Built with ❤️ in Nigeria &nbsp;|&nbsp;
                    <a href="#">Privacy Policy</a> &nbsp;|&nbsp;
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>