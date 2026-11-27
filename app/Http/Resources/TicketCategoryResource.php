<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'concert_id' => $this->concert_id,
            'name' => $this->name,
            'type' => $this->type,
            'price' => (int) $this->price,
            'quota' => (int) $this->quota,
        ];
    }
}
