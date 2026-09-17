<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'user_id' => $this->user_id,
            'status' => $this->status,
            'subtotal' => (float) $this->subtotal,
            'discount_amount' => (float) ($this->discount_amount ?? 0),
            'tax_amount' => (float) ($this->tax_amount ?? 0),
            'shipping_amount' => (float) ($this->shipping_amount ?? 0),
            'grand_total' => (float) ($this->grand_total ?? 0),
            'shipping_address' => $this->shipping_address ?? [],
            'notes' => $this->notes,
            'payment_method' => $this->payment?->payment_method,
            'payment_status' => $this->payment?->status,
            'coupon_code' => $this->coupon?->code,
            'payment' => $this->whenLoaded('payment', fn () => new PaymentResource($this->payment)),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
