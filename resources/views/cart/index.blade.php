@extends('layout')
@section('title', 'My Cart - ShopZone')
@section('content')
<div class="container mt-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-shopping-cart"></i> My Cart</h2>
    @if($cartItems->count() > 0)
    <div class="row">
        <div class="col-lg-8">
            @foreach($cartItems as $item)
            <div class="card border-0 shadow-sm mb-3" style="border-radius:15px;">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-3">
                            @if($item->product->image)
                                <img src="{{ asset('storage/'.$item->product->image) }}" 
                                     class="img-fluid rounded" 
                                     style="height:80px;object-fit:cover;">
                            @else
                                <img src="https://via.placeholder.com/80x80" 
                                     class="img-fluid rounded">
                            @endif
                        </div>
                        <div class="col-4">
                            <h6 class="fw-bold">{{ $item->product->name }}</h6>
                            <span class="product-price">
                                ৳{{ number_format($item->product->price, 2) }}
                            </span>
                        </div>
                        <div class="col-3">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="input-group input-group-sm">
                                    <input type="number" name="quantity" 
                                           value="{{ $item->quantity }}" 
                                           min="1" class="form-control text-center">
                                    <button class="btn btn-outline-primary" type="submit">
                                        <i class="fas fa-sync"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-2 text-end">
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius:15px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <hr>
                    @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">
                            {{ $item->product->name }} x{{ $item->quantity }}
                        </span>
                        <span>৳{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span style="color:#667eea;">
                            ৳{{ number_format($total, 2) }}
                        </span>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-primary w-100 mt-4 py-2">
                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
        <h4 class="text-muted">Your cart is empty!</h4>
        <a href="{{ route('home') }}" class="btn btn-primary mt-3">
            <i class="fas fa-shopping-bag"></i> Start Shopping
        </a>
    </div>
    @endif
</div>
@endsection