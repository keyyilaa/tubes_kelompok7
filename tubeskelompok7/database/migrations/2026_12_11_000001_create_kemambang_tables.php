<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
        });

        // Pengaturan umum taman (jam buka, harga, alamat, kuota, fasilitas).
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('ticket_orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();          // dipakai di URL agar tidak bisa ditebak
            $table->string('order_code')->unique();       // T-0312
            $table->string('ticket_code')->nullable()->unique(); // KMB-4821, terbit setelah lunas
            $table->string('name');
            $table->string('contact');
            $table->date('visit_date');
            $table->unsignedInteger('adult_qty')->default(0);
            $table->unsignedInteger('child_qty')->default(0);
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('total');
            $table->string('payment_method')->nullable(); // qris, gopay, ovo, ..., va_bca
            $table->string('payment_status')->default('unpaid'); // unpaid, pending, paid, expired, cancelled
            $table->json('payment_data')->nullable();     // nomor VA, string QR, deeplink, dsb.
            $table->string('gateway_ref')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();
            $table->index(['visit_date', 'payment_status']);
        });

        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->string('location');
            $table->text('description');
            $table->string('photo_path')->nullable();
            $table->string('status')->default('baru'); // baru, diproses, selesai
            $table->text('reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('detail')->nullable();
            $table->dateTime('starts_at');
            $table->string('status')->default('aktif'); // aktif, draf
            $table->timestamps();
        });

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
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('ticket_orders');
        Schema::dropIfExists('settings');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
