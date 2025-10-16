<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pakaian', function (Blueprint $table) {
            $table->id(); // id (Primary Key) [cite: 117]
            $table->string('nama_pakaian');
            $table->string('slug')->unique(); // Untuk URL unik [cite: 117]
            $table->string('jenis');
            $table->integer('harga');
            $table->text('deskripsi');
            $table->string('gambar')->nullable(); // Path file gambar
            $table->timestamps(); // created_at dan updated_at [cite: 118]
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pakaian');
    }
};