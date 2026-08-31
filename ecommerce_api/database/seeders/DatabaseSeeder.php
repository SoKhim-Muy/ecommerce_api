<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $vendorUsers = User::factory()->count(5)->create([
            'role' => 'vendor',
            'status' => 'active',
        ]);

        $customerUsers = User::factory()->count(20)->create([
            'role' => 'customer',
            'status' => 'active',
        ]);

        $categories = Category::factory()->count(10)->create();

        foreach ($vendorUsers as $vendorUser) {
            Vendor::factory()->create([
                'user_id' => $vendorUser->id,
                'shop_name' => ucfirst($vendorUser->name).' Store',
                'slug' => Str::slug($vendorUser->name.' Store'),
                'email' => $vendorUser->email,
            ]);
        }

        $vendors = Vendor::all();

        foreach ($vendors as $vendor) {
            for ($i = 0; $i < 10; $i++) {
                Product::factory()->create([
                    'vendor_id' => $vendor->id,
                    'category_id' => $categories->random()->id,
                    'status' => 'active',
                    'featured' => $i % 3 === 0,
                ]);
            }
        }

        foreach ($customerUsers as $customer) {
            Address::factory()->count(1)->create([
                'user_id' => $customer->id,
                'name' => $customer->name,
                'country' => 'Cambodia',
            ]);

            Cart::firstOrCreate(['user_id' => $customer->id]);

            $products = Product::query()->inRandomOrder()->limit(2)->get();
            foreach ($products as $product) {
                Wishlist::firstOrCreate([
                    'user_id' => $customer->id,
                    'product_id' => $product->id,
                ]);

                $cart = Cart::firstOrCreate(['user_id' => $customer->id]);
                CartItem::firstOrCreate([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                ], [
                    'quantity' => 1,
                    'unit_price' => $product->discount_price ?? $product->price,
                ]);
            }
        }

        foreach ($customerUsers as $customer) {
            for ($i = 0; $i < 4; $i++) {
                $items = Product::query()->inRandomOrder()->limit(2)->get();
                $subtotal = $items->sum(fn ($product) => ($product->discount_price ?? $product->price) * 2);
                $status = ['pending', 'confirmed', 'shipped', 'delivered'][array_rand(['pending', 'confirmed', 'shipped', 'delivered'])];

                $order = Order::create([
                    'user_id' => $customer->id,
                    'status' => $status,
                    'subtotal' => $subtotal,
                    'discount' => 0,
                    'tax' => $subtotal * 0.1,
                    'shipping' => 5,
                    'total' => $subtotal + ($subtotal * 0.1) + 5,
                    'payment_method' => ['cash_on_delivery', 'demo_card', 'bank_transfer'][array_rand(['cash_on_delivery', 'demo_card', 'bank_transfer'])],
                    'payment_status' => 'paid',
                ]);

                foreach ($items as $product) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => 2,
                        'unit_price' => $product->discount_price ?? $product->price,
                        'total' => ($product->discount_price ?? $product->price) * 2,
                    ]);
                }

                Payment::create([
                    'order_id' => $order->id,
                    'method' => $order->payment_method,
                    'status' => 'paid',
                    'amount' => $order->total,
                    'reference' => 'demo-order-'.$order->id,
                ]);
            }
        }

        $products = Product::all();
        foreach ($products as $product) {
            Review::factory()->count(2)->create([
                'product_id' => $product->id,
                'user_id' => $customerUsers->random()->id,
            ]);
        }

        Coupon::create([
            'code' => 'SAVE10',
            'type' => 'percentage',
            'value' => 10,
            'minimum_order_amount' => 50,
            'maximum_discount' => 20,
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'usage_limit' => 100,
            'status' => 'active',
        ]);

        Coupon::create([
            'code' => 'FREESHIP',
            'type' => 'fixed',
            'value' => 5,
            'minimum_order_amount' => 80,
            'maximum_discount' => 5,
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'usage_limit' => 50,
            'status' => 'active',
        ]);
    }
}
