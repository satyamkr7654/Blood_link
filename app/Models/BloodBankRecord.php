<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodBankRecord extends Model
{
    protected $fillable = [
        'blood_bank_id', 'record_type', 'person_name',
        'blood_group', 'units', 'date', 'contact', 'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function bloodBank()
    {
        return $this->belongsTo(BloodBank::class);
    }
}
