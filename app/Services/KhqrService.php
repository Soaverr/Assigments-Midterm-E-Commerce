<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Services\Khqr\KhqrEncoder;
use Illuminate\Support\Facades\Http;

class KhqrService
{
    public function buildPayload(Order $order, PaymentMethod $method): array
    {
        $bakongAccountId = config('grocery.khqr.bakong_account_id');
        $merchantName = config('grocery.khqr.merchant_name', 'SOAVERDY SOR');
        $merchantCity = config('grocery.khqr.merchant_city', 'Phnom Penh');
        $mobile = config('grocery.khqr.merchant_mobile');
        $currency = config('grocery.currency', 'USD');
        $amount = (float) $order->total;

        $bankLabel = match ($method) {
            PaymentMethod::AbaKhqr => 'ABA',
            PaymentMethod::AcledaKhqr => 'ACLEDA',
            default => 'Bakong',
        };

        $payload = $order->payment?->khqr_payload ?: KhqrEncoder::generateDynamic(
            bakongAccountId: $bakongAccountId,
            merchantName: $merchantName,
            merchantCity: $merchantCity,
            currency: $currency,
            amount: $amount,
            billNumber: $order->order_number,
            mobileNumber: $mobile,
            expirationSeconds: (int) config('grocery.khqr.expiration_seconds', 3600),
        );

        if ($order->payment && ! $order->payment->khqr_payload) {
            $order->payment->update(['khqr_payload' => $payload]);
        }

        $formattedAmount = number_format($amount, $currency === 'KHR' ? 0 : 2);

        $bankApps = config('grocery.khqr.bank_apps', []);
        $selectedBank = $bankApps[$bankLabel] ?? $bankApps['Bakong'] ?? null;

        return [
            'payload' => $payload,
            'amount' => $formattedAmount,
            'currency' => $currency,
            'merchant_name' => $merchantName,
            'bakong_account' => $bakongAccountId,
            'bank' => $bankLabel,
            'selected_bank' => $selectedBank,
            'bank_apps' => array_values($bankApps),
            'order_number' => $order->order_number,
            'is_valid' => KhqrEncoder::verify($payload),
            'instructions' => "Scan with Bakong, {$bankLabel}, or any KHQR-supported bank app. Pay {$formattedAmount} {$currency} to {$merchantName}.",
        ];
    }

    public function checkPayment(Order $order): bool
    {
        $token = config('grocery.khqr.bakong_api_token');
        $payload = $order->payment?->khqr_payload;

        if (! $token || ! $payload) {
            return false;
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(8)
                ->post(rtrim(config('grocery.khqr.bakong_api_url'), '/').'/check_transaction_by_md5', [
                    'md5' => md5($payload),
                ]);

            if (! $response->successful()) {
                return false;
            }

            $data = $response->json();

            return (int) ($data['responseCode'] ?? $data['response_code'] ?? -1) === 0;
        } catch (\Throwable) {
            return false;
        }
    }
}
