<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['title', 'detail', 'starts_at', 'status'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }
}
