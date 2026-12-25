<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $items = $this->buildCartItems($cart);
        $total = collect($items)->sum(fn ($item) => $item['subtotal']);

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = session()->get('cart', []);
        $id = (string) $product->id;
        $currentQuantity = (int) ($cart[$id]['quantity'] ?? 0);

        $cart[$id] = [
            'quantity' => min(99, $currentQuantity + (int) $validated['quantity']),
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product added to your cart.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = session()->get('cart', []);
        $id = (string) $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = (int) $validated['quantity'];
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Cart quantity updated.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);
        unset($cart[(string) $product->id]);

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product removed from your cart.');
    }

    private function buildCartItems(array $cart): array
    {
        if (empty($cart)) {
            return [];
        }

        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy(fn ($product) => (string) $product->id);

        $items = [];

        foreach ($cart as $id => $cartData) {
            $product = $products->get((string) $id);

            // Ignore products that may have been deleted since they entered the cart.
            if (!$product) {
                continue;
            }

            $quantity = max(1, (int) ($cartData['quantity'] ?? 1));
            $price = (float) $product->price;

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $price * $quantity,
            ];
        }

        return $items;
    }
}
