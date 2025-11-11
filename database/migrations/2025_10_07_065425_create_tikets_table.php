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
        Schema::create('tikets', function (Blueprint $table) {
            $table->string('kode_tiket', 20)->primary();
            $table->integer('id_tiket_order');
            $table->integer('id_tiket_tersedia');
            $table->datetime('tanggal_pembelian');
            $table->decimal('harga_yang_dibayarkan', 10, 2);
            $table->boolean('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tikets');
    }
};
