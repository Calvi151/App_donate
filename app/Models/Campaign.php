<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'description',
        'target_amount',
        'current_amount',
        'image',
        'status'
    ];

    protected $casts = [
        'target_amount' => 'integer',
        'current_amount' => 'integer',
    ];

    protected $attributes = [
        'current_amount' => 0,
        'status' => 'active'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function donations() {
        return $this->hasMany(Donation::class);
    }

    // TAMBAHKAN METHOD INI
    /**
     * Update current_amount berdasarkan total donations
     */
    public function updateCurrentAmount()
    {
        $this->current_amount = $this->donations()->sum('amount');
        $this->save();
    }

    /**
     * Accessor untuk persentase progress
     */
    public function getProgressPercentageAttribute()
    {
        if ($this->target_amount == 0) {
            return 0;
        }
        return min(100, round(($this->current_amount / $this->target_amount) * 100, 2));
    }

    /**
     * Accessor untuk sisa target
     */
    public function getRemainingAmountAttribute()
    {
        return max(0, $this->target_amount - $this->current_amount);
    }

    /**
     * Check apakah target sudah tercapai
     */
    public function isTargetReached()
    {
        return $this->current_amount >= $this->target_amount;
    }
}