<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CityCare Pharmacy')</title>
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('store.index') }}">
                <span class="brand-mark">+</span>
                <span>CityCare <small>PHARMACY</small></span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="{{ route('store.index') }}">Shop</a>
                <a class="cart-link" href="{{ route('cart.index') }}">
                    Cart <span class="cart-count">{{ collect(session('cart', []))->sum('quantity') }}</span>
                </a>
            </nav>
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="container flash-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="container flash-error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                <strong>CityCare Pharmacy</strong>
                <p>Everyday essentials, made easier.</p>
            </div>
            <span>Sample store for demonstration purposes.</span>
        </div>
    </footer>
</body>
</html>
