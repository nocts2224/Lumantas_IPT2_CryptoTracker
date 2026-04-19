<?php

namespace App\Console\Commands;

use App\Services\PriceUpdater;
use Illuminate\Console\Command;

class UpdateCoinPrices extends Command
{
    protected $signature = 'coins:update-prices';

    protected $description = 'Fetch live market data from CoinGecko and update all active coins.';

    public function handle(PriceUpdater $updater): int
    {
        $this->info('Fetching prices from CoinGecko…');
        $result = $updater->updateAll();

        if ($result['updated'] > 0) {
            $this->info("✓ {$result['message']}");
            return self::SUCCESS;
        }

        $this->warn("✗ {$result['message']}");
        return self::FAILURE;
    }
}
