<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->bothify('SAVE##')),
            'type' => $this->faker->randomElement(['percentage', 'fixed']),
            'value' => $this->faker->numberBetween(5, 25),
            'minimum_order_amount' => 40,
            'maximum_discount' => 20,
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'usage_limit' => 50,
            'status' => 'active',
        ];
    }
}
