<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniShop - Secure Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            background-color: #f8fafc;
        }

        .checkout-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0 40px;
            position: relative;
            overflow: hidden;
        }

        .checkout-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.1;
        }

        .checkout-header-content {
            position: relative;
            z-index: 1;
        }

        .checkout-progress {
            background: white;
            padding: 30px 0;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        }

        .progress-step {
            text-align: center;
            position: relative;
        }

        .progress-step::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 50%;
            right: -50%;
            height: 2px;
            background: #e2e8f0;
            z-index: 1;
        }

        .progress-step:last-child::before {
            display: none;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #718096;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            position: relative;
            z-index: 2;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .step-circle.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .step-circle.completed {
            background: #48bb78;
            color: white;
        }

        .checkout-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-top: -30px;
            position: relative;
            z-index: 10;
        }

        .checkout-form-section {
            padding: 40px;
            border-right: 1px solid #e2e8f0;
        }

        .checkout-summary-section {
            background: #f8fafc;
            padding: 40px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-control.is-invalid {
            border-color: #e53e3e;
        }

        .invalid-feedback {
            display: block;
            color: #e53e3e;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .order-summary-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .order-summary-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
        }

        .order-item {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item-name {
            font-weight: 500;
            color: #2d3748;
        }

        .order-item-quantity {
            color: #718096;
            font-size: 0.875rem;
        }

        .order-item-price {
            font-weight: 600;
            color: #667eea;
        }

        .order-total {
            background: #f8fafc;
            padding: 1.5rem;
            border-top: 2px solid #e2e8f0;
        }

        .order-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .order-total-row.total {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .btn-place-order {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 1rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-place-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-place-order:disabled {
            background: #a0aec0;
            transform: none;
            box-shadow: none;
            cursor: not-allowed;
        }

        .security-badges {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
        }

        .security-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #718096;
            font-size: 0.875rem;
        }

        .security-badge i {
            color: #48bb78;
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

        .back-to-cart {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
            transition: color 0.3s ease;
        }

        .back-to-cart:hover {
            color: #5a67d8;
        }

        @media (max-width: 768px) {
            .checkout-header {
                padding: 40px 0 30px;
            }

            .checkout-form-section,
            .checkout-summary-section {
                padding: 30px 20px;
            }

            .checkout-form-section {
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
            }

            .security-badges {
                flex-direction: column;
                gap: 1rem;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .checkout-container {
            animation: fadeInUp 0.6s ease-out;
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
                        <a class="nav-link" href="/cart">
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

    <section class="checkout-header">
        <div class="container">
            <div class="checkout-header-content text-center">
                <h1 class="mb-3">Secure Checkout</h1>
                <p class="mb-0 fs-5 opacity-90">Complete your purchase with confidence</p>
            </div>
        </div>
    </section>

    <section class="checkout-progress">
        <div class="container">
            <div class="row">
                <div class="col-4">
                    <div class="progress-step">
                        <div class="step-circle completed">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="step-label">Cart</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="progress-step">
                        <div class="step-circle active">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="step-label">Checkout</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="progress-step">
                        <div class="step-circle">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="step-label">Confirmation</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container mb-5">
        <div class="checkout-container">
            <div class="row g-0">
                <div class="col-lg-8">
                    <div class="checkout-form-section">
                        <a href="/cart" class="back-to-cart">
                            <i class="fas fa-arrow-left"></i>
                            Back to Cart
                        </a>

                        <h2 class="mb-4">Shipping Information</h2>

                        <form action="/checkout" method="POST" id="checkoutForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name" class="form-label">
                                            <i class="fas fa-user me-2"></i>Full Name *
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                        <div class="invalid-feedback">
                                            Please provide your full name.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope me-2"></i>Email Address *
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid email address.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone me-2"></i>Phone Number *
                                        </label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                        <div class="invalid-feedback">
                                            Please provide your phone number.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="address" class="form-label">
                                            <i class="fas fa-map-marker-alt me-2"></i>Shipping Address *
                                        </label>
                                        <textarea class="form-control" id="address" name="address" rows="3" required placeholder="Enter your complete shipping address"></textarea>
                                        <div class="invalid-feedback">
                                            Please provide your shipping address.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="security-badges">
                                <div class="security-badge">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Secure Checkout</span>
                                </div>
                                <div class="security-badge">
                                    <i class="fas fa-lock"></i>
                                    <span>SSL Encrypted</span>
                                </div>
                                <div class="security-badge">
                                    <i class="fas fa-truck"></i>
                                    <span>Fast Delivery</span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="checkout-summary-section">
                        <div class="order-summary-card">
                            <div class="order-summary-header">
                                <h3 class="mb-0">
                                    <i class="fas fa-shopping-bag me-2"></i>
                                    Order Summary
                                </h3>
                            </div>

                            <div class="order-items">
                                @php $total = 0; @endphp
                                @foreach($cart as $id => $item)
                                <div class="order-item">
                                    <div>
                                        <div class="order-item-name">{{ $item['name'] }}</div>
                                        <div class="order-item-quantity">Qty: {{ $item['quantity'] }}</div>
                                    </div>
                                    <div class="order-item-price">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                                </div>
                                @php $total += $item['price'] * $item['quantity']; @endphp
                                @endforeach
                            </div>

                            <div class="order-total">
                                <div class="order-total-row">
                                    <span>Subtotal</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="order-total-row">
                                    <span>Shipping</span>
                                    <span class="text-success">Free</span>
                                </div>
                                <div class="order-total-row">
                                    <span>Tax</span>
                                    <span>$0.00</span>
                                </div>
                                <div class="order-total-row total">
                                    <span>Total</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                            </div>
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
                        <button type="submit" form="checkoutForm" class="btn btn-place-order mt-4">
                            <i class="fas fa-credit-card me-2"></i>
                            Place Order - ${{ number_format($total, 2) }}
                        </button>
                        @else
                        <button type="button" class="btn btn-place-order mt-4" disabled style="background: #a0aec0;">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Items Unavailable
                        </button>
                        @endif

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Your payment information is secure
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('checkoutForm');
            const inputs = form.querySelectorAll('input, textarea');

            // Real-time validation
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });

                input.addEventListener('input', function() {
                    if (this.classList.contains('is-invalid')) {
                        validateField(this);
                    }
                });
            });

            function validateField(field) {
                const value = field.value.trim();
                let isValid = true;
                let message = '';

                switch(field.name) {
                    case 'name':
                        if (!value) {
                            isValid = false;
                            message = 'Please provide your full name.';
                        } else if (value.length < 2) {
                            isValid = false;
                            message = 'Name must be at least 2 characters long.';
                        }
                        break;
                    case 'email':
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!value) {
                            isValid = false;
                            message = 'Please provide your email address.';
                        } else if (!emailRegex.test(value)) {
                            isValid = false;
                            message = 'Please provide a valid email address.';
                        }
                        break;
                    case 'phone':
                        if (!value) {
                            isValid = false;
                            message = 'Please provide your phone number.';
                        } else if (value.length < 10) {
                            isValid = false;
                            message = 'Please provide a valid phone number.';
                        }
                        break;
                    case 'address':
                        if (!value) {
                            isValid = false;
                            message = 'Please provide your shipping address.';
                        } else if (value.length < 10) {
                            isValid = false;
                            message = 'Please provide a complete shipping address.';
                        }
                        break;
                }

                field.classList.toggle('is-invalid', !isValid);
                const feedback = field.parentNode.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.textContent = message;
                }

                return isValid;
            }

            // Form submission validation
            form.addEventListener('submit', function(e) {
                let isFormValid = true;

                inputs.forEach(input => {
                    if (!validateField(input)) {
                        isFormValid = false;
                    }
                });

                if (!isFormValid) {
                    e.preventDefault();
                    // Scroll to first invalid field
                    const firstInvalid = form.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstInvalid.focus();
                    }
                }
            });
        });
    </script>
</body>
</html>