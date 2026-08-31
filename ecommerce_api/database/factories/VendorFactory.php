<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class VendorFactory extends Factory
{
    protected $model = Vendor::class;

    public function definition(): array
    {
        $shop = $this->faker->company();

        return [
            'user_id' => User::factory(),
            'shop_name' => $shop,
            'slug' => Str::slug($shop),
            'description' => $this->faker->sentence(),
            'logo' => 'https://placehold.co/250x250',
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->email(),
            'address' => $this->faker->address(),
            'status' => 'active',
        ];
    }
}
