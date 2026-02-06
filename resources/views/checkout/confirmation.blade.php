<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniShop - Order Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            background-color: #f8fafc;
        }

        .confirmation-header {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            padding: 80px 0 60px;
            position: relative;
            overflow: hidden;
        }

        .confirmation-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="success-grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23success-grain)"/></svg>');
            opacity: 0.1;
        }

        .confirmation-header-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 2.5rem;
            backdrop-filter: blur(10px);
        }

        .confirmation-progress {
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

        .step-circle.completed {
            background: #48bb78;
            color: white;
        }

        .confirmation-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-top: -30px;
            position: relative;
            z-index: 10;
        }

        .order-details-section {
            padding: 40px;
        }

        .order-success-card {
            background: linear-gradient(135deg, #f0fff4 0%, #c6f6d5 100%);
            border: 1px solid #9ae6b4;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .order-success-card .success-icon {
            width: 60px;
            height: 60px;
            background: #48bb78;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
        }

        .order-id {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .order-date {
            color: #718096;
            margin-bottom: 1rem;
        }

        .order-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .detail-card {
            background: #f8fafc;
            border-radius: 8px;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
        }

        .detail-card h5 {
            color: #2d3748;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            color: #718096;
        }

        .detail-value {
            font-weight: 500;
            color: #2d3748;
        }

        .order-items-summary {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }

        .order-items-header {
            background: #f8fafc;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            color: #2d3748;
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

        .order-item-details {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .order-item-info h6 {
            margin: 0;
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

        .order-total-summary {
            background: #f8fafc;
            padding: 1.5rem;
            border-top: 2px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-total-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .btn-continue-shopping {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-continue-shopping:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-print-order {
            background: white;
            border: 2px solid #667eea;
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            color: #667eea;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-print-order:hover {
            background: #667eea;
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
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

        @media (max-width: 768px) {
            .confirmation-header {
                padding: 60px 0 40px;
            }

            .order-details-section {
                padding: 30px 20px;
            }

            .order-details-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-continue-shopping,
            .btn-print-order {
                text-align: center;
                justify-content: center;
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

        .confirmation-container {
            animation: fadeInUp 0.6s ease-out;
        }

        @media print {
            .navbar,
            .confirmation-header,
            .confirmation-progress,
            .action-buttons {
                display: none !important;
            }

            .confirmation-container {
                box-shadow: none;
                margin-top: 0;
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

    <section class="confirmation-header">
        <div class="container">
            <div class="confirmation-header-content">
                <div class="success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h1 class="mb-3">Order Confirmed!</h1>
                <p class="mb-0 fs-5 opacity-90">Thank you for your purchase. Your order has been successfully placed.</p>
            </div>
        </div>
    </section>

    <section class="confirmation-progress">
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
                        <div class="step-circle completed">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="step-label">Checkout</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="progress-step">
                        <div class="step-circle completed">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="step-label">Confirmation</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container mb-5">
        <div class="confirmation-container">
            <div class="order-details-section">
                <div class="order-success-card">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="order-id">Order #{{ $order->order_id }}</div>
                    <div class="order-date">Placed on {{ $order->created_at->format('F j, Y \a\t g:i A') }}</div>
                    <p class="mb-0">We've sent a confirmation email to <strong>{{ $order->customer_email }}</strong></p>
                </div>

                <div class="order-details-grid">
                    <div class="detail-card">
                        <h5>
                            <i class="fas fa-user text-primary"></i>
                            Customer Information
                        </h5>
                        <div class="detail-item">
                            <span class="detail-label">Name:</span>
                            <span class="detail-value">{{ $order->customer_name }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value">{{ $order->customer_email }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Phone:</span>
                            <span class="detail-value">{{ $order->customer_phone }}</span>
                        </div>
                    </div>

                    <div class="detail-card">
                        <h5>
                            <i class="fas fa-truck text-primary"></i>
                            Shipping Address
                        </h5>
                        <div class="detail-value">{{ nl2br($order->shipping_address) }}</div>
                    </div>
                </div>

                <div class="order-items-summary">
                    <div class="order-items-header">
                        <i class="fas fa-shopping-bag me-2"></i>
                        Order Items
                    </div>

                    @foreach($order->orderItems as $item)
                    <div class="order-item">
                        <div class="order-item-details">
                            <div class="order-item-info">
                                <h6>{{ $item->product->name }}</h6>
                                <div class="order-item-quantity">Quantity: {{ $item->quantity }}</div>
                            </div>
                        </div>
                        <div class="order-item-price">${{ number_format($item->subtotal, 2) }}</div>
                    </div>
                    @endforeach

                    <div class="order-total-summary">
                        <span class="order-total-label">Order Total:</span>
                        <span class="order-total-amount">${{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>

                <div class="action-buttons">
                    <a href="/shop" class="btn-continue-shopping">
                        <i class="fas fa-arrow-left"></i>
                        Continue Shopping
                    </a>
                    <a href="javascript:window.print()" class="btn-print-order">
                        <i class="fas fa-print"></i>
                        Print Order
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>