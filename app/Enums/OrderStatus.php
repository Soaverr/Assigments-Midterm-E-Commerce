<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Preparing = 'preparing';
    case Shipping = 'shipping';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Order Received',
            self::Confirmed => 'Order Confirmed',
            self::Preparing => 'Preparing Products',
            self::Shipping => 'Out For Delivery',
            self::Delivered => 'Delivered',
            self::Cancelled => 'Cancelled',
        };
    }

    public static function timeline(): array
    {
        return [
            self::Pending,
            self::Confirmed,
            self::Preparing,
            self::Shipping,
            self::Delivered,
        ];
    }
}
