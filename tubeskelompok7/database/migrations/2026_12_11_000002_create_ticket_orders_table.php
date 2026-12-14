<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// FITUR 1: Penjualan Tiket
return new class extends Migration
{
    public function up(): void
    {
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
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_orders');
    }
};
