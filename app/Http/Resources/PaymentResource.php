<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'transaction_reference' => $this->transaction_reference,
            'meta' => $this->meta,
            'message' => $this->message,
            'created_at' => $this->created_at,
        ];
    }
}
