<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function getCart(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        $sessionId = Session::getId();

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function getItems()
    {
        return $this->getCart()->items()->with('product.images')->get();
    }

    public function add(Product $product, int $quantity = 1): CartItem
    {
        $cart = $this->getCart();

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $newQty = $item->quantity + $quantity;
            $item->update(['quantity' => $newQty]);
        } else {
            $item = $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return $item->load('product.images');
    }

    public function updateQuantity(CartItem $item, int $quantity): CartItem
    {
        if ($quantity < 1) {
            throw new \InvalidArgumentException('Quantity must be at least 1.');
        }

        $item->update(['quantity' => $quantity]);

        return $item->fresh('product.images');
    }

    public function remove(CartItem $item): void
    {
        $item->delete();
    }

    public function clear(): void
    {
        $this->getCart()->items()->delete();
    }

    public function subtotal(): float
    {
        return $this->getItems()->sum(fn(CartItem $item) => $item->subtotal);
    }

    public function count(): int
    {
        return (int) $this->getCart()->items()->sum('quantity');
    }

    public function summary(): array
    {
        $count = $this->count();
        $subtotal = $this->subtotal();
        $shipping = $count > 0 ? $this->calculateShipping() : 0.0;

        return [
            'cart_count' => $count,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => round($subtotal + $shipping, 2),
        ];
    }

    public function calculateShipping(?float $distanceKm = null): float
    {
        $subtotal = $this->subtotal();
        $freeMin = (float) config('grocery.free_shipping_minimum');

        if ($subtotal >= $freeMin) {
            return 0;
        }

        $base = (float) config('grocery.shipping_base_fee');
        $perKm = (float) config('grocery.shipping_per_km');

        if ($distanceKm !== null) {
            return round($base + ($perKm * $distanceKm), 2);
        }

        return $base;
    }

    public function mergeGuestCartOnLogin(int $userId): void
    {
        $sessionId = Session::getId();
        $guestCart = Cart::where('session_id', $sessionId)->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $userId]);

        foreach ($guestCart->items as $guestItem) {
            $existing = $userCart->items()->where('product_id', $guestItem->product_id)->first();
            if ($existing) {
                $existing->update(['quantity' => $existing->quantity + $guestItem->quantity]);
            } else {
                $guestItem->update(['cart_id' => $userCart->id]);
            }
        }

        $guestCart->delete();
    }
}
