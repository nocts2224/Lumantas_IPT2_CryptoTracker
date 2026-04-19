<?php

namespace App\Services;

use App\Models\Coin;
use App\Models\PriceHistory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PriceUpdater
{
    private const COINGECKO_URL = 'https://api.coingecko.com/api/v3/coins/markets';

    /**
     * Fetch latest market data for all active coins and update the database.
     *
     * @return array{updated: int, failed: int, message: string}
     */
    public function updateAll(): array
    {
        $coins = Coin::where('is_active', true)
            ->whereNotNull('coingecko_id')
            ->get();

        if ($coins->isEmpty()) {
            return ['updated' => 0, 'failed' => 0, 'message' => 'No active coins with a coingecko_id to update.'];
        }

        $ids = $coins->pluck('coingecko_id')->implode(',');

        try {
            $response = Http::timeout(15)
                ->acceptJson()
                ->get(self::COINGECKO_URL, [
                    'vs_currency' => 'usd',
                    'ids' => $ids,
                    'order' => 'market_cap_desc',
                    'per_page' => 100,
                    'page' => 1,
                    'sparkline' => 'true',
                    'price_change_percentage' => '24h',
                ]);

            if (! $response->successful()) {
                Log::warning('CoinGecko API returned non-2xx', ['status' => $response->status()]);
                return ['updated' => 0, 'failed' => $coins->count(), 'message' => "API error: HTTP {$response->status()}"];
            }

            $payload = $response->json();
            $updated = 0;

            foreach ($payload as $row) {
                $coin = $coins->firstWhere('coingecko_id', $row['id']);
                if (! $coin) continue;

                $coin->update([
                    'current_price' => $row['current_price'] ?? 0,
                    'price_change_24h' => $row['price_change_percentage_24h'] ?? 0,
                    'market_cap' => $row['market_cap'] ?? 0,
                    'volume_24h' => $row['total_volume'] ?? 0,
                    'sparkline_7d' => $row['sparkline_in_7d']['price'] ?? null,
                    'price_updated_at' => now(),
                ]);

                // Snapshot the current price into price history for our own charts.
                PriceHistory::create([
                    'coin_id' => $coin->id,
                    'price' => $row['current_price'] ?? 0,
                    'recorded_at' => now(),
                ]);

                $updated++;
            }

            return [
                'updated' => $updated,
                'failed' => $coins->count() - $updated,
                'message' => "Updated {$updated} coin(s) from CoinGecko.",
            ];
        } catch (\Throwable $e) {
            Log::error('PriceUpdater failed: ' . $e->getMessage());
            return ['updated' => 0, 'failed' => $coins->count(), 'message' => 'API unreachable: ' . $e->getMessage()];
        }
    }
}
