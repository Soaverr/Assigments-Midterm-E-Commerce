<?php

namespace App\Http\Controllers\Api;

use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\KhqrService;
use App\Services\OrderService;
use App\Services\PaywayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function store(
        Request $request,
        CartService $cartService,
        OrderService $orderService,
        KhqrService $khqrService,
        PaywayService $paywayService,
    ): JsonResponse {
        $user = $request->user();
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'payment_method' => ['required', Rule::in(array_map(
                static fn (PaymentMethod $method): string => $method->value,
                PaymentMethod::checkoutOptions(),
            ))],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $data['customer_name'] = $data['customer_name'] ?: $user->name;
        $data['phone'] = $data['phone'] ?: $user->phone;

        if (! $data['customer_name'] || ! $data['phone']) {
            return response()->json([
                'success' => false,
                'message' => 'Please add your name and phone number before checkout.',
                'errors' => ['phone' => ['A phone number is required.']],
            ], 422);
        }

        $data['shipping_fee'] = $cartService->calculateShipping();

        $user->update([
            'name' => $data['customer_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
        ]);

        $order = $orderService->placeOrder($data);
        $payment = null;
        $method = PaymentMethod::from($data['payment_method']);

        if ($method === PaymentMethod::AbaPayway) {
            $payment = $paywayService->buildPaymentDetails($order);
        } elseif (in_array($method, [PaymentMethod::AbaKhqr, PaymentMethod::AcledaKhqr], true)) {
            $payment = $khqrService->buildPayload($order, $method);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully.',
            'data' => [
                'order' => $order,
                'payment' => $payment,
            ],
        ], 201);
    }
}