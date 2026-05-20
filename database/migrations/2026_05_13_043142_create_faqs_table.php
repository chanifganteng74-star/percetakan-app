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
        // Fungsi ini akan membuat tabel 'faqs' di database
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question'); // Kolom untuk pertanyaan
            $table->text('answer');     // Kolom untuk jawaban (text lebih panjang dari string)
            $table->timestamps();       // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Fungsi ini untuk menghapus tabel jika migrasi di-rollback
        Schema::dropIfExists('faqs');
    }
};