<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcommerceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_api_explorer(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('E-Commerce REST API Explorer')
            ->assertSee('/api/v1/auth/login');
    }

    public function test_customer_can_register_and_login(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Alice Customer',
            'email' => 'alice@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'customer',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'alice@example.com');

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'alice@example.com',
            'password' => 'password123',
        ]);

        $login->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'alice@example.com');
    }

    public function test_categories_index_returns_paginated_data(): void
    {
        $this->seed();

        $response = $this->getJson('/api/v1/categories');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id', 'name', 'slug'
                    ]
                ],
                'meta'
            ]);
    }

    public function test_products_listing_supports_filtering(): void
    {
        $this->seed();

        $response = $this->getJson('/api/v1/products?category_id=1&featured=true&sort=latest');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id', 'name', 'price'
                    ]
                ],
                'meta'
            ]);
    }

    public function test_customer_can_view_their_order_details(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
            'status' => 'active',
        ]);

        if (! $customer instanceof \Illuminate\Contracts\Auth\Authenticatable) {
            $this->fail('Expected a valid authenticatable user instance.');
        }

        $order = Order::factory()->create([
            'user_id' => $customer->id,
            'status' => 'pending',
        ]);

        Payment::factory()->create([
            'order_id' => $order->id,
            'status' => 'paid',
            'amount' => $order->grand_total,
        ]);

        $response = $this->actingAs($customer, 'sanctum')
            ->getJson('/api/v1/customer/orders/' . $order->id);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $order->id)
            ->assertJsonPath('data.status', 'pending');
    }
}