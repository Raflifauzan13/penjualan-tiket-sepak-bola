<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, convert boolean values to string values
        DB::statement("UPDATE tikets SET status = CASE WHEN status = 1 THEN 'belum terpakai' WHEN status = 0 THEN 'terpakai' ELSE 'belum terpakai' END");

        Schema::table('tikets', function (Blueprint $table) {
            $table->string('status')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Convert string values back to boolean values
        DB::statement("UPDATE tikets SET status = CASE WHEN status = 'belum terpakai' THEN 1 WHEN status = 'terpakai' THEN 0 ELSE 1 END");

        Schema::table('tikets', function (Blueprint $table) {
            $table->boolean('status')->change();
        });
    }
};
