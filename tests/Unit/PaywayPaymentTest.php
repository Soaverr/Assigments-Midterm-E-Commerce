<?php

namespace Tests\Unit;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Services\KhqrService;
use App\Services\PaymentService;
use App\Services\PaywayService;
use RuntimeException;
use Tests\TestCase;

class PaywayPaymentTest extends TestCase
{
    public function test_builds_payment_details_from_order_and_configuration(): void
    {
        config([
            'grocery.currency' => 'USD',
            'grocery.payway.link' => 'https://link.payway.com.kh/example',
            'grocery.payway.account_name' => 'Merchant Name',
            'grocery.payway.accounts.usd' => '005 660 103',
        ]);
        $order = new Order(['order_number' => 'SG260617TEST', 'total' => 12.5]);

        $details = (new PaywayService)->buildPaymentDetails($order);

        $this->assertSame('https://link.payway.com.kh/example', $details['url']);
        $this->assertSame('12.50', $details['amount']);
        $this->assertSame('USD', $details['currency']);
        $this->assertSame('005 660 103', $details['account_number']);
        $this->assertSame('SG260617TEST', $details['order_number']);
    }

    public function test_rejects_an_invalid_payway_url(): void
    {
        config(['grocery.payway.link' => 'not-a-url']);

        $this->expectException(RuntimeException::class);

        (new PaywayService)->buildPaymentDetails(new Order);
    }

    public function test_formats_khr_payments_without_decimals(): void
    {
        config([
            'grocery.currency' => 'KHR',
            'grocery.payway.link' => 'https://link.payway.com.kh/example',
            'grocery.payway.accounts.khr' => '005 660 104',
        ]);
        $order = new Order(['total' => 12500.75]);

        $details = (new PaywayService)->buildPaymentDetails($order);

        $this->assertSame('12,501', $details['amount']);
        $this->assertSame('KHR', $details['currency']);
        $this->assertSame('005 660 104', $details['account_number']);
    }

    public function test_payway_status_never_uses_bakong_verification(): void
    {
        $order = new Order([
            'payment_method' => PaymentMethod::AbaPayway,
            'payment_status' => PaymentStatus::Pending,
        ]);
        $order->setRelation('payment', new Payment(['status' => PaymentStatus::Pending]));
        $khqrService = \Mockery::mock(KhqrService::class);
        $khqrService->shouldNotReceive('checkPayment');

        $verified = (new PaymentService($khqrService))->confirmIfBakongPaid($order);

        $this->assertFalse($verified);
        $this->assertSame(PaymentStatus::Pending, $order->payment->status);
    }
}
