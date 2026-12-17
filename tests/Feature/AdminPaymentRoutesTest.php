<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminPaymentRoutesTest extends TestCase
{
    public function test_admin_payment_routes_are_registered(): void
    {
        $this->assertNotNull(route('admin.payments.index'));
        $this->assertNotNull(route('admin.payments.edit', 1));
        $this->assertNotNull(route('admin.payments.update', 1));
        $this->assertNotNull(route('admin.payments.destroy', 1));
        $this->assertNotNull(route('admin.payments.verify', 1));
    }
}
