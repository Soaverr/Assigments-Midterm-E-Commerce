<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return $this->cartResponse($this->cartFor($request->user()));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('status', true)],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->cartFor($request->user());
        $item = $cart->items()->where('product_id', $data['product_id'])->first();
        $quantity = ($item?->quantity ?? 0) + $data['quantity'];

        if ($item) {
            $item->update(['quantity' => $quantity]);
        } else {
            $cart->items()->create($data);
        }

        return $this->cartResponse($cart->fresh('items.product.images'), 'Product added to cart.');
    }

    public function update(Request $request, CartItem $cartItem): JsonResponse
    {
        abort_unless($cartItem->cart->user_id === $request->user()->id, 404);

        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);
        $cartItem->update($data);

        return $this->cartResponse($this->cartFor($request->user()), 'Cart updated.');
    }

    public function destroy(Request $request, CartItem $cartItem): JsonResponse
    {
        abort_unless($cartItem->cart->user_id === $request->user()->id, 404);
        $cartItem->delete();

        return $this->cartResponse($this->cartFor($request->user()), 'Item removed from cart.');
    }

    private function cartFor($user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id])->load('items.product.images');
    }

    private function cartResponse(Cart $cart, string $message = 'Cart loaded.'): JsonResponse
    {
        $items = $cart->items;
        $subtotal = $items->sum(fn (CartItem $item): float => $item->subtotal);

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'cart' => $cart,
                'items' => $items,
                'count' => (int) $items->sum('quantity'),
                'subtotal' => round($subtotal, 2),
                'currency' => config('grocery.currency_code', 'USD'),
            ],
        ]);
    }
}