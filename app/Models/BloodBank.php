<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodBank extends Model
{
    protected $fillable = [
        'user_id', 'name', 'address',
        'latitude', 'longitude',
        'contact', 'is_verified', 'license_number'
    ];

    protected $appends = ['average_rating', 'total_ratings'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bloodStock()
    {
        return $this->hasMany(BloodStock::class);
    }

    public function stockBatches()
    {
        return $this->hasManyThrough(
            BloodStockBatch::class,
            BloodStock::class,
            'blood_bank_id',
            'blood_stock_id',
            'id',
            'id'
        );
    }

    public function ratings()
    {
        return $this->hasMany(BloodBankRating::class);
    }

    public function records()
    {
        return $this->hasMany(BloodBankRecord::class);
    }

    public function incomingTransfers()
    {
        return $this->hasMany(InterBankTransfer::class, 'to_bank_id');
    }

    public function outgoingTransfers()
    {
        return $this->hasMany(InterBankTransfer::class, 'from_bank_id');
    }

    /**
     * Average rating rounded to 1 decimal, e.g. 4.3
     */
    public function getAverageRatingAttribute(): float
    {
        return round($this->ratings()->avg('rating') ?? 0, 1);
    }

    /**
     * Total number of ratings
     */
    public function getTotalRatingsAttribute(): int
    {
        return $this->ratings()->count();
    }
}