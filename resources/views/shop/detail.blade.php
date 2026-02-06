<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniShop - {{ $product->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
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
        .product-image {
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            overflow: hidden;
        }
        .product-image img {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease;
        }
        .product-image:hover img {
            transform: scale(1.05);
        }
        .product-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1rem;
        }
        .product-price {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 1rem;
        }
        .stock-info {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            background: #f0fff4;
            color: #38a169;
            border-radius: 20px;
            font-weight: 500;
        }
        .quantity-selector {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
        }
        .quantity-btn {
            width: 40px;
            height: 40px;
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
            width: 80px;
            text-align: center;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin: 0 1rem;
            padding: 0.5rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .product-description {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #4a5568;
            margin-bottom: 2rem;
        }
        .features-section {
            background: #f8fafc;
            padding: 3rem 0;
            margin-top: 3rem;
        }
        .feature-item {
            text-align: center;
            padding: 1rem;
        }
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
        }
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        .toast {
            background: white;
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            margin-bottom: 10px;
        }
        .toast.success {
            border-left: 4px solid #48bb78;
        }
        .toast-header {
            background: #f7fafc;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 8px 8px 0 0;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
        @media (max-width: 768px) {
            .product-title {
                font-size: 2rem;
            }
            .product-image {
                margin-bottom: 2rem;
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

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-6">
                <div class="product-image">
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                    <div class="d-flex align-items-center justify-content-center bg-light" style="height: 400px;">
                        <i class="fas fa-image fa-4x text-muted"></i>
                    </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <h1 class="product-title">{{ $product->name }}</h1>
                <div class="product-price">${{ number_format($product->price, 2) }}</div>
                <div class="stock-info mb-3">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ $product->stock }} in stock
                </div>
                <div class="product-description">
                    {{ $product->description }}
                </div>

                <form id="addToCartForm" action="/cart/add/{{ $product->product_id }}" method="POST">
                    @csrf
                    <div class="quantity-selector">
                        <label class="me-3 fw-semibold">Quantity:</label>
                        <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" class="quantity-input" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                        <button type="button" class="quantity-btn" onclick="changeQuantity(1)">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </div>

    <section class="features-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h6>Free Shipping</h6>
                        <p class="text-muted small">Free delivery on all orders</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h6>Secure Payment</h6>
                        <p class="text-muted small">100% secure transactions</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-undo"></i>
                        </div>
                        <h6>Easy Returns</h6>
                        <p class="text-muted small">30-day return policy</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h6>24/7 Support</h6>
                        <p class="text-muted small">Always here to help</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Toast Container -->
    <div class="toast-container"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function changeQuantity(delta) {
            const input = document.getElementById('quantity');
            const currentValue = parseInt(input.value);
            const maxValue = parseInt(input.max);
            const newValue = Math.max(1, Math.min(maxValue, currentValue + delta));
            input.value = newValue;
        }

        // AJAX Add to Cart functionality
        document.getElementById('addToCartForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const productId = this.action.split('/').pop();
            const submitButton = this.querySelector('button[type="submit"]');

            // Disable button and show loading state
            submitButton.disabled = true;
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';

            fetch(`/cart/add/${productId}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count
                    updateCartCount(data.cart_count);

                    // Show success toast
                    showToast('success', 'Product Added!', `${data.product_name} has been added to your cart.`);

                    // Add bounce animation to cart icon
                    const cartIcon = document.querySelector('.cart-badge i');
                    cartIcon.style.animation = 'bounce 0.6s ease';
                    setTimeout(() => {
                        cartIcon.style.animation = '';
                    }, 600);
                } else {
                    showToast('error', 'Error', 'Failed to add product to cart.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'Error', 'Something went wrong. Please try again.');
            })
            .finally(() => {
                // Re-enable button and restore text
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            });
        });

        function updateCartCount(count) {
            let cartCountElement = document.querySelector('.cart-count');
            if (count > 0) {
                if (!cartCountElement) {
                    const cartBadge = document.querySelector('.cart-badge');
                    cartCountElement = document.createElement('span');
                    cartCountElement.className = 'cart-count';
                    cartBadge.appendChild(cartCountElement);
                }
                cartCountElement.textContent = count;
            } else if (cartCountElement) {
                cartCountElement.remove();
            }
        }

        function showToast(type, title, message) {
            const toastContainer = document.querySelector('.toast-container') || createToastContainer();

            const toastElement = document.createElement('div');
            toastElement.className = `toast ${type} fade show`;
            toastElement.setAttribute('role', 'alert');
            toastElement.innerHTML = `
                <div class="toast-header">
                    <i class="fas ${type === 'success' ? 'fa-check-circle text-success' : 'fa-exclamation-triangle text-danger'} me-2"></i>
                    <strong class="me-auto">${title}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            `;

            toastContainer.appendChild(toastElement);

            // Auto remove after 5 seconds
            setTimeout(() => {
                toastElement.classList.remove('show');
                setTimeout(() => {
                    toastElement.remove();
                }, 300);
            }, 5000);

            // Initialize Bootstrap toast
            const toast = new bootstrap.Toast(toastElement);
            toast.show();
        }

        function createToastContainer() {
            const container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
            return container;
        }
    </script>
</body>
</html>