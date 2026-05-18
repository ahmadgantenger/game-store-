<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Game;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the cart
     */
    public function index()
    {
        $cartItems = auth()->user()->cartItems()->with('game')->get();
        $total = $cartItems->sum(function ($item) {
            return $item->game->price * $item->quantity;
        });
        return view('customer.cart.index', compact('cartItems', 'total'));
    }

    /**
     * Add item to cart
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $game = Game::findOrFail($validated['game_id']);

        // Check stock
        if ($game->stock < $validated['quantity']) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        // Check if already in cart
        $cartItem = Cart::where('user_id', auth()->id())
            ->where('game_id', $validated['game_id'])
            ->first();

        if ($cartItem) {
            $cartItem->update([
                'quantity' => $cartItem->quantity + $validated['quantity']
            ]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'game_id' => $validated['game_id'],
                'quantity' => $validated['quantity']
            ]);
        }

        return back()->with('success', 'Game ditambahkan ke keranjang');
    }

    /**
     * Update cart item
     */
    public function update(Request $request, Cart $cart)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($cart->game->stock < $validated['quantity']) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        $cart->update($validated);
        return back()->with('success', 'Keranjang berhasil diperbarui');
    }

    /**
     * Remove from cart
     */
    public function destroy(Cart $cart)
    {
        $cart->delete();
        return back()->with('success', 'Item dihapus dari keranjang');
    }
}
