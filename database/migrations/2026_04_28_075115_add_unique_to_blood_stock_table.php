<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * FIX: blood_stock table mein (blood_bank_id + group_type) unique constraint missing thi.
 * Bina is constraint ke ek blood bank ke liye ek hi blood group ki multiple entries ho sakti thi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blood_stock', function (Blueprint $table) {
            // Pehle existing duplicates hain to unique add karne se pehle ensure karo
            $table->unique(['blood_bank_id', 'group_type'], 'blood_stock_bank_group_unique');
        });
    }

    public function down(): void
    {
        Schema::table('blood_stock', function (Blueprint $table) {
            $table->dropUnique('blood_stock_bank_group_unique');
        });
    }
};
