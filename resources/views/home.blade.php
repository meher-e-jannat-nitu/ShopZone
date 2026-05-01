@extends('layout')

@section('title', 'Home - ShopZone')

@section('content')

<div class="hero">
    <div class="container">
        <h1><i class="fas fa-shopping-bag"></i> Welcome to ShopZone</h1>
        <p class="lead mb-4">Discover amazing products at the best prices!</p>
        <form action="{{ route('home') }}" method="GET" class="d-flex justify-content-center">
            <div class="input-group" style="max-width: 500px;">
                <input type="text" name="search" class="form-control form-control-lg" 
                       placeholder="Search products..." value="{{ request('search') }}">
                <button class="btn btn-warning btn-lg" type="submit">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
    </div>
</div>

<div class="container mt-5">

    {{-- Category Filter --}}
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <a href="{{ route('home') }}" 
           class="btn {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill">
            All Products
        </a>
        @foreach(['Electronics', 'Clothing', 'Books', 'Home', 'Sports'] as $cat)
        <a href="{{ route('home', ['category' => $cat]) }}" 
           class="btn {{ request('category') == $cat ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill">
            {{ $cat }}
        </a>
        @endforeach
    </div>

    {{-- Products Grid --}}
    @if($products->count() > 0)
    <div class="row g-4">
        @foreach($products as $product)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card product-card h-100">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         alt="{{ $product->name }}">
                @else
                    <img src="https://via.placeholder.com/300x220?text={{ urlencode($product->name) }}" 
                         alt="{{ $product->name }}">
                @endif
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary mb-2" style="width: fit-content;">
                        {{ $product->category }}
                    </span>
                    <h6 class="card-title fw-bold">{{ $product->name }}</h6>
                    <p class="card-text text-muted small flex-grow-1">
                        {{ Str::limit($product->description, 60) }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="product-price">৳{{ number_format($product->price, 2) }}</span>
                        <small class="text-muted">Stock: {{ $product->stock }}</small>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <a href="{{ route('product.show', $product->id) }}" 
                           class="btn btn-outline-primary btn-sm flex-grow-1">
                            <i class="fas fa-eye"></i> View
                        </a>
                        @auth
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-cart-plus"></i>
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-5">
        {{ $products->links() }}
    </div>

    @else
    <div class="text-center py-5">
        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
        <h4 class="text-muted">No products found!</h4>
        <a href="{{ route('home') }}" class="btn btn-primary mt-3">View All Products</a>
    </div>
    @endif

</div>
@endsection