@extends('layout')
@section('title', 'Admin Dashboard')
@section('content')
<div class="container mt-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h2>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white" 
                 style="border-radius:15px; background:linear-gradient(135deg,#667eea,#764ba2);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75">Total Products</p>
                            <h2 class="fw-bold">{{ $totalProducts }}</h2>
                        </div>
                        <i class="fas fa-box fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white" 
                 style="border-radius:15px; background:linear-gradient(135deg,#f093fb,#f5576c);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75">Total Orders</p>
                            <h2 class="fw-bold">{{ $totalOrders }}</h2>
                        </div>
                        <i class="fas fa-shopping-bag fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white" 
                 style="border-radius:15px; background:linear-gradient(135deg,#4facfe,#00f2fe);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75">Total Users</p>
                            <h2 class="fw-bold">{{ $totalUsers }}</h2>
                        </div>
                        <i class="fas fa-users fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white" 
                 style="border-radius:15px; background:linear-gradient(135deg,#43e97b,#38f9d7);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75">Revenue</p>
                            <h2 class="fw-bold">৳{{ number_format($totalRevenue, 0) }}</h2>
                        </div>
                        <i class="fas fa-dollar-sign fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <a href="{{ route('admin.products.create') }}" 
               class="btn btn-primary w-100 py-3 fw-bold">
                <i class="fas fa-plus-circle fa-lg me-2"></i> Add New Product
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.products') }}" 
               class="btn btn-outline-primary w-100 py-3 fw-bold">
                <i class="fas fa-box fa-lg me-2"></i> Manage Products
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.orders') }}" 
               class="btn btn-outline-primary w-100 py-3 fw-bold">
                <i class="fas fa-list fa-lg me-2"></i> Manage Orders
            </a>
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="card border-0 shadow-sm" style="border-radius:15px;">
        <div class="card-header bg-white p-4" style="border-radius:15px 15px 0 0;">
            <h5 class="fw-bold mb-0">Recent Orders</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr>
                            <td class="px-4 fw-bold">#{{ $order->id }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>৳{{ number_format($order->total, 2) }}</td>
                            <td>
                                <span class="badge rounded-pill
                                    @if($order->status=='delivered') bg-success
                                    @elseif($order->status=='pending') bg-warning text-dark
                                    @elseif($order->status=='processing') bg-info
                                    @else bg-danger @endif px-3">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection