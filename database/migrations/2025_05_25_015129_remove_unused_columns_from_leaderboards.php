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
        Schema::table('leaderboards', function (Blueprint $table) {
            // Pastikan kolomnya memang ada sebelum di-drop, biar aman
            if (Schema::hasColumn('leaderboards', 'skor')) {
                $table->dropColumn('skor');
            }
            if (Schema::hasColumn('leaderboards', 'waktu_main')) {
                $table->dropColumn('waktu_main');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            // Tambahkan kembali jika rollback
            $table->integer('skor')->default(0);
            $table->timestamp('waktu_main')->nullable();
        });
    }
};
