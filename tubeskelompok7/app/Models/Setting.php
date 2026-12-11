<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    /** Nilai bawaan bila belum diatur admin. */
    public const DEFAULTS = [
        'jam_buka' => '07.00',
        'jam_tutup' => '18.00',
        'harga_tiket' => '3000',
        'kuota_harian' => '1000',
        'alamat' => 'Jl. Karang Kobar No.9, Purwokerto Utara',
        'alamat_lengkap' => 'Taman Mas Kemambang · Jl. Karang Kobar No.9, Glempang, Bancarkembar, Kec. Purwokerto Utara, Kabupaten Banyumas, Jawa Tengah 53115',
        'fasilitas' => '["Musala","Pusat Informasi","Area Parkir","Spot Foto Taman Apung","Toilet Umum","Loket Tiket","Kuliner","Gazebo"]',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        $all = Cache::rememberForever('settings', fn () => static::query()->pluck('value', 'key')->all());

        return $all[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('settings');
    }

    public static function price(): int
    {
        return (int) static::get('harga_tiket');
    }

    public static function facilities(): array
    {
        return json_decode(static::get('fasilitas') ?? '[]', true) ?: [];
    }
}
