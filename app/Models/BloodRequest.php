<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
    protected $table = 'blood_requests';
    
    protected $fillable = [
        'user_id', 'blood_bank_id', 'required_group', 'urgency_level',
        'status', 'latitude', 'longitude', 'notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bloodBank()
    {
        return $this->belongsTo(BloodBank::class, 'blood_bank_id');
    }
}