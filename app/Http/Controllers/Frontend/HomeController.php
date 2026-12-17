<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;

class HomeController extends Controller
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository,
        protected CategoryRepositoryInterface $categoryRepository,
    ) {}

    public function index()
    {
        return view('frontend.home', [
            'banners' => Banner::where('status', true)->orderBy('sort_order')->get(),
            'categories' => $this->categoryRepository->featured(8),
            'featuredProducts' => $this->productRepository->featured(8),
            'popularProducts' => $this->productRepository->popular(8),
            'latestProducts' => $this->productRepository->latest(8),
        ]);
    }
}
