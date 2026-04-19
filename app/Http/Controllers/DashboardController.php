<?php

namespace App\Http\Controllers;

use App\Models\Coin;
use App\Models\Holding;
use App\Models\PriceHistory;
use App\Models\Transaction;
use App\Services\PriceUpdater;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Complex query 1: Portfolio breakdown with joins + calculated columns
        $portfolio = Holding::query()
            ->join('coins', 'holdings.coin_id', '=', 'coins.id')
            ->where('holdings.user_id', $userId)
            ->where('holdings.quantity', '>', 0)
            ->select([
                'holdings.id',
                'coins.id as coin_id',
                'coins.symbol',
                'coins.name',
                'coins.logo_path',
                'coins.current_price',
                'coins.price_change_24h',
                'coins.sparkline_7d',
                'holdings.quantity',
                'holdings.avg_buy_price',
                'holdings.total_invested',
                DB::raw('(holdings.quantity * coins.current_price) as current_value'),
                DB::raw('(holdings.quantity * coins.current_price - holdings.total_invested) as profit_loss'),
                DB::raw('CASE WHEN holdings.total_invested > 0
                         THEN ((holdings.quantity * coins.current_price - holdings.total_invested) / holdings.total_invested) * 100
                         ELSE 0 END as profit_loss_percent'),
            ])
            ->orderByDesc('current_value')
            ->get();

        $totals = [
            'invested' => (float) $portfolio->sum('total_invested'),
            'current_value' => (float) $portfolio->sum('current_value'),
            'profit_loss' => (float) $portfolio->sum('profit_loss'),
            'holdings_count' => $portfolio->count(),
        ];
        $totals['profit_loss_percent'] = $totals['invested'] > 0
            ? ($totals['profit_loss'] / $totals['invested']) * 100
            : 0;

        // Complex query 2: Aggregate transaction stats in one query
        $stats = Transaction::where('user_id', $userId)
            ->selectRaw('COUNT(*) as total_tx')
            ->selectRaw("SUM(CASE WHEN type = 'buy' THEN total ELSE 0 END) as total_bought")
            ->selectRaw("SUM(CASE WHEN type = 'sell' THEN total ELSE 0 END) as total_sold")
            ->selectRaw("SUM(CASE WHEN type = 'buy' THEN 1 ELSE 0 END) as buy_count")
            ->selectRaw("SUM(CASE WHEN type = 'sell' THEN 1 ELSE 0 END) as sell_count")
            ->first();

        $topPerformers = $portfolio->sortByDesc('profit_loss_percent')->take(3);

        $recentTransactions = Transaction::with('coin')
            ->where('user_id', $userId)
            ->latest('transacted_at')
            ->take(5)
            ->get();

        // Live market data for the ticker tape
        $tickerCoins = Coin::where('is_active', true)
            ->orderByDesc('market_cap')
            ->take(10)
            ->get();

        // Portfolio allocation for donut chart
        $allocation = $portfolio->map(fn($p) => [
            'symbol' => $p->symbol,
            'value' => (float) $p->current_value,
        ])->values();

        // Portfolio value over time (approximated from price history)
        $portfolioHistory = $this->buildPortfolioHistory($userId);

        return view('dashboard.index', compact(
            'portfolio',
            'totals',
            'stats',
            'topPerformers',
            'recentTransactions',
            'tickerCoins',
            'allocation',
            'portfolioHistory'
        ));
    }

    /**
     * Manual price refresh triggered by the dashboard button (AJAX).
     */
    public function refreshPrices(PriceUpdater $updater): JsonResponse
    {
        $result = $updater->updateAll();
        return response()->json($result);
    }

    /**
     * Portfolio-value-over-time series derived from price_histories joined
     * against current holdings. We approximate past values by multiplying
     * each snapshot's price by the user's CURRENT holding quantity.
     * (True historical accuracy would require event-sourcing every tx,
     * which is overkill for a mini capstone.)
     */
    private function buildPortfolioHistory(int $userId): array
    {
        $holdings = Holding::where('user_id', $userId)
            ->where('quantity', '>', 0)
            ->pluck('quantity', 'coin_id');

        if ($holdings->isEmpty()) return [];

        // Fetch the last 48 hours of price history for these coins
        $history = PriceHistory::whereIn('coin_id', $holdings->keys())
            ->where('recorded_at', '>=', now()->subHours(48))
            ->orderBy('recorded_at')
            ->get();

        // Group by approximate 30-minute buckets to keep chart smooth
        $buckets = [];
        foreach ($history as $row) {
            $bucketKey = $row->recorded_at->format('Y-m-d H:') . str_pad(
                (string) (floor($row->recorded_at->minute / 30) * 30), 2, '0', STR_PAD_LEFT
            );
            if (! isset($buckets[$bucketKey])) {
                $buckets[$bucketKey] = ['time' => $bucketKey, 'value' => 0, 'seen' => []];
            }
            // Use the latest price per coin within the bucket
            if (! isset($buckets[$bucketKey]['seen'][$row->coin_id])) {
                $buckets[$bucketKey]['seen'][$row->coin_id] = (float) $row->price;
            } else {
                $buckets[$bucketKey]['seen'][$row->coin_id] = (float) $row->price;
            }
        }

        // Compute portfolio value per bucket
        $series = [];
        foreach ($buckets as $bucket) {
            $total = 0;
            foreach ($bucket['seen'] as $coinId => $price) {
                $total += $price * (float) ($holdings[$coinId] ?? 0);
            }
            $series[] = [
                'x' => $bucket['time'],
                'y' => round($total, 2),
            ];
        }

        return $series;
    }
}
