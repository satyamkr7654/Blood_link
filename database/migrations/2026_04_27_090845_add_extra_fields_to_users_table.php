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
    Schema::table('users', function (Blueprint $table) {
        $table->enum('role', ['admin', 'blood_bank', 'user'])->default('user')->after('email');
        $table->enum('blood_group', ['A+','A-','B+','B-','O+','O-','AB+','AB-'])->nullable()->after('role');
        $table->string('phone')->nullable()->after('blood_group');
        $table->decimal('latitude', 10, 8)->nullable()->after('phone');
        $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
        $table->boolean('is_verified')->default(false)->after('longitude');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'blood_group', 'phone', 'latitude', 'longitude', 'is_verified']);
    });
}
};
