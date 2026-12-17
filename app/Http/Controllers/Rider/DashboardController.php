<?php

namespace App\Http\Controllers\Rider;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $riderId = auth()->id();
        $rider = auth()->user();
        $isOnline = $rider->is_online;
        $orders = Order::with('items')
            ->whereIn('status', [OrderStatus::Pending, OrderStatus::Confirmed, OrderStatus::Preparing, OrderStatus::Shipping, OrderStatus::Delivered])
            ->where(function ($query) use ($riderId, $isOnline) {
                if ($isOnline) {
                    $query->whereNull('rider_id')->where('status', OrderStatus::Pending);
                } else {
                    $query->whereRaw('1 = 0');
                }

                $query
                    ->orWhere(function ($assigned) use ($riderId) {
                        $assigned->where('rider_id', $riderId)
                            ->where(function ($visible) {
                                $visible->where('status', '!=', OrderStatus::Delivered)
                                    ->orWhereDate('updated_at', today());
                            });
                    });
            })
            ->latest()
            ->get();

        $deliveriesToday = Order::where('rider_id', $riderId)
            ->where('status', OrderStatus::Delivered)
            ->whereDate('updated_at', today())
            ->count();

        $activeDeliveries = $orders->whereIn('status', [OrderStatus::Confirmed, OrderStatus::Preparing, OrderStatus::Shipping])->count();

        return view('rider.dashboard', compact('orders', 'deliveriesToday', 'activeDeliveries', 'rider'));
    }

    public function confirm(Order $order)
    {
        if ($order->status !== OrderStatus::Pending) {
            return back()->with('error', 'This order has already been confirmed.');
        }

        $order->update(['status' => OrderStatus::Confirmed, 'rider_id' => auth()->id()]);

        return back()->with('success', 'Order confirmed. Customer details are ready for delivery.');
    }

    public function startDelivery(Order $order)
    {
        if (! in_array($order->status, [OrderStatus::Confirmed, OrderStatus::Preparing], true)) {
            return back()->with('error', 'Confirm this order before starting delivery.');
        }

        $order->update(['status' => OrderStatus::Shipping]);

        return back()->with('success', 'Delivery started.');
    }

    public function markDelivered(Request $request, Order $order)
    {
        if ($order->rider_id !== auth()->id()) {
            abort(403);
        }
        if (! in_array($order->status, [OrderStatus::Shipping, OrderStatus::Preparing], true)) {
            return back()->with('error', 'This order is not ready for delivery.');
        }

        $order->update(['status' => OrderStatus::Delivered]);

        return back()->with('success', 'Order marked as delivered.');
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        auth()->user()->update($validated);

        return back()->with('success', 'Rider profile updated.');
    }

    public function toggleOnline()
    {
        $rider = auth()->user();
        $rider->update(['is_online' => ! $rider->is_online]);

        return back()->with('success', $rider->is_online ? 'You are now online and can receive new orders.' : 'You are now offline. New orders are paused.');
    }
}
