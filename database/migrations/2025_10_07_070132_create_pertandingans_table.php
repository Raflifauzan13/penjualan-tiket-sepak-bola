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
        Schema::create('pertandingans', function (Blueprint $table) {
            $table->id();
            $table->string('tim_home', 50);
            $table->string('tim_away', 50);
            $table->string('nama_stadium', 100);
            $table->dateTime('tanggal_dan_waktu');
            $table->dateTime('early_bird_start');
            $table->dateTime('early_bird_end');
            $table->dateTime('normal_sale_start');
            $table->dateTime('normal_sale_end');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pertandingans');
    }
};
