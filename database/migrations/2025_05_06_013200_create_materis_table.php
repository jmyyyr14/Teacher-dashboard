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
        Schema::create('materis', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255); // Menambahkan batasan panjang 255 karakter pada judul materi
            $table->text('deskripsi')->nullable(); // Deskripsi opsional
            $table->string('file_path')->nullable(); // Path file (kalau upload PDF/video)
            $table->timestamps();
        });

        // Tambahkan indeks pada kolom judul jika ingin mempercepat pencarian
        Schema::table('materis', function (Blueprint $table) {
            $table->index('judul'); // Indeks pada judul
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};
