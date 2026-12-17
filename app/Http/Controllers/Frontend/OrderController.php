<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderRepositoryInterface $orderRepository,
        protected PaymentService $paymentService,
    ) {
        $this->middleware('auth')->only(['history', 'show', 'destroy']);
    }

    public function history()
    {
        return view('frontend.orders.history', [
            'orders' => $this->orderRepository->userOrders(auth()->id()),
        ]);
    }

    public function track(?string $orderNumber = null)
    {
        $order = null;

        if ($orderNumber) {
            $order = $this->orderRepository->findByOrderNumber($orderNumber);
        }

        return view('frontend.orders.track', [
            'order' => $order,
            'timeline' => OrderStatus::timeline(),
        ]);
    }

    public function trackSearch(Request $request)
    {
        $request->validate(['order_number' => 'required|string']);

        return redirect()->route('orders.track', $request->order_number);
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        return view('frontend.orders.show', [
            'order' => $order->load(['items', 'payment']),
            'timeline' => OrderStatus::timeline(),
        ]);
    }

    public function destroy(Order $order)
    {
        $this->authorize('delete', $order);

        $order->delete();

        return redirect()->route('orders.history')
            ->with('success', 'Order deleted successfully.');
    }

    public function uploadPayment(Request $request, Order $order)
    {
        if (! auth()->check() || (! auth()->user()->isAdmin() && $order->user_id !== auth()->id())) {
            abort(403);
        }

        abort_unless($order->payment_method !== PaymentMethod::Cod, 422);

        if ($order->payment_status === PaymentStatus::Verified) {
            return back()->with('error', 'This payment has already been verified.');
        }

        $request->validate([
            'screenshot' => 'required|image|max:5120',
        ]);

        $this->paymentService->uploadScreenshot($order, $request->file('screenshot'));

        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Payment screenshot uploaded. Please verify the order in Admin Panel.');
        }

        return redirect()->route('orders.track', $order->order_number)
            ->with('success', 'Payment screenshot uploaded. Awaiting admin verification.');
    }

    public function confirmPayment(Order $order)
    {
        if (! auth()->check() || ! auth()->user()->isAdmin()) {
            abort(403);
        }

        if (! $order->payment) {
            return back()->with('error', 'Payment record not found for this order.');
        }

        if ($order->payment->status === \App\Enums\PaymentStatus::Verified) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Payment already confirmed. Redirecting to Admin Dashboard.');
        }

        $this->paymentService->confirm($order);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Payment confirmed. Redirecting to Admin Dashboard.');
    }
}
