<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceHistory extends Model
{
    protected $fillable = ['coin_id', 'price', 'recorded_at'];

    protected $casts = [
        'price' => 'decimal:8',
        'recorded_at' => 'datetime',
    ];

    public $timestamps = false;

    public function coin(): BelongsTo
    {
        return $this->belongsTo(Coin::class);
    }
}
