@extends('layouts.app')
@section('title', 'Page Not Found')

@section('content')
<div class="container py-5 text-center" style="min-height:60vh; display:flex; align-items:center; justify-content:center;">
    <div>
        <div style="font-size:5rem">🔍</div>
        <h1 class="display-1 fw-bold" style="color:var(--em-gold)">404</h1>
        <h3 class="mt-2 mb-3">Page Not Found</h3>
        <p class="text-muted" style="max-width:400px; margin:0 auto">
            The page you're looking for doesn't exist or may have been moved.
        </p>
        <div class="d-flex gap-3 justify-content-center mt-4">
            <a href="{{ route('home') }}" class="btn btn-gold btn-lg">Go to Homepage</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-lg">Browse Products</a>
        </div>
    </div>
</div>
@endsection