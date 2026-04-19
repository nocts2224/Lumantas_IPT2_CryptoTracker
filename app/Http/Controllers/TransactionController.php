<?php

namespace App\Http\Controllers;

use App\Models\Coin;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // Only Admin & Trader can create/destroy; Viewer can only list/view.
            new Middleware('role:Admin|Trader', except: ['index', 'show']),
        ];
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Transaction::with('coin', 'user')
            ->orderByDesc('transacted_at')
            ->orderByDesc('id');

        // Non-admins see only their own transactions
        if (! $user->hasRole('Admin')) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('coin_id')) {
            $query->where('coin_id', $request->coin_id);
        }

        $transactions = $query->paginate(15)->withQueryString();
        $coins = Coin::where('is_active', true)->orderBy('symbol')->get();

        return view('transactions.index', compact('transactions', 'coins'));
    }

    public function create()
    {
        $coins = Coin::where('is_active', true)->orderBy('symbol')->get();
        return view('transactions.create', compact('coins'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'coin_id' => 'required|exists:coins,id',
            'type' => 'required|in:buy,sell',
            'quantity' => 'required|numeric|min:0.00000001',
            'price_per_unit' => 'required|numeric|min:0',
            'transacted_at' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        $data['user_id'] = Auth::id();
        $data['total'] = $data['quantity'] * $data['price_per_unit'];

        Transaction::create($data);

        return redirect()->route('transactions.index')->with('status', 'Transaction recorded.');
    }

    public function show(Transaction $transaction)
    {
        $this->authorizeAccess($transaction);
        $transaction->load('coin', 'user');
        return view('transactions.show', compact('transaction'));
    }

    public function destroy(Transaction $transaction)
    {
        $this->authorizeAccess($transaction);
        $transaction->delete();
        return redirect()->route('transactions.index')->with('status', 'Transaction deleted.');
    }

    private function authorizeAccess(Transaction $transaction): void
    {
        $user = Auth::user();
        if (! $user->hasRole('Admin') && $transaction->user_id !== $user->id) {
            abort(403);
        }
    }
}
