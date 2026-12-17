<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function index()
    {
        return view('frontend.cart.index', [
            'items' => $this->cartService->getItems(),
            'subtotal' => $this->cartService->subtotal(),
            'shipping' => $this->cartService->calculateShipping(),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'nullable|integer|min:1|max:99']);

        try {
            $item = $this->cartService->add($product, (int) ($request->quantity ?? 1));
        } catch (\InvalidArgumentException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Added to cart',
                ...$this->cartService->summary(),
                'quantity' => $item->quantity,
            ]);
        }

        return back()->with('success', 'Product added to cart.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);

        if ($cartItem->cart_id !== $this->cartService->getCart()->id) {
            abort(403);
        }

        try {
            $item = $this->cartService->updateQuantity($cartItem, (int) $request->quantity);
        } catch (\InvalidArgumentException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                ...$this->cartService->summary(),
                'item_subtotal' => round($item->subtotal, 2),
                'quantity' => $item->quantity,
            ]);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, CartItem $cartItem)
    {
        if ($cartItem->cart_id !== $this->cartService->getCart()->id) {
            abort(403);
        }

        $this->cartService->remove($cartItem);

        if ($request->ajax() || $request->wantsJson()) {
            $summary = $this->cartService->summary();

            return response()->json([
                'success' => true,
                ...$summary,
                'empty' => $summary['cart_count'] === 0,
            ]);
        }

        return back()->with('success', 'Item removed from cart.');
    }
}
