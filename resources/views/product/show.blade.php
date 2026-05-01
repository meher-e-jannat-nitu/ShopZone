@extends('layout')
@section('title', $product->name)
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-5">
            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" 
                     class="img-fluid rounded-3 shadow" style="width:100%;">
            @else
                <img src="https://via.placeholder.com/500x400?text={{ urlencode($product->name) }}" 
                     class="img-fluid rounded-3 shadow" style="width:100%;">
            @endif
        </div>
        <div class="col-lg-7">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">{{ $product->name }}</li>
                </ol>
            </nav>
            <span class="badge bg-secondary mb-2">{{ $product->category }}</span>
            <h2 class="fw-bold">{{ $product->name }}</h2>
            <h3 class="product-price my-3">৳{{ number_format($product->price, 2) }}</h3>
            <p class="text-muted">{{ $product->description }}</p>
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                    {{ $product->stock > 0 ? 'In Stock ('.$product->stock.')' : 'Out of Stock' }}
                </span>
            </div>
            @if($product->stock > 0)
                @auth
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5">
                    <i class="fas fa-sign-in-alt"></i> Login to Buy
                </a>
                @endauth
            @endif
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg ms-2">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>
@endsection