<?php

namespace Database\Seeders\Fitur;

use App\Models\Complaint;
use Illuminate\Database\Seeder;

/** FITUR 3: keluhan contoh. */
class KeluhanSeeder extends Seeder
{
    public function run(): void
    {
        if (Complaint::count() === 0) {
            $complaints = [
                ['Sari Utami', 'Pelayanan', 'Loket Tiket', 'Petugas loket ramah dan cepat, terima kasih.', 'selesai', null],
                ['Agus Wibowo', 'Keamanan', 'Area Parkir', 'Parkir motor kurang tertata, sulit keluar saat ramai.', 'diproses', null],
                ['Dewi Lestari', 'Pelayanan', 'Loket Tiket', 'Antrean loket terlalu panjang di akhir pekan.', 'baru', null],
                ['Budi Santoso', 'Fasilitas', 'Area Parkir', 'Lampu jalur parkir mati sejak kemarin malam.', 'diproses', null],
                ['Rina Putri', 'Kebersihan', 'Area Taman Apung', 'Toilet area timur kurang bersih, tisu habis.', 'baru', 'images/toilet.jpg'],
            ];
            foreach ($complaints as $i => [$name, $cat, $loc, $desc, $status, $photo]) {
                Complaint::create(['name' => $name, 'category' => $cat, 'location' => $loc, 'description' => $desc, 'status' => $status, 'photo_path' => $photo])
                    ->forceFill(['created_at' => now()->subMinutes(10 + (4 - $i) * 90)])->save();
            }
        }
    }
}
