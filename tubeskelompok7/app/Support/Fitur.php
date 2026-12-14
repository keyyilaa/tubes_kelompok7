<?php

namespace App\Support;

/**
 * Bantu bagian bersama (fondasi) menyesuaikan diri dengan fitur yang sudah terpasang.
 *
 * Tiap fitur cukup MENAMBAH file baru; file fondasi tidak perlu diubah:
 * - routes/fitur/*.php                     -> dimuat otomatis oleh routes/web.php
 * - app/Providers/Fitur/*.php              -> didaftarkan otomatis oleh AppServiceProvider
 * - database/seeders/Fitur/*.php           -> dijalankan otomatis oleh DatabaseSeeder
 * - resources/views/admin/dashboard/...    -> kartu dashboard dimuat otomatis
 * Menu, tombol, dan tautan ke sebuah fitur hanya tampil bila route-nya ada (Route::has).
 */
class Fitur
{
    /** Daftar nama view di sebuah folder, urut menurut nama file (01-..., 02-...). */
    public static function views(string $folder): array
    {
        $dir = resource_path('views/'.str_replace('.', '/', $folder));
        $files = glob($dir.'/*.blade.php') ?: [];
        sort($files);

        return array_map(fn ($f) => $folder.'.'.basename($f, '.blade.php'), $files);
    }

    /** Nama kelas di sebuah folder app/ atau database/, misalnya semua provider fitur. */
    public static function classes(string $dir, string $namespace): array
    {
        $files = glob($dir.'/*.php') ?: [];
        sort($files);

        return array_map(fn ($f) => $namespace.'\\'.basename($f, '.php'), $files);
    }
}
