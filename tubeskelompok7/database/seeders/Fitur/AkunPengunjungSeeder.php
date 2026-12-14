<?php

namespace Database\Seeders\Fitur;

use App\Models\User;
use Illuminate\Database\Seeder;

/** REST API: akun pengunjung contoh untuk mencoba endpoint role customer. */
class AkunPengunjungSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(['email' => 'pengunjung@kemambang.id'], [
            'name' => 'Pengunjung Contoh',
            'password' => 'pengunjung123',
            'role' => 'customer',
        ]);
    }
}
