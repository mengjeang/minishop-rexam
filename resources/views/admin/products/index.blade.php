@extends('layouts.admin')

@section('title', 'Products Management')
@section('page-title', 'Products Management')

@php
$hideBootstrapAlerts = true;

function getSortLink($column, $currentSort, $currentDirection) {
    $direction = ($currentSort === $column && $currentDirection === 'asc') ? 'desc' : 'asc';
    return '?sort_by=' . $column . '&sort_direction=' . $direction;
}

function getSortIcon($column, $currentSort, $currentDirection) {
    if ($currentSort !== $column) {
        return '<i class="fas fa-sort text-muted ms-1"></i>';
    }
    return $currentDirection === 'asc'
        ? '<i class="fas fa-sort-up text-primary ms-1"></i>'
        : '<i class="fas fa-sort-down text-primary ms-1"></i>';
}
@endphp

@section('content')
<style>
.stats-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
}
.product-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #e9ecef;
}
.table {
    border-collapse: separate;
    border-spacing: 0;
}
.table thead th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    color: #495057;
    padding: 1rem;
}
.table tbody tr {
    transition: background-color 0.2s ease;
}
.table tbody tr:hover {
    background-color: #f8f9fa;
}
.btn-group .btn {
    border-radius: 6px !important;
    margin: 0 1px;
}
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}
.card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 1px solid #dee2e6;
    border-radius: 15px 15px 0 0 !important;
}
.pagination .page-link {
    border-radius: 8px !important;
    margin: 0 2px;
    border: 1px solid #dee2e6;
}
.pagination .page-item.active .page-link {
    background-color: #667eea;
    border-color: #667eea;
}
</style>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="fas fa-boxes me-2 text-primary"></i>Products Management</h2>
        <p class="text-muted mb-0">Manage your product inventory and details</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-lg">
        <i class="fas fa-plus me-2"></i>Add New Product
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stats-card text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title mb-1">{{ $stats['total'] }}</h3>
                    <small class="opacity-75">Total Products</small>
                </div>
                <div class="fs-2 opacity-75">
                    <i class="fas fa-box"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stats-card text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title mb-1">{{ $stats['active'] }}</h3>
                    <small class="opacity-75">Active Products</small>
                </div>
                <div class="fs-2 opacity-75">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stats-card text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title mb-1">{{ $stats['in_stock'] }}</h3>
                    <small class="opacity-75">In Stock</small>
                </div>
                <div class="fs-2 opacity-75">
                    <i class="fas fa-warehouse"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card stats-card text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title mb-1">{{ $stats['out_of_stock'] }}</h3>
                    <small class="opacity-75">Out of Stock</small>
                </div>
                <div class="fs-2 opacity-75">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search Bar -->
<div class="row mb-4">
    <div class="col-lg-6 mx-auto">
        <form action="{{ route('admin.products.index') }}" method="GET" autocomplete="off">
            <div class="input-group shadow rounded-pill bg-white position-relative" style="overflow:visible;">
                <input type="text" name="search" class="form-control border-0 bg-white px-4 py-3 fs-5 rounded-pill" placeholder="🔍 Search products by name, ID, or details..." value="{{ request('search') }}" aria-label="Search products" style="box-shadow:none;">
                <button class="btn btn-primary rounded-pill px-4 py-2 ms-n5 position-relative" type="submit" style="z-index:2;">
                    <i class="fas fa-search"></i>
                </button>
                @if(request('search'))
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 ms-2 position-absolute top-50 end-0 translate-middle-y" title="Clear search" style="z-index:2;">
                    <i class="fas fa-times"></i>
                </a>
                @endif
            </div>
        </form>
    </div>
</div>
<!-- End Search Bar -->

<!-- Products Table -->
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Products</h5>
            <div class="d-flex align-items-center">
                <span class="badge bg-primary me-2">{{ $products->total() }} Total</span>
                <small class="text-muted">Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</small>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 border-0">Image</th>
                        <th class="border-0">
                            <a href="{{ getSortLink('product_id', $sortBy ?? 'created_at', $sortDirection ?? 'desc') }}" class="text-decoration-none text-dark fw-bold">
                                ID {!! getSortIcon('product_id', $sortBy ?? 'created_at', $sortDirection ?? 'desc') !!}
                            </a>
                        </th>
                        <th class="border-0">
                            <a href="{{ getSortLink('name', $sortBy ?? 'created_at', $sortDirection ?? 'desc') }}" class="text-decoration-none text-dark fw-bold">
                                Product Details {!! getSortIcon('name', $sortBy ?? 'created_at', $sortDirection ?? 'desc') !!}
                            </a>
                        </th>
                        <th class="border-0">
                            <a href="{{ getSortLink('price', $sortBy ?? 'created_at', $sortDirection ?? 'desc') }}" class="text-decoration-none text-dark fw-bold">
                                Price {!! getSortIcon('price', $sortBy ?? 'created_at', $sortDirection ?? 'desc') !!}
                            </a>
                        </th>
                        <th class="border-0">
                            <a href="{{ getSortLink('stock', $sortBy ?? 'created_at', $sortDirection ?? 'desc') }}" class="text-decoration-none text-dark fw-bold">
                                Stock {!! getSortIcon('stock', $sortBy ?? 'created_at', $sortDirection ?? 'desc') !!}
                            </a>
                        </th>
                        <th class="border-0">
                            <a href="{{ getSortLink('status', $sortBy ?? 'created_at', $sortDirection ?? 'desc') }}" class="text-decoration-none text-dark fw-bold">
                                Status {!! getSortIcon('status', $sortBy ?? 'created_at', $sortDirection ?? 'desc') !!}
                            </a>
                        </th>
                        <th class="text-center border-0">
                            <a href="{{ getSortLink('created_at', $sortBy ?? 'created_at', $sortDirection ?? 'desc') }}" class="text-decoration-none text-dark fw-bold">
                                Date Added {!! getSortIcon('created_at', $sortBy ?? 'created_at', $sortDirection ?? 'desc') !!}
                            </a>
                        </th>
                        <th class="text-center border-0">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="ps-4">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                            @else
                                <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                    <i class="fas fa-image text-muted fs-4"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold text-primary">{{ $product->product_id }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-1">{{ $product->name }}</div>
                            <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::limit($product->description, 60) }}</p>
                        </td>
                        <td>
                            <span class="fw-bold text-success fs-5">${{ number_format($product->price, 2) }}</span>
                        </td>
                        <td>
                            @if($product->stock > 10)
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="fas fa-check-circle me-1"></i>{{ $product->stock }}
                                </span>
                            @elseif($product->stock > 0)
                                <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i>{{ $product->stock }}
                                </span>
                            @else
                                <span class="badge bg-danger fs-6 px-3 py-2">
                                    <i class="fas fa-times-circle me-1"></i>Out of Stock
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($product->status === 'ACTIVE')
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="fas fa-play-circle me-1"></i>Active
                                </span>
                            @else
                                <span class="badge bg-secondary fs-6 px-3 py-2">
                                    <i class="fas fa-pause-circle me-1"></i>Inactive
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <small class="text-muted">{{ $product->created_at->format('M d, Y') }}</small>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.products.show', $product->product_id) }}" class="btn btn-sm btn-outline-primary" title="View Details" data-bs-toggle="tooltip">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $product->product_id) }}" class="btn btn-sm btn-outline-warning" title="Edit Product" data-bs-toggle="tooltip">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->product_id) }}" method="POST" class="d-inline" id="delete-form-{{ $product->product_id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Delete Product" data-bs-toggle="tooltip"
                                            onclick="confirmDelete('{{ $product->product_id }}', '{{ $product->name }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-box-open fa-4x text-muted mb-4"></i>
                                <h4 class="text-muted mb-2">No products found</h4>
                                <p class="text-muted mb-4">Start building your product catalog by adding your first item.</p>
                                <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-plus me-2"></i>Create Your First Product
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
@if($products->hasPages())
<div class="d-flex justify-content-between align-items-center mt-4">
    <div class="text-muted small">
        Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products
        <br>
        <strong>Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</strong>
    </div>
    <nav>
        {{ $products->links() }}
    </nav>
</div>
@endif

<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Show success message if exists
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session("success") }}',
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    @endif

    // Show error message if exists
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session("error") }}',
            timer: 4000,
            showConfirmButton: true
        });
    @endif
});

// SweetAlert delete confirmation
function confirmDelete(productId, productName) {
    Swal.fire({
        title: 'Delete Product',
        text: `Are you sure you want to delete "${productName}"? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + productId).submit();
        }
    });
}
</script>
@endsection