@extends('layouts.admin')

@section('title', 'Product Details')
@section('page-title', 'Product Details')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Product Information</h5>
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.products.edit', $product->product_id) }}" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back to List
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-4">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                 class="img-fluid rounded shadow" style="max-width: 250px;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                 style="width: 250px; height: 250px;">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <h3 class="mb-3">{{ $product->name }}</h3>

                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <div class="border rounded p-3 text-center">
                                    <div class="h4 mb-0 text-primary fw-bold">${{ number_format($product->price, 2) }}</div>
                                    <small class="text-muted">Price</small>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="border rounded p-3 text-center">
                                    <div class="h4 mb-0 fw-bold
                                        @if($product->stock > 10) text-success
                                        @elseif($product->stock > 0) text-warning
                                        @else text-danger @endif">
                                        {{ $product->stock }}
                                    </div>
                                    <small class="text-muted">Stock</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h6 class="fw-bold"><i class="fas fa-info-circle me-2"></i>Status</h6>
                            @if($product->status === 'ACTIVE')
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="fas fa-check me-1"></i>Active
                                </span>
                            @else
                                <span class="badge bg-secondary fs-6 px-3 py-2">
                                    <i class="fas fa-pause me-1"></i>Inactive
                                </span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <h6 class="fw-bold"><i class="fas fa-hashtag me-2"></i>Product ID</h6>
                            <code class="fs-6">{{ $product->product_id }}</code>
                        </div>

                        @if($product->description)
                        <div class="mb-3">
                            <h6 class="fw-bold"><i class="fas fa-align-left me-2"></i>Description</h6>
                            <p class="mb-0">{{ $product->description }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.edit', $product->product_id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Product
                    </a>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Add New Product
                    </a>
                    <button class="btn btn-outline-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash me-2"></i>Delete Product
                    </button>
                </div>
            </div>
        </div>

        <!-- Product Stats -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Product Stats</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <div class="h5 mb-0 text-info">{{ $product->orderItems->count() }}</div>
                            <small class="text-muted">Orders</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <div class="h5 mb-0 text-success">
                                ${{ number_format($product->orderItems->reduce(function($carry, $item) {
                                    return $carry + ($item->quantity * $item->price);
                                }, 0), 2) }}
                            </div>
                            <small class="text-muted">Revenue</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="delete-form" action="{{ route('admin.products.destroy', $product->product_id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
function confirmDelete() {
    Swal.fire({
        title: 'Delete Product',
        text: 'Are you sure you want to delete this product? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form').submit();
        }
    });
}
</script>
@endsection