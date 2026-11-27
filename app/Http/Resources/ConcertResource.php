<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConcertResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'artist_lineup' => $this->artist_lineup,
            'venue' => $this->venue,
            'event_date' => $this->event_date?->toIso8601String(),
            'description' => $this->description,
            'status' => $this->status,
            'ticket_categories' => TicketCategoryResource::collection($this->whenLoaded('ticketCategories')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
