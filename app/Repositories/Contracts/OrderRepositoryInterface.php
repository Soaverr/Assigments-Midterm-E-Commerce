<?php

namespace App\Repositories\Contracts;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findByOrderNumber(string $orderNumber): ?Order;

    public function userOrders(int $userId, int $perPage = 10): LengthAwarePaginator;

    public function create(array $data): Order;

    public function updateStatus(Order $order, string $status): Order;

    public function monthlyRevenue(int $months = 6): Collection;

    public function bestSelling(int $limit = 5): Collection;
}
