<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** FITUR 1: format JSON pesanan tiket (sama untuk pengunjung dan admin). */
class TicketOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $method = $this->methodInfo();
        [$label] = $this->statusLabel();

        return [
            'id' => $this->id,
            'public_id' => $this->public_id,
            'order_code' => $this->order_code,
            'ticket_code' => $this->ticket_code,
            'status' => $this->payment_status,
            'status_label' => $label,
            'name' => $this->name,
            'contact' => $this->contact,
            'visit_date' => $this->visit_date?->toDateString(),
            'adult_qty' => $this->adult_qty,
            'child_qty' => $this->child_qty,
            'quantity' => $this->quantity(),
            'unit_price' => $this->unit_price,
            'total' => $this->total,
            'payment' => [
                'method' => $this->payment_method,
                'method_name' => $method['name'] ?? null,
                'group' => $method['group'] ?? null,
                'data' => $this->payment_data,
                'expires_at' => $this->expires_at?->toISOString(),
            ],
            'paid_at' => $this->paid_at?->toISOString(),
            'checked_in_at' => $this->checked_in_at?->toISOString(),
            'user_id' => $this->user_id,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
