<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MapPoint extends Model
{
    public const ICONS = ['ticket' => 'Tiket', 'camera' => 'Kamera', 'pin' => 'Pin', 'info' => 'Info', 'parking' => 'Parkir'];

    public const CATEGORIES = ['wahana' => 'Wahana', 'fasilitas' => 'Fasilitas'];

    protected $fillable = ['name', 'label', 'category', 'icon', 'note', 'x', 'y'];

    protected function casts(): array
    {
        return ['x' => 'float', 'y' => 'float'];
    }
}
