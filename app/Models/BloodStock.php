<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BloodStock extends Model
{
    protected $table = 'blood_stock';
    protected $fillable = ['blood_bank_id', 'group_type', 'units_available'];

    protected function casts(): array
    {
        return [
            'units_available' => 'integer',
        ];
    }

    public function bloodBank()
    {
        return $this->belongsTo(BloodBank::class);
    }

    public function batches()
    {
        return $this->hasMany(BloodStockBatch::class, 'blood_stock_id');
    }
}