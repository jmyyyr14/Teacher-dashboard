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
            $table->string('tahun_ajaran', 20)->nullable();
            $table->string('semester', 10)->nullable();
        });
    }
    public function down()
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->dropColumn(['tahun_ajaran', 'semester']);
        });
    }
};
