<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $firstConcert = $this->orderItems->first()?->ticketCategory?->concert;

        return [
            'id' => $this->id,
            'booking_code' => $this->booking_code,
            'order_date' => $this->order_date?->toIso8601String(),
            'total_tickets' => (int) $this->total_tickets,
            'total_price' => (int) $this->total_price,
            'status' => $this->status,
            'user' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ]),
            'concert' => $firstConcert ? [
                'id' => $firstConcert->id,
                'title' => $firstConcert->title,
                'venue' => $firstConcert->venue,
                'event_date' => $firstConcert->event_date?->toIso8601String(),
            ] : null,
            'items' => $this->whenLoaded('orderItems', fn () => $this->orderItems->map(fn ($item) => [
                'id' => $item->id,
                'ticket_category_id' => $item->ticket_category_id,
                'category_name' => $item->ticketCategory?->name,
                'quantity' => (int) $item->quantity,
                'unit_price' => (int) $item->unit_price,
                'subtotal' => (int) $item->subtotal,
            ])),
            'payment' => $this->whenLoaded('payment', fn () => $this->payment ? [
                'id' => $this->payment->id,
                'payment_method' => $this->payment->payment_method,
                'amount' => (int) $this->payment->amount,
                'status' => $this->payment->status,
                'paid_at' => $this->payment->paid_at?->toIso8601String(),
            ] : null),
        ];
    }
}
