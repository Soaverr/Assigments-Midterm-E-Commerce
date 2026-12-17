<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $items = Wishlist::with(['product' => fn ($query) => $query->with(['images', 'category'])->withCount('wishlists')])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('frontend.wishlist.index', compact('items'));
    }

    public function toggle(Request $request, Product $product)
    {
        $wishlist = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $message = 'Removed from wishlist.';
            $added = false;
        } else {
            Wishlist::create(['user_id' => auth()->id(), 'product_id' => $product->id]);
            $message = 'Added to wishlist.';
            $added = true;
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'added' => $added,
                'likes_count' => $product->wishlists()->count(),
            ]);
        }

        return back()->with('success', $message);
    }
}
