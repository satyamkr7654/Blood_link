<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterBankTransfer extends Model
{
    protected $fillable = [
        'from_bank_id', 'to_bank_id', 'blood_group',
        'units_requested', 'units_sent', 'status', 'message',
    ];

    public function fromBank()
    {
        return $this->belongsTo(BloodBank::class, 'from_bank_id');
    }

    public function toBank()
    {
        return $this->belongsTo(BloodBank::class, 'to_bank_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
