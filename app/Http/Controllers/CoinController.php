<?php

namespace App\Http\Controllers;

use App\Models\Coin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;

class CoinController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:Admin', except: ['index', 'show']),
        ];
    }

    public function index()
    {
        $coins = Coin::orderByDesc('market_cap')->orderBy('symbol')->paginate(20);
        return view('coins.index', compact('coins'));
    }

    public function create()
    {
        return view('coins.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'symbol' => 'required|string|max:16|unique:coins,symbol',
            'coingecko_id' => 'nullable|string|max:64',
            'name' => 'required|string|max:255',
            'current_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('coins', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        Coin::create($data);

        return redirect()->route('coins.index')->with('status', 'Coin created.');
    }

    public function show(Coin $coin)
    {
        // Pull last 7 days of price history for the detail-page chart
        $history = $coin->priceHistories()
            ->where('recorded_at', '>=', now()->subDays(7))
            ->orderBy('recorded_at')
            ->get(['price', 'recorded_at']);

        $chartData = $history->map(fn($h) => [
            'x' => $h->recorded_at->toIso8601String(),
            'y' => (float) $h->price,
        ]);

        // Fall back to the CoinGecko 7-day sparkline if we haven't collected
        // enough local history yet.
        if ($chartData->count() < 2 && ! empty($coin->sparkline_7d)) {
            $points = $coin->sparkline_7d;
            $step = intdiv(7 * 24 * 3600, max(count($points) - 1, 1));
            $start = now()->subDays(7);
            $chartData = collect($points)->map(function ($price, $i) use ($start, $step) {
                return [
                    'x' => $start->copy()->addSeconds($i * $step)->toIso8601String(),
                    'y' => (float) $price,
                ];
            });
        }

        return view('coins.show', compact('coin', 'chartData'));
    }

    public function edit(Coin $coin)
    {
        return view('coins.edit', compact('coin'));
    }

    public function update(Request $request, Coin $coin)
    {
        $data = $request->validate([
            'symbol' => 'required|string|max:16|unique:coins,symbol,' . $coin->id,
            'coingecko_id' => 'nullable|string|max:64',
            'name' => 'required|string|max:255',
            'current_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($coin->logo_path) {
                Storage::disk('public')->delete($coin->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('coins', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        $coin->update($data);

        return redirect()->route('coins.index')->with('status', 'Coin updated.');
    }

    public function destroy(Coin $coin)
    {
        if ($coin->logo_path) {
            Storage::disk('public')->delete($coin->logo_path);
        }
        $coin->delete();

        return redirect()->route('coins.index')->with('status', 'Coin deleted.');
    }
}
