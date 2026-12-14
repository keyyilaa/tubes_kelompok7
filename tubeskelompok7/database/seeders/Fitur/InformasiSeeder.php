<?php

namespace Database\Seeders\Fitur;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

/** FITUR 2: pengumuman contoh. */
class InformasiSeeder extends Seeder
{
    public function run(): void
    {
        $announcements = [
            ['Pertunjukan lampu malam', 'Pukul 19.00 · Area Taman Apung', today()->next('Saturday')->setTime(19, 0), 'aktif'],
            ['Wahana perahu dibuka kembali', 'Mulai pukul 09.00', today()->setTime(9, 0), 'aktif'],
            ['Penutupan sementara area kolam', 'Perawatan rutin', today()->addDays(9)->setTime(7, 0), 'draf'],
        ];
        foreach ($announcements as [$title, $detail, $at, $status]) {
            Announcement::query()->updateOrCreate(['title' => $title], ['detail' => $detail, 'starts_at' => $at, 'status' => $status]);
        }
    }
}
