<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Holding extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'coin_id',
        'quantity',
        'avg_buy_price',
        'total_invested',
    ];

    protected $casts = [
        'quantity' => 'decimal:8',
        'avg_buy_price' => 'decimal:8',
        'total_invested' => 'decimal:8',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coin(): BelongsTo
    {
        return $this->belongsTo(Coin::class);
    }

    public function getCurrentValueAttribute(): float
    {
        return (float) $this->quantity * (float) ($this->coin?->current_price ?? 0);
    }

    public function getProfitLossAttribute(): float
    {
        return $this->current_value - (float) $this->total_invested;
    }

    public function getProfitLossPercentAttribute(): float
    {
        $invested = (float) $this->total_invested;
        return $invested > 0 ? ($this->profit_loss / $invested) * 100 : 0;
    }
}
