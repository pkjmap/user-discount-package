<?php

use Tests\TestCase;
use Vendor\UserDiscounts\Models\Discount;
use App\Models\User;

class DiscountServiceTest extends TestCase
{
    public function test_discount_application_respects_usage_cap()
    {
        $user = User::factory()->create();
        $discount = Discount::create([
            'name' => 'Test 10%',
            'percentage' => 10,
            'per_user_limit' => 1,
            'active' => true
        ]);

        $service = new DiscountService();

        $finalAmount1 = $service->apply($user, 1000);
        $this->assertEquals(900, $finalAmount1); // 10% off

        $finalAmount2 = $service->apply($user, 1000);
        $this->assertEquals(1000, $finalAmount2); // Usage cap reached
    }
}
