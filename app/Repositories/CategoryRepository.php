<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function allActive(): Collection
    {
        return Category::where('status', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function featured(int $limit = 8): Collection
    {
        return Category::where('status', true)
            ->withCount('products')
            ->orderBy('sort_order')
            ->limit($limit)
            ->get();
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);

        return $category->fresh();
    }

    public function delete(Category $category): bool
    {
        return (bool) $category->delete();
    }
}
