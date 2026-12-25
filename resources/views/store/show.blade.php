@extends('layouts.app')

@section('title', $product->name.' | CityCare Pharmacy')

@section('content')
<section class="container page-section">
    <div class="breadcrumbs">
        <a href="{{ route('store.index') }}">Shop</a><span>/</span><span>{{ $product->name }}</span>
    </div>

    <div class="detail-layout">
        <div class="detail-image">
            @if ($product->image)
                <img src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
            @else
                <span class="image-placeholder">+</span>
            @endif
        </div>
        <div class="detail-info">
            @if ($product->category)
                <span class="eyebrow">{{ $product->category->name }}</span>
            @endif
            <h1>{{ $product->name }}</h1>
            <div class="detail-price">Rs. {{ number_format((float) $product->price, 2) }}</div>
            <p>{{ $product->description ?: 'Please contact pharmacy staff for more product information.' }}</p>
            <form class="detail-add-form" method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <label for="quantity">Quantity</label>
                <input id="quantity" type="number" name="quantity" min="1" max="99" value="1" required>
                <button class="button button-primary" type="submit">Add to cart</button>
            </form>
            <p class="pickup-note">Pickup request only. This demo does not process online payments.</p>
        </div>
    </div>

    @if ($relatedProducts->count())
        <div class="related-heading"><h2>You may also like</h2></div>
        <div class="product-grid related-grid">
            @foreach ($relatedProducts as $related)
                <article class="product-card">
                    <a class="product-image" href="{{ route('products.show', $related) }}">
                        @if ($related->image)
                            <img src="{{ \Illuminate\Support\Str::startsWith($related->image, ['http://', 'https://']) ? $related->image : asset('storage/'.$related->image) }}" alt="{{ $related->name }}">
                        @else
                            <span class="image-placeholder">+</span>
                        @endif
                    </a>
                    <div class="product-info">
                        <h3><a href="{{ route('products.show', $related) }}">{{ $related->name }}</a></h3>
                        <div class="product-bottom"><strong>Rs. {{ number_format((float) $related->price, 2) }}</strong></div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
