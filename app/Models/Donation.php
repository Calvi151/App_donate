<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'campaign_id',
        'user_id',
        'amount',
        'message',
        'is_anonymous',  // TAMBAHKAN INI
        'status'
    ];

    protected $casts = [
        'amount' => 'integer',
        'is_anonymous' => 'boolean',  // TAMBAHKAN INI
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Event untuk auto-update current_amount
    protected static function booted()
    {
        // Ketika donation dibuat
        static::created(function ($donation) {
            $donation->campaign->updateCurrentAmount();
        });

        // Ketika donation diupdate (misal amount berubah)
        static::updated(function ($donation) {
            $donation->campaign->updateCurrentAmount();
        });

        // Ketika donation dihapus
        static::deleted(function ($donation) {
            $donation->campaign->updateCurrentAmount();
        });
    }
}