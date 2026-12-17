<?php

namespace App\Http\Controllers\Api;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\KhqrService;
use App\Services\PaymentService;
use App\Services\PaywayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function khqr(Request $request, Order $order, KhqrService $khqrService): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless(in_array($order->payment_method, [PaymentMethod::AbaKhqr, PaymentMethod::AcledaKhqr], true), 422);

        return response()->json([
            'success' => true,
            'message' => 'KHQR payment data loaded.',
            'data' => ['payment' => $khqrService->buildPayload($order, $order->payment_method)],
        ]);
    }

    public function payway(Request $request, Order $order, PaywayService $paywayService): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($order->payment_method === PaymentMethod::AbaPayway, 422);

        return response()->json([
            'success' => true,
            'message' => 'ABA PayWay payment details loaded.',
            'data' => ['payment' => $paywayService->buildPaymentDetails($order)],
        ]);
    }

    public function status(Request $request, Order $order, PaymentService $paymentService): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $verified = $order->payment_method === PaymentMethod::AbaPayway
            ? $paymentService->isVerified($order)
            : $paymentService->confirmIfBakongPaid($order);

        return response()->json([
            'success' => true,
            'message' => 'Payment status loaded.',
            'data' => [
                'status' => $order->payment?->status?->value ?? $order->payment_status?->value ?? PaymentStatus::Pending->value,
                'verified' => $verified,
                'order_id' => $order->id,
            ],
        ]);
    }
}