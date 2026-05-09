<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * FIX: Orphan 'requests' table drop kar rahe hain.
 * Yeh table galti se create hua tha — actual table 'blood_requests' hai
 * jo BloodRequest model use karta hai.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('requests');
    }

    public function down(): void
    {
        // Down mein recreate karna zaruri nahi — yeh table kabhi use nahi hoti thi
    }
};
