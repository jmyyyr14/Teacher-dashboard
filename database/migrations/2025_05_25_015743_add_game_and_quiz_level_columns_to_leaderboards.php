<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->integer('skor_game_level1')->default(0);
            $table->integer('skor_game_level2')->default(0);
            $table->integer('skor_game_level3')->default(0);
            $table->integer('skor_kuis_level1')->default(0);
            $table->integer('skor_kuis_level2')->default(0);
            $table->integer('skor_kuis_level3')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->dropColumn([
                'skor_game_level1',
                'skor_game_level2',
                'skor_game_level3',
                'skor_kuis_level1',
                'skor_kuis_level2',
                'skor_kuis_level3'
            ]);
        });
    }
};
