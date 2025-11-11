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
        Schema::table('tiket_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('selected_tiket_tersedia_id')->nullable()->after('total_amount');
            $table->foreign('selected_tiket_tersedia_id')->references('id')->on('tiket_tersedias');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tiket_orders', function (Blueprint $table) {
            $table->dropForeign(['selected_tiket_tersedia_id']);
            $table->dropColumn('selected_tiket_tersedia_id');
        });
    }
};
