<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\PaymentResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use ApiResponse;

    public function customerOrders(Request $request)
    {
        $orders = $request->user()->orders()->with('items.product', 'payment')->latest()->paginate(12);

        return $this->successResponse(OrderResource::collection($orders), 'Customer orders retrieved successfully', [
            'total' => $orders->total(),
        ]);
    }

    public function store(CreateOrderRequest $request)
    {
        $user = $request->user();
        $cart = Cart::with('items.product')->where('user_id', $user->id)->first();

        if (! $cart || $cart->items->isEmpty()) {
            return $this->errorResponse('Your cart is empty', [], 422);
        }

        foreach ($cart->items as $item) {
            if ($item->product->stock < $item->quantity) {
                return $this->errorResponse('One or more products exceed available stock', [], 422);
            }
        }

        $subtotal = $cart->items->sum(fn ($item) => $item->quantity * ($item->unit_price ?? $item->product->price));
        $tax = round($subtotal * 0.1, 2);
        $shipping = $subtotal > 0 ? 5 : 0;
        $total = $subtotal + $tax + $shipping;

        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'subtotal' => $subtotal,
            'discount' => 0,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $total,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
        ]);

        foreach ($cart->items as $item) {
            $product = $item->product;
            $product->decrement('stock', $item->quantity);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price ?? $product->price,
                'total' => ($item->unit_price ?? $product->price) * $item->quantity,
            ]);
        }

        Payment::create([
            'order_id' => $order->id,
            'method' => $request->payment_method,
            'status' => 'pending',
            'amount' => $total,
            'reference' => 'demo_'.time(),
        ]);

        $cart->items()->delete();

        return $this->successResponse(new OrderResource($order->load('items.product', 'payment')), 'Order placed successfully', [], 201);
    }

    public function showCustomerOrder(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only access your own orders', [], 403);
        }

        return $this->successResponse(new OrderResource($order->load('items.product', 'payment')), 'Order retrieved successfully');
    }

    public function cancel(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only cancel your own orders', [], 403);
        }

        if (! in_array($order->status, ['pending', 'confirmed'])) {
            return $this->errorResponse('This order cannot be cancelled', [], 422);
        }

        $order->update(['status' => 'cancelled']);

        return $this->successResponse(new OrderResource($order), 'Order cancelled successfully');
    }

    public function adminOrders()
    {
        $orders = Order::with('items.product', 'payment')->latest()->paginate(12);

        return $this->successResponse(OrderResource::collection($orders), 'Admin orders retrieved successfully', [
            'total' => $orders->total(),
        ]);
    }

    public function showAdminOrder(Order $order)
    {
        return $this->successResponse(new OrderResource($order->load('items.product', 'payment')), 'Order retrieved successfully');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,processing,shipped,delivered,cancelled,refunded'],
        ]);

        $order->update(['status' => $validated['status']]);

        return $this->successResponse(new OrderResource($order), 'Order status updated successfully');
    }

    public function vendorOrder(Request $request, Order $order)
    {
        $vendorId = $request->user()->vendor?->id;
        $hasVendorProduct = $order->items()->whereHas('product', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })->exists();

        if (! $hasVendorProduct) {
            return $this->errorResponse('You do not have access to this order', [], 403);
        }

        return $this->successResponse(new OrderResource($order->load('items.product', 'payment')), 'Vendor order retrieved successfully');
    }

    public function updateVendorStatus(Request $request, Order $order)
    {
        $vendorId = $request->user()->vendor?->id;
        $hasVendorProduct = $order->items()->whereHas('product', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })->exists();

        if (! $hasVendorProduct) {
            return $this->errorResponse('You do not have access to this order', [], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,processing,shipped,delivered,cancelled,refunded'],
        ]);

        $order->update(['status' => $validated['status']]);

        return $this->successResponse(new OrderResource($order), 'Order status updated successfully');
    }

    public function showPayment(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only view your own payments', [], 403);
        }

        return $this->successResponse(new PaymentResource($order->payment), 'Payment retrieved successfully');
    }

    public function storePayment(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only manage your own payments', [], 403);
        }

        $validated = $request->validate([
            'method' => ['required', 'in:cash_on_delivery,demo_card,bank_transfer'],
        ]);

        $payment = $order->payment()->firstOrCreate([
            'order_id' => $order->id,
        ], [
            'method' => $validated['method'],
            'status' => 'paid',
            'amount' => $order->total,
            'reference' => 'demo_'.time(),
        ]);

        $order->update(['payment_status' => 'paid']);

        return $this->successResponse(new PaymentResource($payment), 'Payment recorded successfully', [], 201);
    }
}
