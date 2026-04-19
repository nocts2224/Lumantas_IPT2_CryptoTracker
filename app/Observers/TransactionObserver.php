<?php

namespace App\Observers;

use App\Mail\LargeTransactionAlert;
use App\Mail\TransactionRecorded;
use App\Models\Holding;
use App\Models\Transaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class TransactionObserver
{
    /**
     * Threshold above which an additional alert email is dispatched.
     */
    private const LARGE_TRANSACTION_THRESHOLD = 10_000;

    public function created(Transaction $transaction): void
    {
        $this->rebuildHolding($transaction->user_id, $transaction->coin_id);

        try {
            // Fires for EVERY transaction (required by project spec).
            // Because the mailable implements ShouldQueue, this dispatches
            // a job to the queue rather than sending inline.
            Mail::to($transaction->user->email)
                ->send(new TransactionRecorded($transaction));

            // Additional alert for large-value transactions.
            // Delayed by 5 seconds to avoid Mailtrap's rate limit when
            // two emails fire back-to-back from the same observer.
            if ((float) $transaction->total >= self::LARGE_TRANSACTION_THRESHOLD) {
                Mail::to($transaction->user->email)
                    ->later(now()->addSeconds(5), new LargeTransactionAlert($transaction));
            }
        } catch (\Throwable $e) {
            Log::warning('Transaction email dispatch failed: ' . $e->getMessage());
        }
    }

    public function updated(Transaction $transaction): void
    {
        $this->rebuildHolding($transaction->user_id, $transaction->coin_id);

        if ($transaction->wasChanged('coin_id')) {
            $this->rebuildHolding($transaction->user_id, $transaction->getOriginal('coin_id'));
        }
    }

    public function deleted(Transaction $transaction): void
    {
        $this->rebuildHolding($transaction->user_id, $transaction->coin_id);
    }

    /**
     * Rebuild the holding row for a (user, coin) pair from scratch based on
     * all their transactions, walking chronologically with average-cost basis.
     */
    private function rebuildHolding(int $userId, int $coinId): void
    {
        $txs = Transaction::where('user_id', $userId)
            ->where('coin_id', $coinId)
            ->orderBy('transacted_at')
            ->orderBy('id')
            ->get();

        $quantity = 0.0;
        $totalInvested = 0.0;

        foreach ($txs as $tx) {
            if ($tx->type === 'buy') {
                $quantity += (float) $tx->quantity;
                $totalInvested += (float) $tx->total;
            } else {
                $avg = $quantity > 0 ? $totalInvested / $quantity : 0;
                $sellQty = min((float) $tx->quantity, $quantity);
                $quantity -= $sellQty;
                $totalInvested -= $sellQty * $avg;
                if ($quantity <= 0) {
                    $quantity = 0;
                    $totalInvested = 0;
                }
            }
        }

        $avgBuyPrice = $quantity > 0 ? $totalInvested / $quantity : 0;

        Holding::updateOrCreate(
            ['user_id' => $userId, 'coin_id' => $coinId],
            [
                'quantity' => $quantity,
                'avg_buy_price' => $avgBuyPrice,
                'total_invested' => $totalInvested,
            ]
        );
    }
}