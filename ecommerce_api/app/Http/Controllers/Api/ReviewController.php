<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Models\Product;
use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    use ApiResponse;

    public function index(Product $product)
    {
        $reviews = $product->reviews()->with('user')->latest()->get();

        return $this->successResponse(ReviewResource::collection($reviews), 'Product reviews retrieved successfully');
    }

    public function store(Request $request, Product $product)
    {
        $user = $request->user();
        $hasPurchased = $user->orders()->whereHas('items', function ($query) use ($product) {
            $query->where('product_id', $product->id);
        })->exists();

        if (! $hasPurchased) {
            return $this->errorResponse('Only customers who purchased the product can review it', [], 403);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review = Review::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'order_id' => $user->orders()->first()?->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'status' => 'approved',
        ]);

        return $this->successResponse(new ReviewResource($review), 'Review submitted successfully', [], 201);
    }

    public function update(Request $request, Review $review)
    {
        if ($review->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only update your own reviews', [], 403);
        }

        $validated = $request->validate([
            'rating' => ['sometimes', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review->update($validated);

        return $this->successResponse(new ReviewResource($review), 'Review updated successfully');
    }

    public function destroy(Request $request, Review $review)
    {
        if ($review->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only delete your own reviews', [], 403);
        }

        $review->delete();

        return $this->successResponse([], 'Review deleted successfully', [], 204);
    }
}
