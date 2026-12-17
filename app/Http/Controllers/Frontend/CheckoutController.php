<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\KhqrService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\PaywayService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected OrderService $orderService,
        protected KhqrService $khqrService,
        protected PaymentService $paymentService,
        protected PaywayService $paywayService,
    ) {}

    public function index()
    {
        $items = $this->cartService->getItems();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('frontend.checkout.index', [
            'items' => $items,
            'subtotal' => $this->cartService->subtotal(),
            'shipping' => $this->cartService->calculateShipping(),
            'user' => auth()->user(),
            'googleMapsKey' => config('grocery.google_maps.api_key'),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:500',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'payment_method' => ['required', Rule::in(array_map(
                static fn (PaymentMethod $method): string => $method->value,
                PaymentMethod::checkoutOptions(),
            ))],
            'notes' => 'nullable|string|max:500',
        ]);

        $validated['customer_name'] = $validated['customer_name'] ?: $user->name;
        $validated['phone'] = $validated['phone'] ?: $user->phone;

        if (! $validated['customer_name'] || ! $validated['phone']) {
            return back()->withInput()->with('error', 'Please add your name and phone number before placing the order.');
        }

        $userData = [
            'name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
        ];

        if (filled($validated['latitude'] ?? null) && filled($validated['longitude'] ?? null)) {
            $userData['latitude'] = $validated['latitude'];
            $userData['longitude'] = $validated['longitude'];
        }

        $user->update($userData);

        try {
            $order = $this->orderService->placeOrder($validated);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $method = PaymentMethod::from($validated['payment_method']);

        if (in_array($method, [PaymentMethod::AbaPayway, PaymentMethod::AbaKhqr, PaymentMethod::AcledaKhqr], true)) {
            return redirect()->route('checkout.payment', $order);
        }

        return redirect()->route('orders.track', $order->order_number)
            ->with('success', 'Order placed successfully!');
    }

    public function paymentStatus(\App\Models\Order $order)
    {
        $this->assertPaymentOwner($order);
        $verified = $order->payment_method === PaymentMethod::AbaPayway
            ? $this->paymentService->isVerified($order)
            : $this->paymentService->confirmIfBakongPaid($order);

        return response()->json([
            'verified' => $verified,
            'redirect_url' => route('orders.track', $order->order_number),
        ]);
    }

    public function payment(\App\Models\Order $order)
    {
        $this->assertPaymentOwner($order);
        abort_unless(in_array($order->payment_method, [
            PaymentMethod::AbaPayway,
            PaymentMethod::AbaKhqr,
            PaymentMethod::AcledaKhqr,
        ], true), 404);

        if ($order->payment_method === PaymentMethod::AbaPayway) {
            if ($this->paymentService->isVerified($order)) {
                return redirect()->route('orders.track', $order->order_number)
                    ->with('success', 'Payment confirmed successfully.');
            }

            return view('frontend.checkout.payway', [
                'order' => $order,
                'payment' => $this->paywayService->buildPaymentDetails($order),
            ]);
        }

        if ($this->paymentService->confirmIfBakongPaid($order)) {
            if (auth()->check() && auth()->user()->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Payment already confirmed. Redirecting to Admin Dashboard.');
            }

            return redirect()->route('orders.track', $order->order_number)
                ->with('success', 'Payment confirmed successfully.');
        }

        $khqr = $this->khqrService->buildPayload($order, $order->payment_method);

        return view('frontend.checkout.payment', compact('order', 'khqr'));
    }

    protected function assertPaymentOwner(\App\Models\Order $order): void
    {
        if ($order->user_id && $order->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
