<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Your cart is empty. Please add some products before checkout.');
        }

        // Check if all cart items are still available and in stock
        $hasAvailableItems = false;
        foreach ($cart as $id => $item) {
            $product = Product::where('product_id', $id)->first();
            if ($product && $product->stock > 0) {
                $hasAvailableItems = true;
            }
        }

        if (!$hasAvailableItems) {
            return redirect('/cart')->with('error', 'All items in your cart are currently out of stock. Please remove them or check back later.');
        }

        return view('checkout.index', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart');

        if (!$cart || empty($cart)) {
            return redirect('/cart')->with('error', 'Your cart is empty. Please add some products before placing an order.');
        }

        // Validate stock availability
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if (!$product) {
                return redirect('/cart')->with('error', 'One or more products in your cart are no longer available.');
            }
            if ($product->stock < $item['quantity']) {
                return redirect('/cart')->with('error', "Insufficient stock for {$product->name}. Available: {$product->stock}");
            }
        }

        $total = collect($cart)->sum(fn($item) =>
            $item['price'] * $item['quantity']
        );

        $order = Order::create([
            'customer_name' => $request->name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'shipping_address' => $request->address,
            'total_amount' => $total
        ]);

        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->order_id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity']
            ]);

            // Reduce product stock
            $product = Product::find($id);
            $product->decrement('stock', $item['quantity']);
        }

        session()->forget('cart');

        return redirect("/order-confirmation/{$order->order_id}");
    }

    public function confirmation($id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);
        return view('checkout.confirmation', compact('order'));
    }
}
