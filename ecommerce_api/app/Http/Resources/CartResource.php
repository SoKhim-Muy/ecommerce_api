<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'items' => CartItemResource::collection($this->whenLoaded('items')),
            'subtotal' => $this->items->sum(fn ($item) => $item->quantity * $item->unit_price),
            'discount' => 0,
            'tax' => 0,
            'shipping' => 0,
            'grand_total' => $this->items->sum(fn ($item) => $item->quantity * $item->unit_price),
        ];
    }
}
