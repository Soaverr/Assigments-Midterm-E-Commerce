<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    public function notifyNewOrder(Order $order): bool
    {
        if (! config('grocery.telegram.enabled')) {
            return false;
        }

        $token = config('grocery.telegram.bot_token');
        $chatId = config('grocery.telegram.chat_id');

        if (! $token || ! $chatId) {
            return false;
        }

        $symbol = config('grocery.currency_symbol');
        $products = $order->items->map(fn ($item) => "- {$item->product_name} x{$item->quantity}")->implode("\n");

        $message = "🛒 *New Order Received*\n\n"
            ."Order ID: *#{$order->order_number}*\n"
            ."Customer: {$order->customer_name}\n"
            ."Phone: {$order->phone}\n"
            ."Total: {$symbol}".number_format($order->total, 2)."\n\n"
            ."Address:\n{$order->address}\n\n"
            ."Products:\n{$products}\n\n"
            .'Status: '.ucfirst($order->status->value);

        try {
            $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('Telegram notification failed: '.$e->getMessage());

            return false;
        }
    }
}
