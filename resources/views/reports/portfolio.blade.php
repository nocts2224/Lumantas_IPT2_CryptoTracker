@extends('layouts.app')

@section('content')
<div class="flex items-end justify-between mb-8 flex-wrap gap-4">
    <div>
        <p class="text-sm text-[var(--text-mute)] mb-1">Generated {{ now()->format('F d, Y · H:i') }}</p>
        <h1 class="text-3xl md:text-4xl font-bold tracking-tight">Portfolio <span class="gradient-text">Report</span></h1>
    </div>
    <a href="{{ route('reports.portfolio.pdf') }}" class="btn-primary px-5 py-2.5 rounded-xl text-sm flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Download PDF
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="glass rounded-2xl p-5">
        <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Invested</p>
        <p class="text-2xl font-bold mono mt-2">${{ number_format($totals['invested'], 2) }}</p>
    </div>
    <div class="glass rounded-2xl p-5">
        <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Value</p>
        <p class="text-2xl font-bold mono mt-2">${{ number_format($totals['current_value'], 2) }}</p>
    </div>
    <div class="glass rounded-2xl p-5">
        <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">P/L</p>
        <p class="text-2xl font-bold mono mt-2 {{ $totals['profit_loss'] >= 0 ? 'text-green-400' : 'text-rose-400' }}">
            {{ $totals['profit_loss'] >= 0 ? '+' : '' }}${{ number_format($totals['profit_loss'], 2) }}
        </p>
    </div>
    <div class="glass rounded-2xl p-5">
        <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Return</p>
        <p class="text-2xl font-bold mono mt-2 {{ $totals['profit_loss_percent'] >= 0 ? 'text-green-400' : 'text-rose-400' }}">
            {{ $totals['profit_loss_percent'] >= 0 ? '+' : '' }}{{ number_format($totals['profit_loss_percent'], 2) }}%
        </p>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 glass rounded-2xl overflow-hidden">
        <div class="p-5">
            <h2 class="font-semibold">Holdings Breakdown</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="crypto-table">
                <thead><tr>
                    <th>Asset</th><th class="text-right">Qty</th><th class="text-right">Avg Cost</th>
                    <th class="text-right">Price</th><th class="text-right">Value</th><th class="text-right">P/L %</th>
                </tr></thead>
                <tbody>
                    @forelse ($portfolio as $p)
                    <tr>
                        <td><div class="flex items-center gap-3"><div class="coin-logo">{{ substr($p->symbol, 0, 2) }}</div><div><div class="font-semibold">{{ $p->name }}</div><div class="text-xs text-[var(--text-mute)] mono">{{ $p->symbol }}</div></div></div></td>
                        <td class="text-right mono">{{ rtrim(rtrim(number_format($p->quantity, 8), '0'), '.') }}</td>
                        <td class="text-right mono text-[var(--text-mute)]">${{ number_format($p->avg_buy_price, 2) }}</td>
                        <td class="text-right mono">${{ number_format($p->current_price, 2) }}</td>
                        <td class="text-right mono font-semibold">${{ number_format($p->current_value, 2) }}</td>
                        <td class="text-right"><span class="pill {{ $p->profit_loss_percent >= 0 ? 'pill-up' : 'pill-down' }} mono">{{ $p->profit_loss_percent >= 0 ? '+' : '' }}{{ number_format($p->profit_loss_percent, 2) }}%</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-12 text-[var(--text-mute)]">No holdings to report.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <div class="glass rounded-2xl p-5">
            <h2 class="font-semibold mb-4">Transaction Summary</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-[var(--text-mute)]">Total</span><span class="mono font-semibold">{{ $stats->total_tx ?? 0 }}</span></div>
                <div class="flex justify-between"><span class="text-[var(--text-mute)]">Total Bought</span><span class="mono text-green-400">${{ number_format($stats->total_bought ?? 0, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-[var(--text-mute)]">Total Sold</span><span class="mono text-rose-400">${{ number_format($stats->total_sold ?? 0, 2) }}</span></div>
            </div>
        </div>
        <div class="glass rounded-2xl p-5">
            <h2 class="font-semibold mb-4">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.563 6.697a3 3 0 00-5.753-3 3 3 0 00-5.81 3 3.997 3.997 0 01-1.25 7.56A4 4 0 1016 6.5c-.5-1-1-2.5-1-2.5M6 18a6 6 0 100-12"/></svg>
                Top Performers
            </h2>
            @foreach ($topPerformers as $p)
            <div class="flex items-center justify-between py-2 text-sm">
                <span class="font-medium">{{ $p->symbol }}</span>
                <span class="mono text-green-400">+{{ number_format($p->profit_loss_percent, 1) }}%</span>
            </div>
            @endforeach
        </div>
        @if ($worstPerformers->count())
        <div class="glass rounded-2xl p-5">
            <h2 class="font-semibold mb-4">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                Worst Performers
            </h2>
            @foreach ($worstPerformers as $p)
            <div class="flex items-center justify-between py-2 text-sm">
                <span class="font-medium">{{ $p->symbol }}</span>
                <span class="mono {{ $p->profit_loss_percent < 0 ? 'text-rose-400' : 'text-green-400' }}">{{ $p->profit_loss_percent >= 0 ? '+' : '' }}{{ number_format($p->profit_loss_percent, 1) }}%</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
