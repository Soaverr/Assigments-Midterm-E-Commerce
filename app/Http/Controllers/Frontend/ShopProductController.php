<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\Request;

class ShopProductController extends Controller
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository,
        protected CategoryRepositoryInterface $categoryRepository,
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category_id', 'min_price', 'max_price', 'sort']);

        return view('frontend.products.index', [
            'products' => $this->productRepository->paginate($filters, 24),
            'categories' => $this->categoryRepository->allActive(),
            'filters' => $filters,
        ]);
    }

    public function show(string $slug)
    {
        $product = $this->productRepository->findBySlug($slug);

        if (! $product) {
            abort(404);
        }

        $product->increment('views');
        $isWishlisted = auth()->check()
            && $product->wishlists()->where('user_id', auth()->id())->exists();

        $relatedProducts = Product::with(['category', 'images'])
            ->withCount('wishlists')
            ->where('status', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->limit(8)
            ->get();

        return view('frontend.products.show', compact('product', 'relatedProducts', 'isWishlisted'));
    }

    public function search(Request $request)
    {
        $filters = ['search' => $request->get('q')];
        $products = $this->productRepository->paginate($filters, 8);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('frontend.partials.product-grid', compact('products'))->render(),
            ]);
        }

        return redirect()->route('products.index', ['search' => $request->get('q')]);
    }
}
