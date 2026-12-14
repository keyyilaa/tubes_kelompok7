<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// FITUR 4: Peta Denah
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('map_points', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('label')->nullable();       // label singkat di peta
            $table->string('category');                // wahana, fasilitas
            $table->string('icon')->default('pin');    // ticket, camera, pin, info, parking
            $table->string('note')->nullable();        // "Pintu masuk · 40 m"
            $table->decimal('x', 5, 2);                // posisi dalam persen (0-100)
            $table->decimal('y', 5, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('map_points');
    }
};
