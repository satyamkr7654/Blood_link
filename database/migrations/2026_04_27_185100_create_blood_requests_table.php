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
    Schema::create('blood_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->enum('required_group', ['A+','A-','B+','B-','O+','O-','AB+','AB-']);
        $table->enum('urgency_level', ['emergency', 'urgent', 'planned'])->default('planned');
        $table->enum('status', ['pending', 'fulfilled', 'cancelled'])->default('pending');
        $table->decimal('latitude', 10, 8)->nullable();
        $table->decimal('longitude', 11, 8)->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('blood_requests');
}
};
