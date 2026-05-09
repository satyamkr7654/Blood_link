<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodBankRating extends Model
{
    protected $fillable = [
        'blood_bank_id', 'user_id', 'rating', 'review',
    ];

    public function bloodBank()
    {
        return $this->belongsTo(BloodBank::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
