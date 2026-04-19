@extends('layouts.app')

@section('content')
<a href="{{ route('coins.index') }}" class="text-sm text-[var(--text-mute)] hover:text-white anim-in">
    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
    Back to markets
</a>

<div class="glass rounded-2xl p-8 mt-4 anim-in anim-delay-1">
    <div class="flex flex-col md:flex-row md:items-center gap-4 mb-8">
        @if ($coin->logo_url)
            <img src="{{ $coin->logo_url }}" class="w-16 h-16 rounded-full border border-white/10">
        @else
            <div class="coin-logo" style="width:64px; height:64px; font-size:20px;">{{ substr($coin->symbol, 0, 2) }}</div>
        @endif
        <div>
            <h1 class="text-3xl font-bold">{{ $coin->name }}</h1>
            <div class="flex items-center gap-3 mt-1">
                <p class="text-[var(--text-mute)] mono">{{ $coin->symbol }}</p>
                @if ($coin->is_active)
                    <span class="pill pill-up">Active</span>
                @else
                    <span class="pill pill-neutral">Inactive</span>
                @endif
            </div>
        </div>
        <div class="md:ml-auto md:text-right">
            <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Current Price</p>
            <p class="text-4xl font-bold mono gradient-text" data-count="{{ $coin->current_price }}" data-prefix="$" data-decimals="{{ $coin->current_price >= 1 ? 2 : 6 }}">${{ number_format($coin->current_price, 2) }}</p>
            <div class="mt-1">
                <span class="pill {{ $coin->price_change_24h >= 0 ? 'pill-up' : 'pill-down' }} mono">
                    @if ($coin->price_change_24h >= 0)
                        <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5-5 5 5H7z"/></svg>
                    @else
                        <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M7 14l5 5 5-5H7z"/></svg>
                    @endif
                    {{ number_format(abs($coin->price_change_24h), 2) }}% · 24h
                </span>
            </div>
        </div>
    </div>

    {{-- Market stats row --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8">
        <div class="glass-strong rounded-xl p-4">
            <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Market Cap</p>
            <p class="text-lg font-semibold mono mt-1">${{ number_format($coin->market_cap / 1_000_000_000, 2) }}B</p>
        </div>
        <div class="glass-strong rounded-xl p-4">
            <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Volume 24h</p>
            <p class="text-lg font-semibold mono mt-1">${{ number_format($coin->volume_24h / 1_000_000, 2) }}M</p>
        </div>
        <div class="glass-strong rounded-xl p-4">
            <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Last Updated</p>
            <p class="text-sm font-semibold mono mt-1">
                {{ $coin->price_updated_at ? $coin->price_updated_at->diffForHumans() : '—' }}
            </p>
        </div>
        <div class="glass-strong rounded-xl p-4">
            <p class="text-xs uppercase tracking-wider text-[var(--text-mute)]">Coin ID</p>
            <p class="text-sm font-semibold mono mt-1 truncate">{{ $coin->coingecko_id ?? '—' }}</p>
        </div>
    </div>

    {{-- Price chart --}}
    <div class="mb-6 anim-in anim-delay-2">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h2 class="font-semibold">Price Chart</h2>
                <p class="text-xs text-[var(--text-mute)]">Last 7 days</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-[var(--text-mute)]">
                <div class="w-2 h-2 rounded-full" style="background: {{ $coin->price_change_24h >= 0 ? '#22c55e' : '#f43f5e' }};"></div>
                {{ $coin->symbol }} / USD
            </div>
        </div>
        <div id="coin-chart" style="min-height: 380px;">
            @if ($chartData->count() < 2)
                <div class="flex flex-col items-center justify-center h-80 text-center text-[var(--text-mute)]">
                    <svg class="w-16 h-16 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <p class="text-sm">No chart data yet.</p>
                    <p class="text-xs mt-1">Run <span class="text-white mono">php artisan coins:update-prices</span> to fetch live data.</p>
                </div>
            @endif
        </div>
    </div>

    @if ($coin->description)
        <div class="pt-6 border-t border-white/5">
            <h3 class="text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">About</h3>
            <p class="text-[var(--text-mute)] leading-relaxed">{{ $coin->description }}</p>
        </div>
    @endif
</div>

@push('scripts')
<script>
const chartData = @json($chartData);
const isUp = {{ $coin->price_change_24h >= 0 ? 'true' : 'false' }};
if (chartData.length > 1) {
    new ApexCharts(document.querySelector('#coin-chart'), {
        series: [{ name: '{{ $coin->symbol }} Price', data: chartData.map(p => ({ x: new Date(p.x).getTime(), y: p.y })) }],
        chart: { type: 'area', height: 380, toolbar: { show: false }, foreColor: '#8a8fa3',
                 animations: { enabled: true, speed: 800, animateGradually: { enabled: true, delay: 30 } },
                 fontFamily: 'Inter, sans-serif',
                 zoom: { enabled: true, type: 'x' } },
        colors: [isUp ? '#22c55e' : '#f43f5e'],
        stroke: { curve: 'smooth', width: 2.5 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.0, stops: [0, 100] } },
        dataLabels: { enabled: false },
        grid: { borderColor: 'rgba(255,255,255,0.04)', strokeDashArray: 3 },
        xaxis: { type: 'datetime', axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { fontSize: '11px' } } },
        yaxis: { labels: { formatter: v => '$' + v.toLocaleString('en-US', { maximumFractionDigits: v >= 1 ? 2 : 6 }), style: { fontSize: '11px' } } },
        tooltip: { theme: 'dark', x: { format: 'MMM dd, HH:mm' }, y: { formatter: v => '$' + v.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: v >= 1 ? 2 : 6 }) } },
    }).render();
}
</script>
@endpush
@endsection
