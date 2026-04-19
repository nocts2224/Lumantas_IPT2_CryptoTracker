@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('transactions.index') }}" class="text-sm text-[var(--text-mute)] hover:text-white">← Back</a>
        <h1 class="text-3xl font-bold tracking-tight mt-2">New Transaction</h1>
    </div>

    <form method="POST" action="{{ route('transactions.store') }}" class="glass rounded-2xl p-6 space-y-5">
        @csrf
        {{-- Buy/Sell toggle --}}
        <div class="grid grid-cols-2 gap-2 p-1 glass-strong rounded-xl">
            <label class="cursor-pointer">
                <input type="radio" name="type" value="buy" class="peer sr-only" {{ old('type', 'buy') === 'buy' ? 'checked' : '' }}>
                <div class="text-center py-2.5 rounded-lg text-sm font-semibold peer-checked:bg-gradient-to-r peer-checked:from-green-500/20 peer-checked:to-emerald-500/20 peer-checked:text-green-300 peer-checked:shadow-[inset_0_0_0_1px_rgba(34,197,94,0.4)] text-[var(--text-mute)]">
                    BUY
                </div>
            </label>
            <label class="cursor-pointer">
                <input type="radio" name="type" value="sell" class="peer sr-only" {{ old('type') === 'sell' ? 'checked' : '' }}>
                <div class="text-center py-2.5 rounded-lg text-sm font-semibold peer-checked:bg-gradient-to-r peer-checked:from-rose-500/20 peer-checked:to-red-500/20 peer-checked:text-rose-300 peer-checked:shadow-[inset_0_0_0_1px_rgba(244,63,94,0.4)] text-[var(--text-mute)]">
                    SELL
                </div>
            </label>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Coin</label>
            <select name="coin_id" class="input w-full rounded-lg px-4 py-2.5" required>
                <option value="">Select a coin…</option>
                @foreach ($coins as $c)
                    <option value="{{ $c->id }}" @selected(old('coin_id') == $c->id)>{{ $c->symbol }} — {{ $c->name }} (${{ number_format($c->current_price, 2) }})</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Quantity</label>
                <input type="number" step="0.00000001" name="quantity" class="input w-full rounded-lg px-4 py-2.5 mono" value="{{ old('quantity') }}" placeholder="0.00" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Price / unit (USD)</label>
                <input type="number" step="0.00000001" name="price_per_unit" class="input w-full rounded-lg px-4 py-2.5 mono" value="{{ old('price_per_unit') }}" placeholder="0.00" required>
            </div>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Date</label>
            <input type="date" name="transacted_at" class="input w-full rounded-lg px-4 py-2.5 mono" value="{{ old('transacted_at', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Notes (optional)</label>
            <textarea name="notes" rows="2" class="input w-full rounded-lg px-4 py-2.5">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-3 pt-3 border-t border-white/5">
            <button class="btn-primary px-6 py-2.5 rounded-xl text-sm">Record Transaction</button>
            <a href="{{ route('transactions.index') }}" class="btn-ghost px-6 py-2.5 rounded-xl text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection
