@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('transactions.index') }}" class="text-sm text-[var(--text-mute)] hover:text-white">← Back</a>

    <div class="glass rounded-2xl p-8 mt-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <span class="pill {{ $transaction->type === 'buy' ? 'pill-up' : 'pill-down' }} mb-3">{{ $transaction->type }}</span>
                <h1 class="text-3xl font-bold mt-3">{{ $transaction->coin->name }}</h1>
                <p class="text-[var(--text-mute)] mono">{{ $transaction->coin->symbol }}</p>
            </div>
            <a href="{{ route('transactions.receipt', $transaction) }}" class="btn-ghost px-4 py-2 rounded-lg text-sm">Download Receipt</a>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="glass-strong rounded-xl p-4">
                <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Quantity</p>
                <p class="text-xl font-bold mono mt-1">{{ rtrim(rtrim(number_format($transaction->quantity, 8), '0'), '.') }}</p>
            </div>
            <div class="glass-strong rounded-xl p-4">
                <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Price / unit</p>
                <p class="text-xl font-bold mono mt-1">${{ number_format($transaction->price_per_unit, 2) }}</p>
            </div>
            <div class="glass-strong rounded-xl p-4 col-span-2">
                <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Total</p>
                <p class="text-3xl font-bold mono gradient-text mt-1">${{ number_format($transaction->total, 2) }}</p>
            </div>
        </div>

        <div class="space-y-2 text-sm pt-4 border-t border-white/5">
            <div class="flex justify-between"><span class="text-[var(--text-mute)]">Date</span><span class="mono">{{ $transaction->transacted_at->format('F d, Y') }}</span></div>
            <div class="flex justify-between"><span class="text-[var(--text-mute)]">User</span><span>{{ $transaction->user->name }}</span></div>
            @if ($transaction->notes)
                <div class="pt-3"><p class="text-[var(--text-mute)] text-xs uppercase tracking-wider mb-1">Notes</p><p>{{ $transaction->notes }}</p></div>
            @endif
        </div>
    </div>
</div>
@endsection
