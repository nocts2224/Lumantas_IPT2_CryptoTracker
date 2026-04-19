@extends('layouts.app')

@section('content')
<div class="flex items-end justify-between mb-8 flex-wrap gap-4">
    <div>
        <p class="text-sm text-[var(--text-mute)] mb-1">History</p>
        <h1 class="text-3xl md:text-4xl font-bold tracking-tight">Transactions</h1>
    </div>
    @hasanyrole('Admin|Trader')
    <a href="{{ route('transactions.create') }}" class="btn-primary px-5 py-2.5 rounded-xl text-sm">+ New</a>
    @endhasanyrole
</div>

{{-- Filters --}}
<form method="GET" class="glass rounded-2xl p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[140px]">
        <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-1.5">Type</label>
        <select name="type" class="input w-full rounded-lg px-3 py-2 text-sm">
            <option value="">All</option>
            <option value="buy" @selected(request('type') === 'buy')>Buy</option>
            <option value="sell" @selected(request('type') === 'sell')>Sell</option>
        </select>
    </div>
    <div class="flex-1 min-w-[160px]">
        <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-1.5">Coin</label>
        <select name="coin_id" class="input w-full rounded-lg px-3 py-2 text-sm">
            <option value="">All coins</option>
            @foreach ($coins as $c)
                <option value="{{ $c->id }}" @selected(request('coin_id') == $c->id)>{{ $c->symbol }} — {{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn-ghost px-4 py-2 rounded-lg text-sm">Filter</button>
    @if (request()->hasAny(['type', 'coin_id']))
        <a href="{{ route('transactions.index') }}" class="text-xs text-[var(--text-mute)] hover:text-white">Clear</a>
    @endif
</form>

<div class="glass rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="crypto-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Coin</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $tx)
                <tr>
                    <td class="mono text-sm">{{ $tx->transacted_at->format('M d, Y') }}</td>
                    <td><span class="pill {{ $tx->type === 'buy' ? 'pill-up' : 'pill-down' }}">{{ $tx->type }}</span></td>
                    <td class="font-medium">{{ $tx->coin->symbol }}</td>
                    <td class="text-right mono">{{ rtrim(rtrim(number_format($tx->quantity, 8), '0'), '.') }}</td>
                    <td class="text-right mono text-[var(--text-mute)]">${{ number_format($tx->price_per_unit, 2) }}</td>
                    <td class="text-right mono font-semibold">${{ number_format($tx->total, 2) }}</td>
                    <td class="text-right">
                        <div class="inline-flex gap-2">
                            <a href="{{ route('transactions.receipt', $tx) }}" class="btn-ghost px-3 py-1.5 rounded-lg text-xs">PDF</a>
                            <a href="{{ route('transactions.show', $tx) }}" class="btn-ghost px-3 py-1.5 rounded-lg text-xs">View</a>
                            @hasanyrole('Admin|Trader')
                            <form method="POST" action="{{ route('transactions.destroy', $tx) }}" class="inline" onsubmit="return confirm('Delete this transaction? Holdings will be recalculated.')">
                                @csrf @method('DELETE')
                                <button class="btn-danger px-3 py-1.5 rounded-lg text-xs">Delete</button>
                            </form>
                            @endhasanyrole
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-12 text-[var(--text-mute)]">No transactions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-white/5">{{ $transactions->links() }}</div>
</div>
@endsection
