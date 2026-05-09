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
        Schema::create('blood_stock_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_stock_id')->constrained('blood_stock')->onDelete('cascade');
            $table->unsignedInteger('units');
            $table->date('expiry_date');
            $table->timestamps();

            $table->index(['expiry_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_stock_batches');
    }
};
