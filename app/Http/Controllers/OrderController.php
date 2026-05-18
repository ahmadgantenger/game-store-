<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Game;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display customer's orders
     */
    public function index()
    {
        $orders = auth()->user()->orders()->latest()->paginate(10);
        return view('customer.orders.index', compact('orders'));
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        // Ensure user can only view their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('orderItems.game');
        return view('customer.orders.show', compact('order'));
    }

    /**
     * Checkout from cart
     */
    public function checkout()
    {
        $cartItems = auth()->user()->cartItems()->with('game')->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang kosong');
        }

        // Calculate total and validate stock
        $totalPrice = 0;
        $items = [];

        foreach ($cartItems as $cartItem) {
            if ($cartItem->game->stock < $cartItem->quantity) {
                return back()->with('error', 'Stok ' . $cartItem->game->name . ' tidak mencukupi');
            }
            $price = $cartItem->game->price * $cartItem->quantity;
            $totalPrice += $price;
            $items[] = [
                'game' => $cartItem->game,
                'quantity' => $cartItem->quantity,
                'subtotal' => $price
            ];
        }

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $totalPrice,
            'status' => 'completed'
        ]);

        // Create order items and reduce stock
        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'game_id' => $cartItem->game_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->game->price
            ]);

            // Reduce game stock
            $cartItem->game->decrement('stock', $cartItem->quantity);
        }

        // Clear cart
        auth()->user()->cartItems()->delete();

        return redirect()->route('orders.show', $order)->with('success', 'Pembelian berhasil. Terima kasih!');
    }

    /**
     * Admin view all orders
     */
    public function adminIndex()
    {
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Admin view order details
     */
    public function adminShow(Order $order)
    {
        $order->load('orderItems.game', 'user');
        return view('admin.orders.show', compact('order'));
    }
}
