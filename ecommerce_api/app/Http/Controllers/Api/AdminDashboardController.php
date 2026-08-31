<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $data = [
            'total_customers' => User::where('role', 'customer')->count(),
            'total_vendors' => Vendor::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'delivered')->count(),
            'total_sales' => Order::sum('total'),
            'recent_orders' => Order::with('user', 'items.product')->latest()->limit(5)->get(),
            'top_products' => Product::withCount('orderItems')->orderByDesc('order_items_count')->limit(5)->get(),
            'top_vendors' => Vendor::withCount('products')->orderByDesc('products_count')->limit(5)->get(),
        ];

        return $this->successResponse($data, 'Admin dashboard retrieved successfully');
    }
}
