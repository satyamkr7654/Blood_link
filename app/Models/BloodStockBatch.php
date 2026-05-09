<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodStockBatch extends Model
{
    protected $fillable = [
        'blood_stock_id',
        'units',
        'expiry_date',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
        ];
    }

    public function stock()
    {
        return $this->belongsTo(BloodStock::class, 'blood_stock_id');
    }
}
