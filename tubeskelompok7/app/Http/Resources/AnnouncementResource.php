<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** FITUR 2: format JSON pengumuman. */
class AnnouncementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'detail' => $this->detail,
            'starts_at' => $this->starts_at?->toISOString(),
            'status' => $this->status,
        ];
    }
}
