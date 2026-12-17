<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartSummaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_summary_returns_empty_cart_totals(): void
    {
        $this->actingAs(User::factory()->create());

        $summary = app(CartService::class)->summary();

        $this->assertSame([
            'cart_count' => 0,
            'subtotal' => 0.0,
            'shipping' => 0.0,
            'total' => 0.0,
        ], $summary);
    }
}
