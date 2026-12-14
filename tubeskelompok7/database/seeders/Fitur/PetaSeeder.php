<?php

namespace Database\Seeders\Fitur;

use App\Models\MapPoint;
use Illuminate\Database\Seeder;

/** FITUR 4: titik wahana dan fasilitas di peta. */
class PetaSeeder extends Seeder
{
    public function run(): void
    {
        $points = [
            ['Loket Tiket', 'Loket Tiket', 'fasilitas', 'ticket', 'Pintu masuk · 40 m', 51, 92],
            ['Spot Foto Taman Apung', 'Spot Foto', 'wahana', 'camera', '120 m', 25, 31],
            ['Musala', 'Musala', 'fasilitas', 'pin', '180 m', 79, 31],
            ['Pusat Informasi', 'Info', 'fasilitas', 'info', '210 m', 81, 77],
            ['Area Parkir', 'Parkir', 'fasilitas', 'parking', '300 m', 18, 77],
        ];
        foreach ($points as [$name, $label, $cat, $icon, $note, $x, $y]) {
            MapPoint::query()->updateOrCreate(['name' => $name], compact('label', 'icon', 'note', 'x', 'y') + ['category' => $cat]);
        }
    }
}
