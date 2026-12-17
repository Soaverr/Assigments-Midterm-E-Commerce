<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService) {}

    public function index(Request $request)
    {
        $date = $request->date('rider_date')?->toDateString() ?? today()->toDateString();

        return view('admin.dashboard', [
            'stats' => $this->dashboardService->statistics(),
            'salesChart' => $this->dashboardService->salesChart(),
            'monthlyRevenue' => $this->dashboardService->monthlyRevenue(),
            'bestSelling' => $this->dashboardService->bestSelling(),
            'recentOrders' => $this->dashboardService->recentOrders(),
            'riderStats' => $this->dashboardService->riderStats($date),
            'riderDate' => $date,
        ]);
    }
}
