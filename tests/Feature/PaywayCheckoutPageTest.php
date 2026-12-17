<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaywayCheckoutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_shows_the_local_aba_qr_for_phone_scanning(): void
    {
        config(['grocery.payway.link' => 'https://link.payway.com.kh/example']);

        $user = User::factory()->create();
        $order = Order::create([
            'order_number' => 'SG260617PAYW',
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'phone' => '012345678',
            'address' => 'Phnom Penh',
            'subtotal' => 10,
            'shipping_fee' => 0,
            'total' => 10,
            'status' => OrderStatus::Pending,
            'payment_method' => PaymentMethod::AbaPayway,
            'payment_status' => PaymentStatus::Pending,
        ]);
        Payment::create([
            'order_id' => $order->id,
            'method' => PaymentMethod::AbaPayway->value,
            'amount' => 10,
            'status' => PaymentStatus::Pending,
        ]);

        $this->actingAs($user)
            ->get(route('checkout.payment', $order))
            ->assertOk()
            ->assertSee('images/qr.jpg')
            ->assertSee('Scan this ABA QR to pay from your phone')
            ->assertSee('Or scan this QR to open the PayWay link');
    }
}
