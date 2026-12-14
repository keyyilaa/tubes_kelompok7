<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use App\Support\Fitur;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // FONDASI: akun admin dan pengaturan umum taman.
        User::query()->updateOrCreate(['email' => 'admin@kemambang.id'], [
            'name' => 'Admin Taman',
            'password' => 'kemambang123',
            'is_admin' => true,
        ]);

        Setting::put(Setting::DEFAULTS);

        // Data contoh tiap fitur ada di database/seeders/Fitur/ dan dijalankan otomatis.
        $this->call(Fitur::classes(database_path('seeders/Fitur'), 'Database\\Seeders\\Fitur'));
    }
}
