<?php

namespace Database\Seeders;

use App\Models\Coin;
use Illuminate\Database\Seeder;

class CoinSeeder extends Seeder
{
    public function run(): void
    {
        // coingecko_id values come from https://api.coingecko.com/api/v3/coins/list
        $coins = [
            ['symbol' => 'BTC', 'coingecko_id' => 'bitcoin', 'name' => 'Bitcoin', 'current_price' => 68500.00, 'description' => 'The first and largest cryptocurrency by market capitalization.'],
            ['symbol' => 'ETH', 'coingecko_id' => 'ethereum', 'name' => 'Ethereum', 'current_price' => 3450.75, 'description' => 'Decentralized platform for smart contracts and dApps.'],
            ['symbol' => 'SOL', 'coingecko_id' => 'solana', 'name' => 'Solana', 'current_price' => 172.30, 'description' => 'High-performance blockchain supporting builders around the world.'],
            ['symbol' => 'ADA', 'coingecko_id' => 'cardano', 'name' => 'Cardano', 'current_price' => 0.58, 'description' => 'Proof-of-stake blockchain platform.'],
            ['symbol' => 'XRP', 'coingecko_id' => 'ripple', 'name' => 'XRP', 'current_price' => 0.62, 'description' => 'Digital payment protocol for financial institutions.'],
            ['symbol' => 'DOGE', 'coingecko_id' => 'dogecoin', 'name' => 'Dogecoin', 'current_price' => 0.16, 'description' => 'The original meme cryptocurrency.'],
            ['symbol' => 'DOT', 'coingecko_id' => 'polkadot', 'name' => 'Polkadot', 'current_price' => 7.25, 'description' => 'Multi-chain platform connecting blockchains.'],
            ['symbol' => 'MATIC', 'coingecko_id' => 'matic-network', 'name' => 'Polygon', 'current_price' => 0.85, 'description' => 'Ethereum scaling and infrastructure development.'],
            ['symbol' => 'AVAX', 'coingecko_id' => 'avalanche-2', 'name' => 'Avalanche', 'current_price' => 35.20, 'description' => 'Layer 1 blockchain optimized for DeFi and enterprise apps.'],
            ['symbol' => 'LINK', 'coingecko_id' => 'chainlink', 'name' => 'Chainlink', 'current_price' => 14.80, 'description' => 'Decentralized oracle network for smart contracts.'],
        ];

        foreach ($coins as $c) {
            Coin::updateOrCreate(
                ['symbol' => $c['symbol']],
                array_merge($c, ['is_active' => true])
            );
        }
    }
}
