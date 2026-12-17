<?php

namespace App\Services;

use App\Models\Order;
use RuntimeException;

class PaywayService
{
    public function buildPaymentDetails(Order $order): array
    {
        $url = config('grocery.payway.link');

        if (! is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new RuntimeException('ABA PayWay link is missing or invalid.');
        }

        $currency = strtoupper((string) config('grocery.currency', 'USD'));
        $accountCurrency = strtolower($currency);
        $accountNumber = config("grocery.payway.accounts.{$accountCurrency}");

        return [
            'url' => $url,
            'amount' => number_format((float) $order->total, $currency === 'KHR' ? 0 : 2),
            'currency' => $currency,
            'account_name' => config('grocery.payway.account_name'),
            'account_number' => $accountNumber,
            'order_number' => $order->order_number,
        ];
    }
}
