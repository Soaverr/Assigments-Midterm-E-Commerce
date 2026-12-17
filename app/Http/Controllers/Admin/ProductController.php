<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository,
        protected CategoryRepositoryInterface $categoryRepository,
    ) {
        $this->authorizeResource(Product::class, 'product');
    }

    public function index(Request $request)
    {
        $products = Product::with(['category', 'images'])
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create', [
            'categories' => $this->categoryRepository->allActive(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);
        $validated = $this->normalizeBooleans($request, $validated);

        $product = $this->productRepository->create($validated);
        $this->handleImages($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product' => $product->load('images'),
            'categories' => $this->categoryRepository->allActive(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product);
        $validated = $this->normalizeBooleans($request, $validated);

        $this->productRepository->update($product, $validated);
        $this->handleImages($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        $this->productRepository->delete($product);

        return back()->with('success', 'Product deleted.');
    }

    protected function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'status' => 'boolean',
            'is_featured' => 'boolean',
            'is_popular' => 'boolean',
            'images.*' => 'nullable|image|max:4096',
        ]);
    }

    protected function normalizeBooleans(Request $request, array $validated): array
    {
        $validated['status'] = $request->boolean('status');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_popular'] = $request->boolean('is_popular');

        return $validated;
    }

    protected function handleImages(Request $request, Product $product): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        if ($product->images()->exists()) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('products/' . $product->id, 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ]);
        }
    }
}
