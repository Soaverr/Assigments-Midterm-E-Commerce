<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = Product::query()
            ->where('status', true)
            ->with(['category', 'images'])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->latest()
            ->paginate(min($request->integer('per_page', 15), 50));

        return response()->json([
            'success' => true,
            'message' => 'Products loaded.',
            'data' => $products,
        ]);
    }

    public function show(Product $product): JsonResponse
    {
        abort_unless($product->status, 404);

        $product->load(['category', 'images', 'reviews']);

        return response()->json([
            'success' => true,
            'message' => 'Product loaded.',
            'data' => ['product' => $product],
        ]);
    }

    public function categories(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Categories loaded.',
            'data' => [
                'categories' => Category::where('status', true)->orderBy('sort_order')->get(),
            ],
        ]);
    }
}