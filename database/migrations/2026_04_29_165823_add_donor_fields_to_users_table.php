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
            $table->boolean('is_donor')->default(false)->after('is_blocked');
            $table->timestamp('donor_registered_at')->nullable()->after('is_donor');
            $table->date('last_donation_at')->nullable()->after('donor_registered_at');
            $table->unsignedInteger('total_donations')->default(0)->after('last_donation_at');
            $table->unsignedInteger('donor_points')->default(0)->after('total_donations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_donor',
                'donor_registered_at',
                'last_donation_at',
                'total_donations',
                'donor_points',
            ]);
        });
    }
};
