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
    Schema::create('blood_stock', function (Blueprint $table) {
        $table->id();
        $table->foreignId('blood_bank_id')->constrained('blood_banks')->onDelete('cascade');
        $table->enum('group_type', ['A+','A-','B+','B-','O+','O-','AB+','AB-']);
        $table->integer('units_available')->default(0);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('blood_stock');
}
};
