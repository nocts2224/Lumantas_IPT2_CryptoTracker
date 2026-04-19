<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Coin extends Model
{
    use HasFactory;

    protected $fillable = [
        'symbol',
        'coingecko_id',
        'name',
        'logo_path',
        'current_price',
        'price_change_24h',
        'market_cap',
        'volume_24h',
        'sparkline_7d',
        'price_updated_at',
        'description',
        'is_active',
    ];

    protected $casts = [
        'current_price' => 'decimal:8',
        'price_change_24h' => 'decimal:4',
        'market_cap' => 'decimal:2',
        'volume_24h' => 'decimal:2',
        'sparkline_7d' => 'array',
        'price_updated_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function holdings(): HasMany
    {
        return $this->hasMany(Holding::class);
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(PriceHistory::class);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path ? Storage::url($this->logo_path) : null;
    }

    /**
     * Compact sparkline (downsampled to ~30 points) for table rendering.
     */
    public function getSparklinePointsAttribute(): array
    {
        $data = $this->sparkline_7d ?? [];
        if (empty($data)) return [];

        $count = count($data);
        if ($count <= 30) return array_map('floatval', $data);

        $step = (int) ceil($count / 30);
        $sampled = [];
        for ($i = 0; $i < $count; $i += $step) {
            $sampled[] = (float) $data[$i];
        }
        return $sampled;
    }
}
