<?php

namespace Database\Seeders;

use App\Models\Coin;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'wallet_address' => 'bc1qadminxyz1234567890abcdefghijklmnop',
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['Admin']);

        $trader = User::firstOrCreate(
            ['email' => 'trader@example.com'],
            [
                'name' => 'Trader Joe',
                'password' => Hash::make('password'),
                'wallet_address' => 'bc1qtraderabcdef1234567890ghijklmnop',
                'email_verified_at' => now(),
            ]
        );
        $trader->syncRoles(['Trader']);

        $viewer = User::firstOrCreate(
            ['email' => 'viewer@example.com'],
            [
                'name' => 'Viewer Val',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $viewer->syncRoles(['Viewer']);

        // Seed some sample transactions for the trader so the dashboard isn't empty.
        $btc = Coin::where('symbol', 'BTC')->first();
        $eth = Coin::where('symbol', 'ETH')->first();
        $sol = Coin::where('symbol', 'SOL')->first();

        if ($btc && $eth && $sol && $trader->transactions()->count() === 0) {
            $samples = [
                ['coin_id' => $btc->id, 'type' => 'buy',  'quantity' => 0.25, 'price_per_unit' => 42000, 'transacted_at' => now()->subMonths(8)],
                ['coin_id' => $btc->id, 'type' => 'buy',  'quantity' => 0.10, 'price_per_unit' => 58000, 'transacted_at' => now()->subMonths(3)],
                ['coin_id' => $eth->id, 'type' => 'buy',  'quantity' => 3.00, 'price_per_unit' => 2200,  'transacted_at' => now()->subMonths(6)],
                ['coin_id' => $eth->id, 'type' => 'sell', 'quantity' => 1.00, 'price_per_unit' => 3300,  'transacted_at' => now()->subMonths(1)],
                ['coin_id' => $sol->id, 'type' => 'buy',  'quantity' => 40.0, 'price_per_unit' => 95.00, 'transacted_at' => now()->subMonths(4)],
            ];
            foreach ($samples as $s) {
                $s['user_id'] = $trader->id;
                $s['total'] = $s['quantity'] * $s['price_per_unit'];
                Transaction::create($s);
            }
        }
    }
}
