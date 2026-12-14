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
            $table->unsignedBigInteger('kelas_id')->nullable()->after('nama_siswa');
            // Kalau sudah pasti semua data punya kelas_id, bisa hapus nullable
            // $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->dropColumn('kelas_id');
        });
    }
};
