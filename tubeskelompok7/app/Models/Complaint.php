<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Complaint extends Model
{
    public const CATEGORIES = ['Kebersihan', 'Fasilitas', 'Pelayanan', 'Keamanan'];

    public const STATUSES = ['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai'];

    protected $fillable = ['name', 'category', 'location', 'description', 'photo_path', 'status', 'reply', 'replied_at'];

    protected function casts(): array
    {
        return ['replied_at' => 'datetime'];
    }

    public function code(): string
    {
        return 'K-'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    public function title(): string
    {
        return Str::limit($this->description, 40);
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        return str_starts_with($this->photo_path, 'images/') ? asset($this->photo_path) : Storage::url($this->photo_path);
    }

    /** Status hanya boleh maju: baru -> diproses -> selesai (atau tetap, misalnya hanya menambah balasan). */
    public function canMoveTo(string $status): bool
    {
        $order = array_keys(self::STATUSES);

        return array_search($status, $order, true) >= array_search($this->status, $order, true);
    }

    public function statusTone(): string
    {
        return ['baru' => 'red', 'diproses' => 'amber', 'selesai' => 'green'][$this->status] ?? 'gray';
    }
}
