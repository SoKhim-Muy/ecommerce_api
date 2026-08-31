<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement([
            'Electronics', 'Mobile Phones', 'Laptops', 'Fashion', 'Shoes', 'Beauty', 'Home & Kitchen', 'Sports', 'Books', 'Accessories'
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(),
            'image' => 'https://placehold.co/600x400',
            'status' => 'active',
        ];
    }
}
