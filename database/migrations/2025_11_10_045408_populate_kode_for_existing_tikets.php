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
        // Populate kode for existing tikets
        $tikets = DB::table('tikets')->get();

        foreach ($tikets as $tiket) {
            $kode = 'TKT' . str_pad($tiket->id, 6, '0', STR_PAD_LEFT);
            DB::table('tikets')->where('id', $tiket->id)->update(['kode' => $kode]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is not reversible as it populates data
    }
};
