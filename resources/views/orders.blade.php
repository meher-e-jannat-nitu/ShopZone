@extends('layout')
@section('title', 'My Orders - ShopZone')
@section('content')
<div class="container mt-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-box"></i> My Orders</h2>

    @if($orders->count() > 0)
        @foreach($orders as $order)
        <div class="card border-0 shadow-sm mb-4" style="border-radius:15px;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center p-4"
                 style="border-radius:15px 15px 0 0;">
                <div>
                    <span class="fw-bold">Order #{{ $order->id }}</span>
                    <small class="text-muted ms-3">{{ $order->created_at->format('d M Y') }}</small>
                </div>
                <span class="badge rounded-pill px-3 py-2
                    @if($order->status == 'delivered') bg-success
                    @elseif($order->status == 'pending') bg-warning text-dark
                    @elseif($order->status == 'processing') bg-info
                    @else bg-danger @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="card-body p-4">
                @foreach($order->items as $item)
                <div class="d-flex justify-content-between mb-2">
                    <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                    <span>৳{{ number_format($item->price * $item->quantity, 2) }}</span>
                </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total Amount</span>
                    <span style="color:#667eea;">৳{{ number_format($order->total, 2) }}</span>
                </div>
                <div class="mt-2">
                    <small class="text-muted">
                        <i class="fas fa-map-marker-alt"></i> {{ $order->address }}
                    </small>
                </div>
            </div>
        </div>
        @endforeach
    @else
    <div class="text-center py-5">
        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
        <h4 class="text-muted">No orders yet!</h4>
        <a href="{{ route('home') }}" class="btn btn-primary mt-3">Start Shopping</a>
    </div>
    @endif
</div>
@endsection