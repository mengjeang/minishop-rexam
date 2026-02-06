<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniShop - Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #2d3748;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        .navbar-brand i {
            color: #667eea;
        }
        .cart-badge {
            position: relative;
        }
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e53e3e;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.1;
        }

        .page-header .container {
            position: relative;
            z-index: 1;
        }

        .cart-item {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            padding: 25px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .cart-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #f1f5f9;
        }

        .product-info h5 {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .product-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: #667eea;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            width: 35px;
            height: 35px;
            border: 1px solid #e2e8f0;
            background: white;
            color: #667eea;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quantity-btn:hover {
            background: #667eea;
            color: white;
        }

        .quantity-input {
            width: 70px;
            text-align: center;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 5px;
            font-weight: 500;
        }

        .subtotal {
            font-size: 1.1rem;
            font-weight: 600;
            color: #38a169;
        }

        .remove-btn {
            background: #fed7d7;
            color: #e53e3e;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            background: #feb2b2;
            color: #c53030;
        }

        .cart-summary {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            padding: 30px;
            position: sticky;
            top: 20px;
        }

        .summary-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f5f9;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 1rem;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.3rem;
            font-weight: 700;
            color: #2d3748;
            padding-top: 20px;
            border-top: 2px solid #f1f5f9;
            margin-bottom: 25px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4);
        }

        .empty-cart {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .empty-cart-icon {
            font-size: 4rem;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        .empty-cart h3 {
            color: #4a5568;
            margin-bottom: 15px;
        }

        .empty-cart p {
            color: #718096;
            margin-bottom: 30px;
        }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 30px;
        }

        .alert-success {
            background: #f0fff4;
            color: #38a169;
        }

        .alert-danger {
            background: #fed7d7;
            color: #e53e3e;
        }

        @media (max-width: 768px) {
            .cart-item {
                padding: 20px;
            }
            .product-image {
                width: 60px;
                height: 60px;
            }
            .cart-summary {
                position: static;
                margin-top: 30px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand text-primary" href="/shop">
                <i class="fas fa-shopping-bag me-2"></i>MiniShop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/shop">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/shop#products">Products</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="/admin" title="Admin Dashboard">
                            <i class="fas fa-user-shield"></i> Admin
                        </a>
                    </li>
                    <li class="nav-item cart-badge">
                        <a class="nav-link active" href="/cart">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            @if(count(session('cart', [])) > 0)
                            <span class="cart-count">{{ count(session('cart', [])) }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="mb-3">Shopping Cart</h1>
                    <p class="mb-0 fs-5">Review your items and proceed to checkout</p>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-shopping-cart fa-5x text-white opacity-25"></i>
                </div>
            </div>
        </div>
    </section>

    <div class="container mb-5">
        <!-- Alert Messages -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(empty($cart))
        <!-- Empty Cart State -->
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added any products to your cart yet.</p>
            <a href="/shop" class="btn btn-primary">
                <i class="fas fa-arrow-left me-2"></i>Continue Shopping
            </a>
        </div>
        @else
        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <form action="/cart/update" method="POST" id="cart-form">
                    @csrf
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $item)
                    @php
                        $product = \App\Models\Product::where('product_id', $id)->first();
                        $maxQuantity = $product ? $product->stock : 0;
                    @endphp
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                @if(isset($item['image']) && $item['image'])
                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="product-image">
                                @else
                                    <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <div class="product-info">
                                    <h5>{{ $item['name'] }}</h5>
                                    <div class="product-price">${{ number_format($item['price'], 2) }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-warehouse me-1"></i>
                                        @if($product && $product->stock > 0)
                                            {{ $product->stock }} in stock
                                        @else
                                            Out of stock
                                        @endif
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="quantity-controls">
                                    <button type="button" class="quantity-btn" onclick="changeQuantity('{{ $id }}', -1)"
                                            @if($item['quantity'] <= 1) disabled @endif>
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" name="quantity[{{ $id }}]" value="{{ $item['quantity'] }}"
                                           min="1" max="{{ $maxQuantity }}" class="quantity-input" id="quantity-{{ $id }}"
                                           onchange="validateQuantity(this)">
                                    <button type="button" class="quantity-btn" onclick="changeQuantity('{{ $id }}', 1)"
                                            @if($item['quantity'] >= $maxQuantity) disabled @endif>
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                @if($product && $product->stock < $item['quantity'])
                                <div class="text-danger small mt-1">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Only {{ $product->stock }} available
                                </div>
                                @endif
                            </div>
                            <div class="col-md-2 text-center">
                                <div class="subtotal">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                            </div>
                            <div class="col-md-1 text-center">
                                <form action="/cart/remove/{{ $id }}" method="POST" class="d-inline" id="remove-form-{{ $id }}">
                                    @csrf
                                    <button type="button" class="btn remove-btn btn-sm" onclick="confirmRemove('{{ $id }}', '{{ $item['name'] }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @php $total += $item['price'] * $item['quantity']; @endphp
                    @endforeach

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="/shop" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                        <form action="/cart/clear" method="POST" class="d-inline" id="clear-cart-form">
                            @csrf
                            <button type="button" class="btn btn-danger" onclick="confirmClearCart()">
                                <i class="fas fa-trash me-2"></i>Clear All
                            </button>
                        </form>
                    </div>
                </form>
            </div>

            <!-- Cart Summary -->
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h4 class="summary-title">
                        <i class="fas fa-receipt me-2"></i>Order Summary
                    </h4>

                    <div class="summary-row">
                        <span>Subtotal ({{ count($cart) }} items)</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>

                    <div class="summary-row">
                        <span>Shipping</span>
                        <span class="text-success">Free</span>
                    </div>

                    <div class="summary-row">
                        <span>Tax</span>
                        <span>${{ number_format($total * 0.08, 2) }}</span>
                    </div>

                    <div class="summary-total">
                        <span>Total</span>
                        <span>${{ number_format($total * 1.08, 2) }}</span>
                    </div>

                    @php
                        $hasAvailableItems = false;
                        foreach($cart as $id => $item) {
                            $product = \App\Models\Product::where('product_id', $id)->first();
                            if ($product && $product->stock > 0) {
                                $hasAvailableItems = true;
                                break;
                            }
                        }
                    @endphp

                    @if($hasAvailableItems)
                    <a href="/checkout" class="btn btn-success w-100">
                        <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                    </a>
                    @else
                    <button type="button" class="btn btn-secondary w-100" disabled>
                        <i class="fas fa-times-circle me-2"></i>Checkout Unavailable
                    </button>
                    @endif

                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>Secure checkout with SSL encryption
                        </small>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function changeQuantity(productId, delta) {
            const input = document.getElementById('quantity-' + productId);
            const currentValue = parseInt(input.value);
            const maxValue = parseInt(input.getAttribute('max'));
            const newValue = Math.max(1, Math.min(maxValue, currentValue + delta));
            input.value = newValue;

            // Update button states
            updateQuantityButtons(productId);
        }

        function validateQuantity(input) {
            const value = parseInt(input.value);
            const maxValue = parseInt(input.getAttribute('max'));
            const minValue = parseInt(input.getAttribute('min'));

            if (value > maxValue) {
                input.value = maxValue;
                Swal.fire({
                    title: 'Stock Limit',
                    text: 'You cannot add more than ' + maxValue + ' of this item.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            } else if (value < minValue) {
                input.value = minValue;
            }

            // Update button states
            const productId = input.id.replace('quantity-', '');
            updateQuantityButtons(productId);
        }

        function updateQuantityButtons(productId) {
            const input = document.getElementById('quantity-' + productId);
            const value = parseInt(input.value);
            const maxValue = parseInt(input.getAttribute('max'));

            // Update minus button
            const minusBtn = input.previousElementSibling;
            minusBtn.disabled = value <= 1;

            // Update plus button
            const plusBtn = input.nextElementSibling;
            plusBtn.disabled = value >= maxValue;
        }

        // Initialize button states on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.quantity-input').forEach(input => {
                const productId = input.id.replace('quantity-', '');
                updateQuantityButtons(productId);
            });
        });

        // Auto-submit form when quantity changes (optional enhancement)
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                // Could auto-submit here if desired
                // document.getElementById('cart-form').submit();
            });
        });

        // SweetAlert remove confirmation
        window.confirmRemove = function(itemId, itemName) {
            Swal.fire({
                title: 'Remove Item',
                text: `Are you sure you want to remove "${itemName}" from your cart?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('remove-form-' + itemId).submit();
                }
            });
        };

        // SweetAlert clear cart confirmation
        window.confirmClearCart = function() {
            Swal.fire({
                title: 'Clear Cart',
                text: 'Are you sure you want to remove all items from your cart? This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, clear all!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('clear-cart-form').submit();
                }
            });
        };
    </script>
</body>
</html>