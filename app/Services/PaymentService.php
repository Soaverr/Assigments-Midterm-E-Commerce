<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PaymentService
{
    public function __construct(protected KhqrService $khqrService) {}

    public function isVerified(Order $order): bool
    {
        $order->loadMissing('payment');

        return $order->payment_status === PaymentStatus::Verified
            || $order->payment?->status === PaymentStatus::Verified;
    }

    public function confirmIfBakongPaid(Order $order): bool
    {
        $order->loadMissing('payment');

        if ($order->payment_method === PaymentMethod::AbaPayway) {
            return $this->isVerified($order);
        }

        if ($this->isVerified($order)) {
            return true;
        }

        $payment = $order->payment;

        if (! $payment || $payment->status !== PaymentStatus::Pending) {
            return false;
        }

        if (! $this->khqrService->checkPayment($order)) {
            return false;
        }

        $this->confirm($order);
        $order->refresh()->load('payment');

        return true;
    }

    public function uploadScreenshot(Order $order, UploadedFile $file): Payment
    {
        $payment = $order->payment ?? Payment::create([
            'order_id' => $order->id,
            'method' => $order->payment_method->value,
            'amount' => $order->total,
            'status' => PaymentStatus::Pending,
        ]);

        if ($payment->screenshot_path) {
            Storage::disk('public')->delete($payment->screenshot_path);
        }

        $path = $file->store('payments/' . $order->id, 'public');
        $payment->update([
            'screenshot_path' => $path,
            'status' => PaymentStatus::Pending,
        ]);

        return $payment->fresh();
    }

    public function verify(Payment $payment, int $adminId, bool $approved): Payment
    {
        $payment->update([
            'status' => $approved ? PaymentStatus::Verified : PaymentStatus::Rejected,
            'verified_at' => now(),
            'verified_by' => $adminId,
        ]);

        if ($approved) {
            $payment->order->update(['payment_status' => PaymentStatus::Verified]);
        }

        return $payment->fresh();
    }

    public function confirm(Order $order): Payment
    {
        $payment = $order->payment;

        if (! $payment) {
            throw new \RuntimeException('Payment record not found for this order.');
        }

        if ($payment->status === PaymentStatus::Verified) {
            return $payment->fresh();
        }

        $payment->update([
            'status' => PaymentStatus::Verified,
            'verified_at' => now(),
        ]);

        $order->update(['payment_status' => PaymentStatus::Verified]);

        return $payment->fresh();
    }
}
