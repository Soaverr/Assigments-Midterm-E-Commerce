<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function findBySlug(string $slug): ?Product;

    public function featured(int $limit = 8): Collection;

    public function popular(int $limit = 8): Collection;

    public function latest(int $limit = 8): Collection;

    public function create(array $data): Product;

    public function update(Product $product, array $data): Product;

    public function delete(Product $product): bool;
}
