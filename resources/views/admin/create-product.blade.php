@extends('layout')
@section('title', 'Add Product')
@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius:15px;">
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-plus-circle"></i> Add New Product
                    </h4>
                    <form action="{{ route('admin.products.store') }}" 
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Product Name</label>
                                <input type="text" name="name" class="form-control" 
                                       placeholder="Enter product name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option value="Electronics">Electronics</option>
                                    <option value="Clothing">Clothing</option>
                                    <option value="Books">Books</option>
                                    <option value="Home">Home</option>
                                    <option value="Sports">Sports</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Price (৳)</label>
                                <input type="number" name="price" class="form-control" 
                                       placeholder="0.00" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Stock</label>
                                <input type="number" name="stock" class="form-control" 
                                       placeholder="0" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="description" class="form-control" 
                                          rows="4" placeholder="Product description" 
                                          required></textarea>
                            </div>
                            <div class="col-12 mb-4">
                                <label class="form-label fw-bold">Product Image</label>
                                <input type="file" name="image" 
                                       class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary px-5 py-2">
                                <i class="fas fa-save"></i> Save Product
                            </button>
                            <a href="{{ route('admin.products') }}" 
                               class="btn btn-outline-secondary px-5 py-2">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection