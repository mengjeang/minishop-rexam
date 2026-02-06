<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniShop - Premium Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --dark-gradient: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
            --shadow-light: 0 2px 15px rgba(0,0,0,0.08);
            --shadow-medium: 0 8px 30px rgba(0,0,0,0.15);
            --shadow-heavy: 0 20px 60px rgba(0,0,0,0.2);
            --transition-fast: all 0.2s ease;
            --transition-normal: all 0.3s ease;
            --transition-slow: all 0.5s ease;
        }

        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Loading Animation */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 1;
            visibility: visible;
            transition: var(--transition-slow);
        }

        .loading-overlay.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Hero Section with Parallax */
        .hero {
            background: var(--primary-gradient);
            color: white;
            padding: 120px 0;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.1;
            animation: float 20s ease-in-out infinite;
        }

        .hero-bg-shape {
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 15s ease-in-out infinite reverse;
        }

        .hero-bg-shape:nth-child(1) {
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .hero-bg-shape:nth-child(2) {
            top: 60%;
            right: 10%;
            animation-delay: 5s;
        }

        .hero-bg-shape:nth-child(3) {
            bottom: 20%;
            left: 20%;
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            opacity: 0;
            transform: translateY(30px);
            animation: slideUp 1s ease-out 0.5s forwards;
        }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            background: linear-gradient(45deg, #ffffff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            max-width: 600px;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-animated {
            position: relative;
            overflow: hidden;
            transform: translateY(0);
            transition: var(--transition-normal);
        }

        .btn-animated::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-animated:hover::before {
            left: 100%;
        }

        .btn-animated:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        /* Search Section */
        .search-section {
            background: white;
            padding: 40px 0;
            box-shadow: var(--shadow-light);
            position: relative;
            z-index: 10;
        }

        .search-box {
            max-width: 700px;
            margin: 0 auto;
            position: relative;
        }

        .search-input-wrapper {
            position: relative;
            overflow: visible;
            border-radius: 60px;
            box-shadow: var(--shadow-medium);
            background: #ffffff;
            padding: 6px;
        }

        .search-input {
            border: 1px solid #e6eef8;
            padding: 0.8rem 3.5rem 0.8rem 1.25rem;
            font-size: 1.05rem;
            width: 100%;
            border-radius: 50px;
            transition: var(--transition-normal);
            background: #ffffff;
            color: #111827;
            box-shadow: none;
        }

        .search-input::placeholder {
            color: #9ca3af;
            opacity: 1;
        }

        .search-input:focus {
            outline: none;
            box-shadow: 0 6px 18px rgba(102,126,234,0.12);
            transform: translateY(-1px);
        }

        .search-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary-gradient);
            border: none;
            border-radius: 999px;
            padding: 0.55rem 1rem;
            color: white;
            font-weight: 600;
            transition: var(--transition-normal);
            box-shadow: 0 6px 16px rgba(102,126,234,0.12);
        }

        .clear-search-btn {
            position: absolute;
            right: 58px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 2;
            border-radius: 999px;
            padding: 0.45rem 0.6rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #475569;
        }

        .search-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        /* Product Cards */
        .product-card {
            background: white;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: var(--transition-normal);
            height: 100%;
            position: relative;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .product-card:nth-child(odd) {
            animation-delay: 0.1s;
        }

        .product-card:nth-child(even) {
            animation-delay: 0.2s;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-heavy);
        }

        .product-card .card-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 250px;
        }

        .product-card .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition-slow);
        }

        .product-card:hover .card-img-top {
            transform: scale(1.1);
        }

        .product-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(102, 126, 234, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: var(--transition-normal);
        }

        .product-card:hover .product-overlay {
            opacity: 1;
        }

        .product-overlay .btn {
            transform: translateY(20px);
            transition: var(--transition-normal);
        }

        .product-card:hover .product-overlay .btn {
            transform: translateY(0);
        }

        .product-card .card-body {
            padding: 1.5rem;
        }

        .product-card .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2d3748;
            transition: var(--transition-fast);
        }

        .product-card:hover .card-title {
            color: #667eea;
        }

        .product-card .card-text {
            color: #718096;
            font-size: 0.95rem;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .product-stock {
            font-size: 0.85rem;
            color: #48bb78;
            font-weight: 500;
        }

        .product-stock.low {
            color: #ed8936;
        }

        .product-stock.out {
            color: #e53e3e;
        }

        /* Buttons */
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: var(--transition-normal);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-outline-primary {
            border: 2px solid #667eea;
            color: #667eea;
            border-radius: 12px;
            transition: var(--transition-normal);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary-gradient);
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.1);
            transition: var(--transition-normal);
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: var(--shadow-medium);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            transition: var(--transition-fast);
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-brand i {
            color: #667eea;
            transition: var(--transition-fast);
        }

        .navbar-brand:hover i {
            transform: rotate(360deg);
        }

        .cart-badge {
            position: relative;
            transition: var(--transition-fast);
        }

        .cart-badge:hover {
            transform: scale(1.1);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--secondary-gradient);
            color: white;
            border-radius: 50%;
            padding: 3px 7px;
            font-size: 0.75rem;
            font-weight: 600;
            min-width: 20px;
            text-align: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        /* Section Titles */
        .section-title {
            text-align: center;
            margin-bottom: 4rem;
            position: relative;
        }

        .section-title h2 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            opacity: 0;
            transform: translateY(20px);
            animation: slideUp 0.8s ease-out 0.3s forwards;
        }

        .section-title p {
            font-size: 1.2rem;
            color: #718096;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0;
            transform: translateY(20px);
            animation: slideUp 0.8s ease-out 0.5s forwards;
        }

        /* About Section */
        .about-section {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .about-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(102,126,234,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            transition: var(--transition-normal);
            text-align: center;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary-gradient);
            transform: scaleX(0);
            transition: var(--transition-normal);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
            transition: var(--transition-normal);
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(360deg);
        }

        /* Footer */
        .footer {
            background: var(--dark-gradient);
            color: white;
            padding: 60px 0 30px;
            margin-top: 80px;
            position: relative;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary-gradient);
        }

        .footer h5 {
            color: #e2e8f0;
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .footer a {
            color: #a0aec0;
            text-decoration: none;
            transition: var(--transition-fast);
        }

        .footer a:hover {
            color: #667eea;
            transform: translateX(5px);
        }

        .footer .social-icons a {
            font-size: 1.25rem;
            margin-right: 1rem;
            color: #a0aec0;
            transition: var(--transition-normal);
        }

        .footer .social-icons a:hover {
            color: #667eea;
            transform: translateY(-3px);
        }

        /* Toast Notifications */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        .toast {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: var(--shadow-heavy);
            margin-bottom: 10px;
            border-left: 4px solid #667eea;
        }

        .toast.success {
            border-left-color: #48bb78;
        }

        .toast.error {
            border-left-color: #e53e3e;
        }

        /* Scroll to Top Button */
        .scroll-top-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition-normal);
            z-index: 1000;
            box-shadow: var(--shadow-medium);
        }

        .scroll-top-btn:hover {
            transform: translateY(-3px) scale(1.1);
            box-shadow: var(--shadow-heavy);
        }

        .scroll-top-btn.show {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top-btn:active {
            transform: translateY(-1px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero {
                padding: 80px 0;
                min-height: auto;
            }

            .hero h1 {
                font-size: 2.8rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .section-title h2 {
                font-size: 2.2rem;
            }

            .product-card .card-img-wrapper {
                height: 200px;
            }

            .scroll-top-btn {
                bottom: 20px;
                right: 20px;
                width: 50px;
                height: 50px;
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2.2rem;
            }

            .search-input {
                font-size: 1rem;
                padding: 0.75rem 1.5rem;
            }

            .search-btn {
                padding: 0 1.5rem;
            }
        }

        /* Animation Classes */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: var(--transition-slow);
        }

        .animate-on-scroll.animate {
            opacity: 1;
            transform: translateY(0);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #5a67d8;
        }
    </style>
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="navbar">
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
                        <a class="nav-link active" href="/shop">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#products">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg-shape"></div>
        <div class="hero-bg-shape"></div>
        <div class="hero-bg-shape"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="hero-content">
                        <h1>Discover Premium Products</h1>
                        <p>Shop the latest collection of high-quality products at unbeatable prices. Find everything you need in one place with our enhanced shopping experience.</p>
                        <div class="hero-buttons">
                            <a href="#products" class="btn btn-light btn-lg btn-animated me-3">
                                <i class="fas fa-arrow-down me-2"></i>Shop Now
                            </a>
                            <a href="#about" class="btn btn-outline-light btn-lg btn-animated">
                                <i class="fas fa-info-circle me-2"></i>Learn More
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <i class="fas fa-shopping-basket fa-8x text-white opacity-20 animate-on-scroll"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <div class="container">
            <div class="search-box">
                <form action="/shop" method="GET" id="searchForm" autocomplete="off">
                    <div class="search-input-wrapper">
                        <input type="text" name="search" class="search-input" placeholder="Search products by name, ID, or description..." value="{{ request('search') }}" aria-label="Search for products">
                        <button class="search-btn" type="submit" aria-label="Search">
                            <i class="fas fa-search"></i>
                        </button>
                        @if(request('search'))
                        <a href="/shop" class="btn btn-outline-secondary clear-search-btn" title="Clear search" aria-label="Clear search">
                            <i class="fas fa-times"></i>
                        </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!-- Search UX uses native placeholder for clarity -->

    <!-- Products Section -->
    <section class="py-5" id="products">
        <div class="container">
            <div class="section-title">
                @if(request('search'))
                    <h2>Search Results</h2>
                    <p>Found {{ $products->count() }} product{{ $products->count() !== 1 ? 's' : '' }} for "{{ request('search') }}"</p>
                @else
                    <h2>Featured Products</h2>
                    <p>Explore our carefully curated selection of premium products</p>
                @endif
            </div>
            <div class="row g-4">
                @foreach($products as $product)
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card product-card h-100">
                        <div class="card-img-wrapper">
                            @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                            @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                            @endif
                            <div class="product-overlay">
                                <a href="/product/{{ $product->product_id }}" class="btn btn-light me-2">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($product->stock > 0)
                                <form action="/cart/add/{{ $product->product_id }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-primary add-to-cart-btn">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">{{ Str::limit($product->description, 80) }}</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="product-price">
                                        ${{ number_format($product->price, 2) }}
                                    </span>
                                    <small class="product-stock {{ $product->stock <= 5 ? ($product->stock == 0 ? 'out' : 'low') : '' }}">
                                        @if($product->stock == 0)
                                            Out of stock
                                        @elseif($product->stock <= 5)
                                            Only {{ $product->stock }} left
                                        @else
                                            In stock
                                        @endif
                                    </small>
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="/product/{{ $product->product_id }}" class="btn btn-outline-primary">
                                        <i class="fas fa-eye me-2"></i>View Details
                                    </a>
                                    @if($product->stock > 0)
                                    <form action="/cart/add/{{ $product->product_id }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-primary w-100 add-to-cart-btn">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                    </form>
                                    @else
                                    <button type="button" class="btn btn-secondary w-100" disabled>
                                        <i class="fas fa-times-circle me-2"></i>Out of Stock
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @if($products->isEmpty() && request('search'))
                <div class="col-12 text-center py-5">
                    <i class="fas fa-search fa-5x text-muted mb-4 animate-on-scroll"></i>
                    <h4 class="text-muted">No products found</h4>
                    <p class="text-muted">We couldn't find any products matching "{{ request('search') }}". Try a different search term.</p>
                    <a href="/shop" class="btn btn-primary btn-animated">
                        <i class="fas fa-arrow-left me-2"></i>View All Products
                    </a>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h3 class="mb-4 animate-on-scroll">Why Choose MiniShop?</h3>
                    <p class="mb-4 animate-on-scroll">Experience shopping like never before with our premium features and exceptional service.</p>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="feature-card animate-on-scroll">
                                <div class="feature-icon">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                                <h6>Free Shipping</h6>
                                <p class="mb-0 text-muted">Free delivery on all orders over $50</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card animate-on-scroll">
                                <div class="feature-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <h6>Secure Payment</h6>
                                <p class="mb-0 text-muted">100% secure transactions guaranteed</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card animate-on-scroll">
                                <div class="feature-icon">
                                    <i class="fas fa-undo"></i>
                                </div>
                                <h6>Easy Returns</h6>
                                <p class="mb-0 text-muted">30-day hassle-free return policy</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card animate-on-scroll">
                                <div class="feature-icon">
                                    <i class="fas fa-headset"></i>
                                </div>
                                <h6>24/7 Support</h6>
                                <p class="mb-0 text-muted">Always here to help you</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-store fa-10x text-primary opacity-20 animate-on-scroll"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5>MiniShop</h5>
                    <p>Your trusted online destination for quality products. We provide exceptional shopping experiences with premium customer service and cutting-edge technology.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2">
                    <h5>Shop</h5>
                    <ul class="list-unstyled">
                        <li><a href="/shop">All Products</a></li>
                        <li><a href="#products">Categories</a></li>
                        <li><a href="/cart">Cart</a></li>
                        <li><a href="#about">About Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5>Newsletter</h5>
                    <p>Subscribe to get special offers and updates.</p>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Your email">
                        <button class="btn btn-primary" type="button">Subscribe</button>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2026 MiniShop. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="me-3">Privacy Policy</a>
                    <a href="#" class="me-3">Terms of Service</a>
                    <a href="#">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div class="toast-container"></div>

    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn" class="scroll-top-btn" title="Scroll to Top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Loading animation
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.getElementById('loadingOverlay').classList.add('hidden');
            }, 500);
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 80; // Account for fixed navbar
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        // Observe all elements with animate-on-scroll class
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Scroll to Top Button
        const scrollTopBtn = document.getElementById('scrollTopBtn');
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        });

        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Enhanced Add to Cart functionality
        document.addEventListener('DOMContentLoaded', function() {
            const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');

            addToCartButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('form');
                    const formData = new FormData(form);
                    const productId = form.action.split('/').pop();
                    const card = this.closest('.product-card');

                    // Add loading state
                    this.disabled = true;
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

                    // Add shake animation to card
                    card.style.animation = 'shake 0.5s ease-in-out';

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
                            // Update cart count with animation
                            updateCartCount(data.cart_count);

                            // Show success toast
                            showToast('success', 'Product Added!', `${data.product_name} has been added to your cart.`);

                            // Add bounce animation to cart icon
                            const cartIcon = document.querySelector('.cart-badge i');
                            cartIcon.style.animation = 'bounce 0.6s ease';
                            setTimeout(() => {
                                cartIcon.style.animation = '';
                                card.style.animation = '';
                            }, 600);

                            // Add success effect to button
                            this.innerHTML = '<i class="fas fa-check"></i>';
                            this.style.background = 'linear-gradient(135deg, #48bb78 0%, #38a169 100%)';
                            setTimeout(() => {
                                this.innerHTML = originalHTML;
                                this.style.background = '';
                            }, 2000);

                        } else {
                            showToast('error', 'Error', 'Failed to add product to cart.');
                            card.style.animation = '';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('error', 'Error', 'Something went wrong. Please try again.');
                        card.style.animation = '';
                    })
                    .finally(() => {
                        this.disabled = false;
                    });
                });
            });
        });

        // Shake animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                20%, 40%, 60%, 80% { transform: translateX(5px); }
            }
            @keyframes bounce {
                0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
                40% { transform: translateY(-10px); }
                60% { transform: translateY(-5px); }
            }
        `;
        document.head.appendChild(style);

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
                cartCountElement.style.animation = 'pulse 0.5s ease';
                setTimeout(() => {
                    cartCountElement.style.animation = '';
                }, 500);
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

        // Enhanced search functionality
        const searchInput = document.querySelector('.search-input');
        let searchTimeout;

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    if (this.value.length >= 2 || this.value.length === 0) {
                        // Add loading state to search button
                        const searchBtn = document.querySelector('.search-btn');
                        const originalHTML = searchBtn.innerHTML;
                        searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                        searchBtn.disabled = true;

                        document.getElementById('searchForm').submit();
                    }
                }, 800); // Wait 800ms after user stops typing
            });

            // Focus on search input if there's a search query
            if (searchInput.value) {
                searchInput.focus();
                searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
            }
        }

        // Add hover effects to product cards
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>

    <script>
        // Ensure the page always restores to the top on refresh/back navigation
        if ('scrollRestoration' in history) {
            try {
                history.scrollRestoration = 'manual';
            } catch (e) {
                // ignore in older browsers
            }
        }

        // Some browsers restore position from bfcache; force top on pageshow if persisted
        window.addEventListener('pageshow', function(e) {
            if (e.persisted) {
                window.scrollTo(0, 0);
            }
        });

        // Best-effort: scroll to top just before unload so refresh starts at top
        window.addEventListener('beforeunload', function() {
            try { window.scrollTo(0, 0); } catch (e) {}
        });

        // Ensure on normal load we start at top
        window.addEventListener('load', function() {
            setTimeout(function() { window.scrollTo(0, 0); }, 20);
        });
    </script>
</body>
</html>