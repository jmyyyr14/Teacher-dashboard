<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->integer('waktu_pengerjaan_level1')->default(0)->after('skor_kuis_level1');
            $table->integer('waktu_pengerjaan_level2')->default(0)->after('skor_kuis_level2');
            $table->integer('waktu_pengerjaan_level3')->default(0)->after('skor_kuis_level3');
        });
    }

    public function down()
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->dropColumn(['waktu_pengerjaan_level1', 'waktu_pengerjaan_level2', 'waktu_pengerjaan_level3']);
        });
    }
};
