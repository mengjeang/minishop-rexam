<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        // Clean up cart: remove products that no longer exist in database
        foreach ($cart as $id => $item) {
            if (!Product::where('product_id', $id)->exists()) {
                unset($cart[$id]);
            }
        }

        // Update session if cart was cleaned
        if (session()->get('cart') !== $cart) {
            session()->put('cart', $cart);
        }

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        $quantity = $request->quantity ?? 1;

        // Check if product is in stock
        if ($product->stock <= 0) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This product is out of stock.'
                ]);
            }
            return back()->with('error', 'This product is out of stock.');
        }

        // Check current cart quantity + requested quantity doesn't exceed stock
        $currentQuantity = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
        if ($currentQuantity + $quantity > $product->stock) {
            $available = $product->stock - $currentQuantity;
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => "Only {$available} more items available in stock."
                ]);
            }
            return back()->with('error', "Only {$available} more items available in stock.");
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->image
            ];
        }

        session()->put('cart', $cart);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully!',
                'cart_count' => count($cart),
                'product_name' => $product->name
            ]);
        }

        return redirect('/cart');
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart');

        // Validate stock for each quantity update
        foreach ($request->quantity as $id => $qty) {
            if (!isset($cart[$id])) {
                continue; // Skip if item not in cart
            }

            $product = Product::find($id);
            if (!$product) {
                return back()->with('error', 'One or more products in your cart are no longer available.');
            }

            if ($qty > $product->stock) {
                return back()->with('error', "Insufficient stock for {$product->name}. Available: {$product->stock}");
            }

            $cart[$id]['quantity'] = $qty;
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Cart updated successfully!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        // Check if item exists in cart before removing
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            return back()->with('success', 'Product removed from cart successfully!');
        }

        return back()->with('error', 'Product not found in cart.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'All products have been removed from your cart!');
    }
}
