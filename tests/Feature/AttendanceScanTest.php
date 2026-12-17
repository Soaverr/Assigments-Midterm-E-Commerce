<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Tests\TestCase;

class AttendanceScanTest extends TestCase
{
    public function test_attendance_routes_are_available_for_authenticated_user_with_verified_payment(): void
    {
        $user = User::factory()->create();

        $order = Order::create([
            'order_number' => 'ORD-ATT-' . now()->timestamp,
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'phone' => '012345678',
            'address' => 'Phnom Penh',
            'subtotal' => 10,
            'shipping_fee' => 0,
            'total' => 10,
            'status' => 'pending',
            'payment_method' => PaymentMethod::AbaKhqr,
            'payment_status' => PaymentStatus::Verified,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'method' => PaymentMethod::AbaKhqr->value,
            'amount' => 10,
            'status' => PaymentStatus::Verified,
            'verified_at' => now(),
            'transaction_ref' => 'TXN-123',
        ]);

        $this->actingAs($user)
            ->get(route('attendance.index'))
            ->assertOk();

        $this->actingAs($user)
            ->post(route('attendance.scan'), ['qr' => 'user:' . $user->id])
            ->assertRedirect(route('attendance.index'));

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'qr_code' => 'user:' . $user->id,
        ]);
    }
}
