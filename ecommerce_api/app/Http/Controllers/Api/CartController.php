<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $cart->load('items.product');

        return $this->successResponse(new CartResource($cart), 'Cart retrieved successfully');
    }

    public function addItem(AddCartItemRequest $request)
    {
        $user = $request->user();
        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return $this->errorResponse('Requested quantity exceeds available stock', [], 422);
        }

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->quantity += $request->quantity;
            $item->unit_price = $product->discount_price ?? $product->price;
            $item->save();
        } else {
            $item = $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'unit_price' => $product->discount_price ?? $product->price,
            ]);
        }

        $cart->load('items.product');

        return $this->successResponse(new CartResource($cart), 'Item added to cart successfully');
    }

    public function updateItem(CartItem $item, UpdateCartItemRequest $request)
    {
        if ($item->cart->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only update your own cart', [], 403);
        }

        $product = $item->product;
        if ($product->stock < $request->quantity) {
            return $this->errorResponse('Requested quantity exceeds available stock', [], 422);
        }

        $item->update(['quantity' => $request->quantity]);
        $item->cart->load('items.product');

        return $this->successResponse(new CartResource($item->cart), 'Cart item updated successfully');
    }

    public function removeItem(CartItem $item, Request $request)
    {
        if ($item->cart->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only remove items from your own cart', [], 403);
        }

        $item->delete();

        return $this->successResponse([], 'Cart item removed successfully', [], 204);
    }

    public function clear(Request $request)
    {
        $cart = Cart::where('user_id', $request->user()->id)->first();
        if ($cart) {
            $cart->items()->delete();
        }

        return $this->successResponse([], 'Cart cleared successfully');
    }
}
