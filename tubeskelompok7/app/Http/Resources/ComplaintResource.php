<?php

namespace App\Http\Resources;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** FITUR 3: format JSON keluhan. */
class ComplaintResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code(),
            'name' => $this->name,
            'category' => $this->category,
            'location' => $this->location,
            'description' => $this->description,
            'photo_url' => $this->photoUrl(),
            'status' => $this->status,
            'status_label' => Complaint::STATUSES[$this->status] ?? $this->status,
            'reply' => $this->reply,
            'replied_at' => $this->replied_at?->toISOString(),
            'user_id' => $this->user_id,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
