<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Meridian Tracker' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.0/dist/apexcharts.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/countup.js@2.8.0/dist/countUp.umd.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-0: #07080d;
            --bg-1: #0d0f16;
            --bg-2: #12151f;
            --border: rgba(255,255,255,0.06);
            --border-strong: rgba(255,255,255,0.12);
            --accent: #7c5cff;
            --accent-2: #22d3ee;
            --success: #22c55e;
            --danger: #f43f5e;
            --text-mute: #8a8fa3;
        }
        html, body { background: var(--bg-0); }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: #e7e9f0;
            background:
                radial-gradient(1200px 600px at 80% -100px, rgba(124,92,255,0.18), transparent 60%),
                radial-gradient(900px 500px at -10% 10%, rgba(34,211,238,0.12), transparent 60%),
                var(--bg-0);
            min-height: 100vh;
            overflow-x: hidden;
        }
        .mono { font-family: 'JetBrains Mono', monospace; font-feature-settings: "tnum"; }
        .glass {
            background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
            border: 1px solid var(--border);
            backdrop-filter: blur(12px);
        }
        .glass-strong {
            background: linear-gradient(180deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02));
            border: 1px solid var(--border-strong);
        }
        .gradient-text {
            background: linear-gradient(135deg, #a78bfa 0%, #22d3ee 50%, #34d399 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .btn-primary {
            background: linear-gradient(135deg, #7c5cff 0%, #22d3ee 100%);
            color: white; font-weight: 600;
            transition: all .2s ease;
            box-shadow: 0 0 0 1px rgba(124,92,255,0.3), 0 8px 30px -10px rgba(124,92,255,0.5);
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 0 0 1px rgba(124,92,255,0.5), 0 12px 40px -10px rgba(124,92,255,0.7); }
        .btn-primary:disabled { opacity: 0.6; cursor: wait; transform: none; }
        .btn-ghost {
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border-strong);
            color: #e7e9f0;
            transition: all .2s;
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.2); }
        .btn-danger {
            background: rgba(244,63,94,0.1);
            border: 1px solid rgba(244,63,94,0.3);
            color: #fda4af;
        }
        .btn-danger:hover { background: rgba(244,63,94,0.2); }
        .input {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border-strong);
            color: #e7e9f0;
            transition: all .15s;
        }
        .input:focus {
            outline: none; border-color: rgba(124,92,255,0.6);
            box-shadow: 0 0 0 3px rgba(124,92,255,0.15);
        }
        .input::placeholder { color: #545a6e; }
        .pill {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px; border-radius: 999px;
            font-size: 11px; font-weight: 600; letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .pill-up { background: rgba(34,197,94,0.12); color: #4ade80; border: 1px solid rgba(34,197,94,0.3); }
        .pill-down { background: rgba(244,63,94,0.12); color: #fb7185; border: 1px solid rgba(244,63,94,0.3); }
        .pill-neutral { background: rgba(255,255,255,0.05); color: #9ca3af; border: 1px solid var(--border-strong); }
        .nav-link {
            color: var(--text-mute);
            padding: 8px 14px; border-radius: 10px;
            font-weight: 500; font-size: 14px;
            transition: all .15s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .nav-link:hover { color: #e7e9f0; background: rgba(255,255,255,0.04); }
        .nav-link.active {
            color: #e7e9f0;
            background: rgba(124,92,255,0.12);
            box-shadow: inset 0 0 0 1px rgba(124,92,255,0.3);
        }
        table.crypto-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        table.crypto-table th {
            text-align: left; font-size: 11px; font-weight: 600;
            letter-spacing: 0.06em; text-transform: uppercase;
            color: var(--text-mute);
            padding: 12px 16px; border-bottom: 1px solid var(--border);
        }
        table.crypto-table td {
            padding: 14px 16px; border-bottom: 1px solid var(--border);
            font-size: 14px;
        }
        table.crypto-table tr:last-child td { border-bottom: none; }
        table.crypto-table tbody tr { transition: background .15s; }
        table.crypto-table tbody tr:hover { background: rgba(255,255,255,0.02); }
        .coin-logo {
            width: 36px; height: 36px; border-radius: 999px;
            background: linear-gradient(135deg, #1f2333, #0d0f16);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 12px;
            border: 1px solid var(--border-strong);
            flex-shrink: 0;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.4); }
        }
        .live-dot {
            width: 6px; height: 6px; border-radius: 999px;
            background: #22c55e; box-shadow: 0 0 8px #22c55e;
            animation: pulse-dot 2s infinite;
        }

        /* ── Ticker tape ─────────────────────────────── */
        .ticker-wrap {
            overflow: hidden;
            border-bottom: 1px solid var(--border);
            background: rgba(13, 15, 22, 0.6);
            backdrop-filter: blur(8px);
            padding: 10px 0;
            mask-image: linear-gradient(to right, transparent, black 5%, black 95%, transparent);
        }
        .ticker-track {
            display: inline-flex;
            gap: 40px;
            animation: ticker-scroll 60s linear infinite;
            white-space: nowrap;
        }
        .ticker-wrap:hover .ticker-track { animation-play-state: paused; }
        @keyframes ticker-scroll {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }
        .ticker-item {
            display: inline-flex; align-items: center; gap: 10px;
            font-size: 13px;
        }
        .ticker-symbol { font-weight: 700; letter-spacing: 0.02em; }
        .ticker-price { font-family: 'JetBrains Mono', monospace; font-weight: 600; }
        .ticker-change { font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 600; }

        /* ── Entrance animations ─────────────────────── */
        @keyframes fade-up {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .anim-in { animation: fade-up .5s ease-out both; }
        .anim-delay-1 { animation-delay: .05s; }
        .anim-delay-2 { animation-delay: .10s; }
        .anim-delay-3 { animation-delay: .15s; }
        .anim-delay-4 { animation-delay: .20s; }
        .anim-delay-5 { animation-delay: .25s; }

        /* ── Price flash ─────────────────────────────── */
        @keyframes flash-up   { 0% { background: rgba(34,197,94,0.25); } 100% { background: transparent; } }
        @keyframes flash-down { 0% { background: rgba(244,63,94,0.25); } 100% { background: transparent; } }
        .flash-up   { animation: flash-up 1.2s ease-out; }
        .flash-down { animation: flash-down 1.2s ease-out; }

        /* ── Sparkline ───────────────────────────────── */
        .sparkline { width: 90px; height: 28px; display: inline-block; }

        /* ── Spinner ────────────────────────────────── */
        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner {
            width: 14px; height: 14px;
            border: 2px solid rgba(255,255,255,0.2);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: inline-block; vertical-align: middle;
        }

        /* ── Toast ──────────────────────────────────── */
        .toast {
            position: fixed; bottom: 24px; right: 24px; z-index: 100;
            padding: 14px 20px; border-radius: 12px;
            background: linear-gradient(180deg, rgba(13,15,22,0.98), rgba(13,15,22,0.95));
            border: 1px solid var(--border-strong);
            box-shadow: 0 20px 60px -20px rgba(0,0,0,0.8);
            font-size: 14px; max-width: 360px;
            animation: fade-up .3s ease-out;
        }
        .toast.toast-success { border-left: 3px solid #22c55e; }
        .toast.toast-error   { border-left: 3px solid #f43f5e; }

        /* ── Hover lift on cards ─────────────────────── */
        .lift { transition: transform .2s ease, border-color .2s ease; }
        .lift:hover { transform: translateY(-2px); border-color: rgba(255,255,255,0.15); }

        /* ── Scrollbar ───────────────────────────────── */
        ::-webkit-scrollbar { width: 10px; height: 10px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.15); }
    </style>
</head>
<body>
    @auth
    <nav class="glass sticky top-0 z-40" style="border-top: none; border-left: none; border-right: none;">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-lg">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #7c5cff, #22d3ee);">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <span>Meridian</span>
                    <span class="text-xs font-normal text-[var(--text-mute)] hidden sm:inline">/ Tracker</span>
                </a>
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">Transactions</a>
                    <a href="{{ route('coins.index') }}" class="nav-link {{ request()->routeIs('coins.*') ? 'active' : '' }}">Markets</a>
                    <a href="{{ route('reports.portfolio') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">Reports</a>
                    @role('Admin')
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
                    @endrole
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 text-xs text-[var(--text-mute)]">
                    <div class="live-dot"></div> Live
                </div>
                <div class="glass-strong px-3 py-1.5 rounded-lg text-xs">
                    <span class="text-[var(--text-mute)]">Role</span>
                    <span class="ml-1 font-semibold gradient-text">{{ auth()->user()->roles->first()->name ?? 'User' }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="btn-ghost px-3 py-1.5 rounded-lg text-xs">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    {{-- Live ticker tape --}}
    @isset($tickerCoins)
    @if($tickerCoins->count())
    <div class="ticker-wrap">
        <div class="ticker-track">
            @for ($loop_i = 0; $loop_i < 2; $loop_i++)
                @foreach ($tickerCoins as $tc)
                    <div class="ticker-item">
                        <span class="ticker-symbol">{{ $tc->symbol }}</span>
                        <span class="ticker-price">${{ number_format($tc->current_price, $tc->current_price >= 1 ? 2 : 4) }}</span>
                        <span class="ticker-change {{ $tc->price_change_24h >= 0 ? 'text-green-400' : 'text-rose-400' }}">
                            @if ($tc->price_change_24h >= 0)
                                <svg class="w-3 h-3 inline mr-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5-5 5 5H7z"/></svg>
                            @else
                                <svg class="w-3 h-3 inline mr-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M7 14l5 5 5-5H7z"/></svg>
                            @endif
                            {{ number_format(abs($tc->price_change_24h), 2) }}%
                        </span>
                    </div>
                @endforeach
            @endfor
        </div>
    </div>
    @endif
    @endisset
    @endauth

    <main class="max-w-7xl mx-auto px-6 py-8">
        @if (session('status'))
            <div class="mb-6 glass rounded-xl px-4 py-3 flex items-center gap-3 anim-in" style="border-color: rgba(34,197,94,0.3);">
                <div class="w-2 h-2 rounded-full bg-green-400"></div>
                <p class="text-sm">{{ session('status') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 glass rounded-xl px-4 py-3 anim-in" style="border-color: rgba(244,63,94,0.3);">
                <ul class="text-sm text-rose-300 space-y-1">
                    @foreach ($errors->all() as $error)<li>• {{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="max-w-7xl mx-auto px-6 py-8 text-center text-xs text-[var(--text-mute)]">
        <p>Meridian Tracker — live prices via CoinGecko. Built with Laravel {{ app()->version() }}.</p>
    </footer>

    {{-- Global toast helper --}}
    <script>
        window.toast = function(message, type = 'success') {
            const el = document.createElement('div');
            el.className = 'toast toast-' + type;
            el.innerHTML = message;
            document.body.appendChild(el);
            setTimeout(() => { el.style.opacity = '0'; el.style.transform = 'translateY(10px)'; el.style.transition = 'all .3s'; }, 3000);
            setTimeout(() => el.remove(), 3400);
        };

        // Animate every element with [data-count] when the page settles
        window.animateCounters = function(root = document) {
            root.querySelectorAll('[data-count]').forEach(el => {
                const target = parseFloat(el.dataset.count);
                const decimals = parseInt(el.dataset.decimals || '2');
                const prefix = el.dataset.prefix || '';
                const suffix = el.dataset.suffix || '';
                if (isNaN(target)) return;
                const c = new countUp.CountUp(el, target, {
                    duration: 1.4, decimalPlaces: decimals, prefix, suffix,
                    separator: ',', useEasing: true,
                });
                if (!c.error) c.start(); else el.textContent = prefix + target.toFixed(decimals) + suffix;
            });
        };
        document.addEventListener('DOMContentLoaded', () => window.animateCounters());
    </script>
    @stack('scripts')
</body>
</html>
