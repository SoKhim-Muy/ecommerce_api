<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    use ApiResponse;

    public function apply(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $coupon = Coupon::where('code', strtoupper($validated['code']))
            ->where('status', 'active')
            ->first();

        if (! $coupon) {
            return $this->errorResponse('Coupon not found or inactive', [], 404);
        }

        $cartTotal = optional($request->user()->cart)->items()->get()->sum(fn ($item) => $item->quantity * ($item->unit_price ?? 0));

        if ($cartTotal < $coupon->minimum_order_amount) {
            return $this->errorResponse('Coupon minimum order amount not met', [], 422);
        }

        $discount = $coupon->type === 'percentage'
            ? min(($coupon->value / 100) * $cartTotal, $coupon->maximum_discount ?? ($cartTotal * 0.3))
            : min($coupon->value, $coupon->maximum_discount ?? $coupon->value);

        return $this->successResponse([
            'coupon_code' => $coupon->code,
            'discount' => $discount,
            'grand_total' => max($cartTotal - $discount, 0),
        ], 'Coupon applied successfully');
    }

    public function remove(Request $request)
    {
        return $this->successResponse(['coupon_code' => null, 'discount' => 0], 'Coupon removed successfully');
    }
}
