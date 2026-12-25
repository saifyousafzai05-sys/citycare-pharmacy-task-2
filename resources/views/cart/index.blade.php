@extends('layouts.app')

@section('title', 'Your Cart | CityCare Pharmacy')

@section('content')
<section class="container page-section cart-section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">YOUR SHOPPING BAG</span>
            <h1>Your cart</h1>
            <p class="muted">Review your items before continuing.</p>
        </div>
        <a class="text-link" href="{{ route('store.index') }}">Continue shopping</a>
    </div>

    @if (count($items))
        <div class="cart-layout">
            <div class="cart-items">
                @foreach ($items as $item)
                    @php($product = $item['product'])
                    <article class="cart-item">
                        <div class="cart-thumb">
                            @if ($product->image)
                                <img src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                            @else
                                <span>+</span>
                            @endif
                        </div>
                        <div class="cart-product">
                            <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
                            <p>Rs. {{ number_format($item['price'], 2) }} each</p>
                            <form class="quantity-form" method="POST" action="{{ route('cart.update', $product) }}">
                                @csrf
                                @method('PATCH')
                                <label for="qty-{{ $product->id }}">Qty</label>
                                <input id="qty-{{ $product->id }}" type="number" name="quantity" min="1" max="99" value="{{ $item['quantity'] }}">
                                <button class="small-button" type="submit">Update</button>
                            </form>
                        </div>
                        <div class="cart-item-end">
                            <strong>Rs. {{ number_format($item['subtotal'], 2) }}</strong>
                            <form method="POST" action="{{ route('cart.remove', $product) }}">
                                @csrf
                                @method('DELETE')
                                <button class="remove-link" type="submit">Remove</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <aside class="cart-summary">
                <h2>Order summary</h2>
                <div class="summary-row"><span>Items</span><span>{{ collect($items)->sum('quantity') }}</span></div>
                <div class="summary-row total-row"><strong>Total</strong><strong>Rs. {{ number_format($total, 2) }}</strong></div>
                <p>Payment is not collected online. This cart is for a pharmacy pickup request demonstration.</p>
                <a class="button button-primary button-full" href="{{ route('store.index') }}">Continue shopping</a>
            </aside>
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">＋</div>
            <h2>Your cart is empty</h2>
            <p>You have not added any products yet.</p>
            <a class="button button-primary" href="{{ route('store.index') }}">Browse products</a>
        </div>
    @endif
</section>
@endsection
