<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inter_bank_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_bank_id')->constrained('blood_banks')->onDelete('cascade');
            $table->foreignId('to_bank_id')->constrained('blood_banks')->onDelete('cascade');
            $table->string('blood_group');
            $table->unsignedInteger('units_requested');
            $table->unsignedInteger('units_sent')->default(0);
            $table->enum('status', ['pending', 'accepted', 'declined', 'cancelled'])->default('pending');
            $table->text('message')->nullable();
            $table->timestamps();

            $table->index(['to_bank_id', 'status']);
            $table->index(['from_bank_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inter_bank_transfers');
    }
};
