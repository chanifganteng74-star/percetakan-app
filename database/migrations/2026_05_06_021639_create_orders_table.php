<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
    $table->id();

    $table->string('nama_customer');
    $table->string('no_hp')->nullable(); // optional tapi bagus

    $table->float('panjang');
    $table->float('lebar');

    $table->integer('harga'); // tetap ada (buat admin)

    $table->enum('status', ['menunggu','diproses','selesai'])
          ->default('menunggu');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
