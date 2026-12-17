<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        protected OrderRepositoryInterface $orderRepository,
        protected CartService $cartService,
        protected TelegramService $telegramService,
    ) {}

    public function placeOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $items = $this->cartService->getItems();

            if ($items->isEmpty()) {
                throw new \RuntimeException('Cart is empty.');
            }

            $subtotal = $this->cartService->subtotal();
            $shippingFee = (float) ($data['shipping_fee'] ?? $this->cartService->calculateShipping());
            $total = $subtotal + $shippingFee;

            $orderNumber = $this->generateOrderNumber();

            $order = $this->orderRepository->create([
                'order_number' => $orderNumber,
                'user_id' => auth()->id(),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'status' => OrderStatus::Pending,
                'payment_method' => $data['payment_method'],
                'payment_status' => PaymentStatus::Pending,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $product = $item->product;
                $price = $product->effective_price;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $item->quantity,
                    'total' => $price * $item->quantity,
                ]);
            }

            $paymentMethod = PaymentMethod::from($data['payment_method']);

            if ($paymentMethod !== PaymentMethod::Cod) {
                Payment::create([
                    'order_id' => $order->id,
                    'method' => $paymentMethod->value,
                    'amount' => $total,
                    'status' => PaymentStatus::Pending,
                ]);
            }

            $this->cartService->clear();
            $this->telegramService->notifyNewOrder($order->load('items'));

            return $order->fresh(['items', 'payment']);
        });
    }

    protected function generateOrderNumber(): string
    {
        do {
            $number = 'SG' . date('ymd') . strtoupper(Str::random(4));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }

    public function updateStatus(Order $order, OrderStatus $status): Order
    {
        return $this->orderRepository->updateStatus($order, $status->value);
    }
}
