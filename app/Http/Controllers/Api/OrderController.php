<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with(['items', 'payment'])
            ->latest()
            ->paginate(min($request->integer('per_page', 15), 50));

        return response()->json([
            'success' => true,
            'message' => 'Orders loaded.',
            'data' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $order->load(['items', 'payment']);

        return response()->json([
            'success' => true,
            'message' => 'Order loaded.',
            'data' => ['order' => $order],
        ]);
    }
}