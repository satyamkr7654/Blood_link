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
    Schema::create('events', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description')->nullable();
        $table->dateTime('event_date');
        $table->string('venue');
        $table->decimal('latitude', 10, 8)->nullable();
        $table->decimal('longitude', 11, 8)->nullable();
        $table->foreignId('organizer_id')->constrained('users')->onDelete('cascade');
        $table->integer('expected_donors')->default(0);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('events');
}
};
