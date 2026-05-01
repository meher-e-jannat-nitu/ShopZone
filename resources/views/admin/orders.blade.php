@extends('layout')
@section('title', 'Manage Orders')
@section('content')
<div class="container mt-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-list"></i> Manage Orders</h2>

    <div class="card border-0 shadow-sm" style="border-radius:15px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Order ID</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td class="px-4 fw-bold">#{{ $order->id }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->phone }}</td>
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
                            <td>
                                <form action="{{ route('admin.orders.status', $order->id) }}" 
                                      method="POST" class="d-flex gap-2">
                                    @csrf @method('PUT')
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="pending" 
                                            {{ $order->status=='pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="processing" 
                                            {{ $order->status=='processing' ? 'selected' : '' }}>
                                            Processing
                                        </option>
                                        <option value="delivered" 
                                            {{ $order->status=='delivered' ? 'selected' : '' }}>
                                            Delivered
                                        </option>
                                        <option value="cancelled" 
                                            {{ $order->status=='cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>
                                    </select>
                                    <button class="btn btn-sm btn-primary">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection