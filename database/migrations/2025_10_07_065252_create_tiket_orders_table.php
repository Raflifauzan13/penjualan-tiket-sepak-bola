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
        Schema::create('tiket_orders', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->dateTime('order_date');
            $table->string('payment_method', 50);
            $table->string('payment_status', 20);
            $table->decimal('total_amount', 10 , 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tiket_orders');
    }
};
