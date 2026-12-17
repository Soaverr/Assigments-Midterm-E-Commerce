<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cod = 'cod';
    case AbaPayway = 'aba_payway';
    case AbaKhqr = 'aba_khqr';
    case AcledaKhqr = 'acleda_khqr';

    public function label(): string
    {
        return match ($this) {
            self::Cod => 'Cash On Delivery',
            self::AbaPayway => 'ABA PayWay',
            self::AbaKhqr => 'ABA KHQR',
            self::AcledaKhqr => 'ACLEDA KHQR',
        };
    }

    /**
     * Methods offered for new checkouts. AbaKhqr remains available for old orders.
     *
     * @return list<self>
     */
    public static function checkoutOptions(): array
    {
        return [self::Cod, self::AbaPayway, self::AcledaKhqr];
    }
}
