@extends('layouts.app')

@section('title', 'Shop Pharmacy Products | CityCare')

@section('content')
<section class="hero">
    <div class="container hero-content">
        <div>
            <span class="eyebrow">YOUR HEALTH, OUR PRIORITY</span>
            <h1>Everyday care.<br><span>Right at your fingertips.</span></h1>
            <p>Browse pharmacy essentials and request convenient in-store pickup.</p>
            <a class="button button-light" href="#shop">Explore products</a>
        </div>
        <div class="hero-symbol" aria-hidden="true">+</div>
    </div>
</section>

<section class="container shop-section" id="shop">
    <div class="section-heading">
        <div>
            <span class="eyebrow">CITYCARE COLLECTION</span>
            <h2>Shop pharmacy products</h2>
            <p class="muted">Find the everyday essentials you need.</p>
        </div>
        <span class="result-count">{{ $products->total() }} products</span>
    </div>

    <form class="filter-bar" method="GET" action="{{ route('store.index') }}">
        <label class="search-box">
            <span class="sr-only">Search products</span>
            <span aria-hidden="true">⌕</span>
            <input type="search" name="search" value="{{ $search }}" placeholder="Search medicines and essentials...">
        </label>
        <label class="category-select">
            <span class="sr-only">Filter by category</span>
            <select name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>
        <button class="button button-primary" type="submit">Apply filters</button>
        @if ($search || $categoryId)
            <a class="clear-link" href="{{ route('store.index') }}">Clear</a>
        @endif
    </form>

    @if ($products->count())
        <div class="product-grid">
            @foreach ($products as $product)
                <article class="product-card">
                    <a class="product-image" href="{{ route('products.show', $product) }}">
                        @if ($product->image)
                            <img src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                        @else
                            <span class="image-placeholder">+</span>
                        @endif
                        @if ($product->category)
                            <span class="product-tag">{{ $product->category->name }}</span>
                        @endif
                    </a>
                    <div class="product-info">
                        <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
                        <p>{{ \Illuminate\Support\Str::limit($product->description, 78) }}</p>
                        <div class="product-bottom">
                            <strong>Rs. {{ number_format((float) $product->price, 2) }}</strong>
                            <form method="POST" action="{{ route('cart.add', $product) }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button class="add-button" type="submit" aria-label="Add {{ $product->name }} to cart">+</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination-wrap">{{ $products->links() }}</div>
    @else
        <div class="empty-state">
            <div class="empty-icon">⌕</div>
            <h3>No products found</h3>
            <p>Try another search term or choose a different category.</p>
            <a class="button button-primary" href="{{ route('store.index') }}">View all products</a>
        </div>
    @endif
</section>
@endsection
