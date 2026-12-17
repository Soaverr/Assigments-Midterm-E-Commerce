<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function __construct(
        protected OrderRepositoryInterface $orderRepository,
    ) {}

    public function statistics(): array
    {
        return [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'total_customers' => User::where('role', UserRole::Customer)->count(),
            'total_revenue' => (float) Order::where('status', '!=', OrderStatus::Cancelled->value)->sum('total'),
            'pending_orders' => Order::where('status', OrderStatus::Pending)->count(),
            'delivered_orders' => Order::where('status', OrderStatus::Delivered)->count(),
        ];
    }

    public function salesChart(int $days = 30): array
    {
        $data = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as revenue'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', now()->subDays($days))
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'labels' => $data->pluck('date')->map(fn($d) => date('M d', strtotime($d)))->toArray(),
            'revenue' => $data->pluck('revenue')->toArray(),
            'orders' => $data->pluck('count')->toArray(),
        ];
    }

    public function monthlyRevenue(int $months = 6)
    {
        return $this->orderRepository->monthlyRevenue($months);
    }

    public function bestSelling(int $limit = 5)
    {
        return $this->orderRepository->bestSelling($limit);
    }

    public function recentOrders(int $limit = 6)
    {
        return Order::with(['user', 'rider'])->latest()->limit($limit)->get();
    }

    public function riderStats(?string $date = null)
    {
        $date ??= today()->toDateString();

        return User::where('role', UserRole::Rider)
            ->withCount([
                'riderOrders as deliveries_today_count' => fn($query) => $query
                    ->where('status', OrderStatus::Delivered)
                    ->whereDate('updated_at', $date),
                'riderOrders as active_deliveries_count' => fn($query) => $query
                    ->whereIn('status', [OrderStatus::Confirmed, OrderStatus::Preparing, OrderStatus::Shipping]),
            ])
            ->latest()
            ->get();
    }
}
