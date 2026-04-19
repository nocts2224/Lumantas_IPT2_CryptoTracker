@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 gap-4 anim-in">
    <div>
        <p class="text-sm text-[var(--text-mute)] mb-1">Welcome back, {{ auth()->user()->name }}</p>
        <h1 class="text-3xl md:text-4xl font-bold tracking-tight">Portfolio <span class="gradient-text">Overview</span></h1>
    </div>
    <div class="flex gap-3 flex-wrap">
        <button id="refresh-prices-btn" class="btn-ghost px-4 py-2.5 rounded-xl text-sm flex items-center gap-2">
            <svg class="w-4 h-4" id="refresh-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            <span id="refresh-label">Refresh Prices</span>
        </button>
        @hasanyrole('Admin|Trader')
        <a href="{{ route('transactions.create') }}" class="btn-primary px-5 py-2.5 rounded-xl text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            New Transaction
        </a>
        @endhasanyrole
        <a href="{{ route('reports.portfolio.pdf') }}" class="btn-ghost px-5 py-2.5 rounded-xl text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17v3a2 2 0 002 2h14a2 2 0 002-2v-3"/></svg>
            Export PDF
        </a>
    </div>
</div>

{{-- KPI cards with animated counters --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
    <div class="glass rounded-2xl p-5 lift anim-in anim-delay-1">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Portfolio Value</span>
            <div class="live-dot"></div>
        </div>
        <p class="text-3xl font-bold mono" data-count="{{ $totals['current_value'] }}" data-prefix="$" data-decimals="2">$0.00</p>
        @php $pct = $totals['profit_loss_percent']; @endphp
        <div class="mt-3">
            <span class="pill {{ $pct >= 0 ? 'pill-up' : 'pill-down' }}">
                @if ($pct >= 0)
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                @else
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 13l5 5m0 0l5-5m-5 5V6"/></svg>
                @endif
                {{ number_format(abs($pct), 2) }}%
            </span>
            <span class="text-xs text-[var(--text-mute)] ml-2">all-time</span>
        </div>
    </div>

    <div class="glass rounded-2xl p-5 lift anim-in anim-delay-2">
        <span class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Total Invested</span>
        <p class="text-3xl font-bold mono mt-2" data-count="{{ $totals['invested'] }}" data-prefix="$" data-decimals="2">$0.00</p>
        <p class="text-xs text-[var(--text-mute)] mt-3">Capital deployed</p>
    </div>

    <div class="glass rounded-2xl p-5 lift anim-in anim-delay-3">
        <span class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Unrealized P/L</span>
        <p class="text-3xl font-bold mono mt-2 {{ $totals['profit_loss'] >= 0 ? 'text-green-400' : 'text-rose-400' }}"
           data-count="{{ $totals['profit_loss'] }}" data-prefix="$" data-decimals="2">$0.00</p>
        <p class="text-xs text-[var(--text-mute)] mt-3">Mark-to-market gains</p>
    </div>

    <div class="glass rounded-2xl p-5 lift anim-in anim-delay-4">
        <span class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Active Positions</span>
        <p class="text-3xl font-bold mono mt-2" data-count="{{ $totals['holdings_count'] }}" data-decimals="0">0</p>
        <p class="text-xs text-[var(--text-mute)] mt-3">{{ $stats->total_tx ?? 0 }} transactions recorded</p>
    </div>
</div>

{{-- Charts row: big portfolio area chart + allocation donut --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
    <div class="xl:col-span-2 glass rounded-2xl p-5 anim-in anim-delay-2">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-semibold">Portfolio Value</h2>
                <p class="text-xs text-[var(--text-mute)] mt-0.5">Last 48 hours · updates as prices refresh</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-[var(--text-mute)]">
                <div class="w-2 h-2 rounded-full bg-violet-400"></div> Value (USD)
            </div>
        </div>
        <div id="portfolio-chart" style="min-height: 280px;">
            @if (empty($portfolioHistory))
                <div class="flex flex-col items-center justify-center h-64 text-center text-[var(--text-mute)]">
                    <svg class="w-16 h-16 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <p class="text-sm">No price history yet.</p>
                    <p class="text-xs mt-1">Click <span class="text-white">Refresh Prices</span> a few times to start collecting data.</p>
                </div>
            @endif
        </div>
    </div>

    <div class="glass rounded-2xl p-5 anim-in anim-delay-3">
        <h2 class="font-semibold mb-1">Allocation</h2>
        <p class="text-xs text-[var(--text-mute)] mb-4">By current value</p>
        <div id="allocation-chart" style="min-height: 280px;">
            @if ($allocation->isEmpty())
                <div class="flex items-center justify-center h-64 text-center text-[var(--text-mute)] text-sm">
                    No holdings yet
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Holdings table with sparklines --}}
<div class="glass rounded-2xl overflow-hidden mb-8 anim-in anim-delay-3">
    <div class="p-5 flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-lg">Your Holdings</h2>
            <p class="text-xs text-[var(--text-mute)] mt-0.5">Positions ranked by current value</p>
        </div>
        <a href="{{ route('coins.index') }}" class="text-xs text-[var(--text-mute)] hover:text-white">View markets →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="crypto-table">
            <thead>
                <tr>
                    <th>Asset</th>
                    <th class="text-right">Holdings</th>
                    <th class="text-right">Avg Cost</th>
                    <th class="text-right">Price</th>
                    <th>7d</th>
                    <th class="text-right">24h</th>
                    <th class="text-right">Value</th>
                    <th class="text-right">P/L</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($portfolio as $row)
                @php
                    $spark = $row->sparkline_7d ?? [];
                    // Raw joined query returns this as a JSON string; normalize to array.
                    if (is_string($spark)) {
                        $spark = json_decode($spark, true) ?? [];
                    }
                    $sparkPoints = [];
                    if (is_array($spark) && !empty($spark)) {
                        $count = count($spark);
                        $step = max(1, (int) ceil($count / 30));
                        for ($i = 0; $i < $count; $i += $step) $sparkPoints[] = (float) $spark[$i];
                    }
                @endphp
                <tr>
                    <td>
                        <a href="{{ route('coins.show', $row->coin_id) }}" class="flex items-center gap-3 hover:opacity-80">
                            <div class="coin-logo">{{ substr($row->symbol, 0, 2) }}</div>
                            <div>
                                <div class="font-semibold">{{ $row->name }}</div>
                                <div class="text-xs text-[var(--text-mute)] mono">{{ $row->symbol }}</div>
                            </div>
                        </a>
                    </td>
                    <td class="text-right mono">{{ rtrim(rtrim(number_format($row->quantity, 8), '0'), '.') }}</td>
                    <td class="text-right mono text-[var(--text-mute)]">${{ number_format($row->avg_buy_price, 2) }}</td>
                    <td class="text-right mono">${{ number_format($row->current_price, 2) }}</td>
                    <td>
                        <div class="sparkline" data-spark='@json($sparkPoints)' data-up="{{ ($row->price_change_24h ?? 0) >= 0 ? '1' : '0' }}"></div>
                    </td>
                    <td class="text-right mono text-xs {{ ($row->price_change_24h ?? 0) >= 0 ? 'text-green-400' : 'text-rose-400' }}">
                        {{ ($row->price_change_24h ?? 0) >= 0 ? '+' : '' }}{{ number_format($row->price_change_24h ?? 0, 2) }}%
                    </td>
                    <td class="text-right mono font-semibold">${{ number_format($row->current_value, 2) }}</td>
                    <td class="text-right">
                        <div class="mono {{ $row->profit_loss >= 0 ? 'text-green-400' : 'text-rose-400' }} font-semibold">
                            {{ $row->profit_loss >= 0 ? '+' : '' }}${{ number_format(abs($row->profit_loss), 2) }}
                        </div>
                        <div class="text-xs {{ $row->profit_loss_percent >= 0 ? 'text-green-400/70' : 'text-rose-400/70' }} mono">
                            @if ($row->profit_loss_percent >= 0)
                                <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5-5 5 5H7z"/></svg>
                            @else
                                <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M7 14l5 5 5-5H7z"/></svg>
                            @endif
                            {{ number_format(abs($row->profit_loss_percent), 2) }}%
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-12 text-[var(--text-mute)]">
                        <div class="text-sm">No positions yet.</div>
                        @hasanyrole('Admin|Trader')
                        <a href="{{ route('transactions.create') }}" class="text-[#a78bfa] text-sm mt-2 inline-block hover:text-white">Record your first transaction →</a>
                        @endhasanyrole
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Bottom grid: top performers + recent activity --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="glass rounded-2xl p-5 anim-in anim-delay-4">
        <h2 class="font-semibold flex items-center gap-2 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.563 6.697a3 3 0 00-5.753-3 3 3 0 00-5.81 3 3.997 3.997 0 01-1.25 7.56A4 4 0 1016 6.5c-.5-1-1-2.5-1-2.5M6 18a6 6 0 100-12"/></svg>
            Top Performers
        </h2>
        <div class="space-y-3">
            @forelse ($topPerformers as $p)
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="coin-logo" style="width:32px; height:32px; font-size:11px;">{{ substr($p->symbol, 0, 2) }}</div>
                    <div>
                        <div class="text-sm font-medium">{{ $p->symbol }}</div>
                        <div class="text-xs text-[var(--text-mute)] mono">${{ number_format($p->current_value, 2) }}</div>
                    </div>
                </div>
                <span class="pill {{ $p->profit_loss_percent >= 0 ? 'pill-up' : 'pill-down' }} mono">
                    {{ $p->profit_loss_percent >= 0 ? '+' : '' }}{{ number_format($p->profit_loss_percent, 1) }}%
                </span>
            </div>
            @empty
            <p class="text-sm text-[var(--text-mute)]">No data yet.</p>
            @endforelse
        </div>
    </div>

    <div class="glass rounded-2xl p-5 anim-in anim-delay-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold">Recent Activity</h2>
            <a href="{{ route('transactions.index') }}" class="text-xs text-[var(--text-mute)] hover:text-white">All →</a>
        </div>
        <div class="space-y-3">
            @forelse ($recentTransactions as $tx)
            <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-2">
                    <span class="pill {{ $tx->type === 'buy' ? 'pill-up' : 'pill-down' }}">{{ $tx->type }}</span>
                    <span class="font-medium">{{ $tx->coin->symbol }}</span>
                </div>
                <div class="text-right">
                    <div class="mono">${{ number_format($tx->total, 2) }}</div>
                    <div class="text-xs text-[var(--text-mute)]">{{ $tx->transacted_at->diffForHumans() }}</div>
                </div>
            </div>
            @empty
            <p class="text-sm text-[var(--text-mute)]">No activity yet.</p>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
// ── Portfolio value chart (area) ──────────────────────────
const portfolioData = @json($portfolioHistory ?? []);
if (portfolioData.length > 1) {
    new ApexCharts(document.querySelector('#portfolio-chart'), {
        series: [{ name: 'Value', data: portfolioData.map(p => ({ x: new Date(p.x).getTime(), y: p.y })) }],
        chart: { type: 'area', height: 280, toolbar: { show: false }, foreColor: '#8a8fa3',
                 animations: { enabled: true, easing: 'easeout', speed: 800 }, fontFamily: 'Inter, sans-serif' },
        colors: ['#7c5cff'],
        stroke: { curve: 'smooth', width: 2 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.0, stops: [0, 100], colorStops: [
            { offset: 0, color: '#7c5cff', opacity: 0.5 },
            { offset: 100, color: '#22d3ee', opacity: 0 }
        ] } },
        dataLabels: { enabled: false },
        grid: { borderColor: 'rgba(255,255,255,0.04)', strokeDashArray: 3 },
        xaxis: { type: 'datetime', axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { fontSize: '11px' } } },
        yaxis: { labels: { formatter: v => '$' + v.toLocaleString('en-US', { maximumFractionDigits: 0 }), style: { fontSize: '11px' } } },
        tooltip: { theme: 'dark', x: { format: 'MMM dd, HH:mm' }, y: { formatter: v => '$' + v.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) } },
    }).render();
}

// ── Allocation donut ───────────────────────────────────
const alloc = @json($allocation ?? []);
if (alloc.length) {
    new ApexCharts(document.querySelector('#allocation-chart'), {
        series: alloc.map(a => parseFloat(a.value)),
        labels: alloc.map(a => a.symbol),
        chart: { type: 'donut', height: 280, foreColor: '#8a8fa3', fontFamily: 'Inter, sans-serif',
                 animations: { enabled: true, speed: 700 } },
        colors: ['#7c5cff', '#22d3ee', '#34d399', '#f59e0b', '#f43f5e', '#a78bfa', '#60a5fa', '#fb923c', '#4ade80', '#e879f9'],
        stroke: { colors: ['rgba(7,8,13,1)'], width: 2 },
        dataLabels: { enabled: false },
        legend: { position: 'bottom', labels: { colors: '#8a8fa3' }, fontSize: '12px', markers: { width: 8, height: 8, radius: 99 } },
        plotOptions: { pie: { donut: { size: '70%', labels: { show: true,
            name: { show: true, color: '#8a8fa3', fontSize: '12px', offsetY: -5 },
            value: { show: true, color: '#e7e9f0', fontSize: '20px', fontWeight: 700, formatter: v => '$' + parseFloat(v).toLocaleString('en-US', { maximumFractionDigits: 0 }) },
            total: { show: true, label: 'Total', color: '#8a8fa3', formatter: w => '$' + w.globals.seriesTotals.reduce((a,b)=>a+b,0).toLocaleString('en-US', { maximumFractionDigits: 0 }) }
        } } } },
        tooltip: { theme: 'dark', y: { formatter: v => '$' + v.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) } },
    }).render();
}

// ── Sparklines in the holdings table ───────────────────
document.querySelectorAll('.sparkline').forEach(el => {
    const data = JSON.parse(el.dataset.spark || '[]');
    if (!data.length) return;
    const up = el.dataset.up === '1';
    new ApexCharts(el, {
        series: [{ data }],
        chart: { type: 'area', height: 28, width: 90, sparkline: { enabled: true }, animations: { enabled: false } },
        stroke: { curve: 'smooth', width: 1.5 },
        colors: [up ? '#22c55e' : '#f43f5e'],
        fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0 } },
        tooltip: { enabled: false },
    }).render();
});

// ── Refresh prices button ──────────────────────────────
document.getElementById('refresh-prices-btn').addEventListener('click', async function() {
    const btn = this;
    const icon = document.getElementById('refresh-icon');
    const label = document.getElementById('refresh-label');

    btn.disabled = true;
    label.textContent = 'Fetching…';
    icon.outerHTML = '<span class="spinner" id="refresh-icon"></span>';

    try {
        const res = await fetch('{{ route('prices.refresh') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
        });
        const data = await res.json();

        if (data.updated > 0) {
            window.toast(`✔ ${data.message}`, 'success');
            setTimeout(() => location.reload(), 800);
        } else {
            window.toast(`✘ ${data.message}`, 'error');
            btn.disabled = false;
            label.textContent = 'Refresh Prices';
            document.getElementById('refresh-icon').outerHTML = '<svg class="w-4 h-4" id="refresh-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>';
        }
    } catch (e) {
        window.toast('Network error: ' + e.message, 'error');
        btn.disabled = false;
        label.textContent = 'Refresh Prices';
    }
});
</script>
@endpush
@endsection