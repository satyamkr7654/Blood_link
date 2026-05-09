<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_bank_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_bank_id')->constrained('blood_banks')->onDelete('cascade');
            $table->enum('record_type', ['donor', 'recipient']);
            $table->string('person_name');
            $table->string('blood_group');
            $table->unsignedInteger('units');
            $table->date('date');
            $table->string('contact')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['blood_bank_id', 'record_type']);
            $table->index(['blood_bank_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_bank_records');
    }
};
