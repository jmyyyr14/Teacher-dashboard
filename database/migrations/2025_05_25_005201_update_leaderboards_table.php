<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->string('kelas')->nullable()->after('nama_siswa');
            $table->integer('skor_game')->default(0)->after('skor');
            $table->integer('skor_kuis')->default(0)->after('skor_game');
        });
    }

    public function down(): void
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->dropColumn(['kelas', 'skor_game', 'skor_kuis']);
        });
    }
};
