<?php

namespace App\Http\Resources;

use App\Models\MapPoint;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** FITUR 4: format JSON titik peta. Posisi x dan y dalam persen (0–100) dari gambar peta. */
class MapPointResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'label' => $this->label,
            'category' => $this->category,
            'category_name' => MapPoint::CATEGORIES[$this->category] ?? $this->category,
            'icon' => $this->icon,
            'note' => $this->note,
            'x' => $this->x,
            'y' => $this->y,
        ];
    }
}
