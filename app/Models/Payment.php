<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
    'donation_id',
    'method',
    'payment_code',
    'status'
];

public function donation() {
    return $this->belongsTo(Donation::class);
}

}
