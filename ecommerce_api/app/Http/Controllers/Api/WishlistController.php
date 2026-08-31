<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $items = Wishlist::where('user_id', $request->user()->id)->with('product')->latest()->get();

        return $this->successResponse($items, 'Wishlist retrieved successfully');
    }

    public function addItem(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $existing = Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $validated['product_id'])
            ->first();

        if ($existing) {
            return $this->errorResponse('Product is already in your wishlist', [], 422);
        }

        $item = Wishlist::create([
            'user_id' => $request->user()->id,
            'product_id' => $validated['product_id'],
        ]);

        return $this->successResponse($item->load('product'), 'Product added to wishlist successfully', [], 201);
    }

    public function removeItem(Request $request, Product $product)
    {
        $wishlist = Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if (! $wishlist) {
            return $this->errorResponse('Product not found in wishlist', [], 404);
        }

        $wishlist->delete();

        return $this->successResponse([], 'Wishlist item removed successfully', [], 204);
    }

    public function clear(Request $request)
    {
        Wishlist::where('user_id', $request->user()->id)->delete();

        return $this->successResponse([], 'Wishlist cleared successfully');
    }
}
