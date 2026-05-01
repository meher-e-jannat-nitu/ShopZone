@extends('layout')
@section('title', 'Checkout - ShopZone')
@section('content')
<div class="container mt-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-credit-card"></i> Checkout</h2>
    <div class="row">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm" style="border-radius:15px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Delivery Information</h5>
                    <form action="{{ route('order.place') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Full Address</label>
                            <textarea name="address" class="form-control" 
                                      rows="3" placeholder="Enter your delivery address" 
                                      required>{{ old('address') }}</textarea>
                            @error('address')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <input type="text" name="phone" 
                                       class="form-control" 
                                       placeholder="01XXXXXXXXX" 
                                       value="{{ old('phone') }}" required>
                            </div>
                            @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fas fa-check-circle"></i> Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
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
                        <span style="color:#667eea;">৳{{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection