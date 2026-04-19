<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Meridian Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: #e7e9f0;
            background:
                radial-gradient(1200px 800px at 80% -100px, rgba(124,92,255,0.25), transparent 60%),
                radial-gradient(900px 600px at -10% 10%, rgba(34,211,238,0.15), transparent 60%),
                #07080d;
            min-height: 100vh;
        }
        .gradient-text {
            background: linear-gradient(135deg, #a78bfa 0%, #22d3ee 50%, #34d399 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .glass {
            background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
            border: 1px solid rgba(255,255,255,0.08);
            backdrop-filter: blur(12px);
        }
        .btn-primary {
            background: linear-gradient(135deg, #7c5cff 0%, #22d3ee 100%);
            box-shadow: 0 0 0 1px rgba(124,92,255,0.3), 0 8px 30px -10px rgba(124,92,255,0.5);
            transition: all .2s;
        }
        .btn-primary:hover { transform: translateY(-2px); }
    </style>
</head>
<body>
    <nav class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-2 font-bold text-lg">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #7c5cff, #22d3ee);">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            Meridian
        </div>
        <div class="flex gap-3">
            <a href="{{ route('login') }}" class="text-sm text-gray-400 hover:text-white px-4 py-2">Sign in</a>
            <a href="{{ route('register') }}" class="btn-primary text-white text-sm font-semibold px-5 py-2 rounded-xl">Get Started</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 pt-20 pb-32 text-center">
        <div class="inline-flex items-center gap-2 glass px-4 py-1.5 rounded-full text-xs mb-8">
            <div class="w-1.5 h-1.5 rounded-full bg-green-400"></div>
            <span class="text-gray-400">Built on Laravel · 2026 Edition</span>
        </div>
        <h1 class="text-6xl md:text-7xl font-black tracking-tighter leading-[0.95]">
            Track your crypto<br>
            <span class="gradient-text">with precision.</span>
        </h1>
        <p class="text-lg text-gray-400 mt-6 max-w-xl mx-auto">
            A private portfolio tracker for serious investors. Record transactions, watch P/L in real time, and export portable PDF reports with wallet QR codes.
        </p>
        <div class="flex gap-3 justify-center mt-10">
            <a href="{{ route('register') }}" class="btn-primary text-white text-base font-semibold px-7 py-3 rounded-xl">Start Tracking →</a>
            <a href="{{ route('login') }}" class="glass text-white text-base font-semibold px-7 py-3 rounded-xl hover:bg-white/5">Demo Login</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-24 text-left">
            <div class="glass rounded-2xl p-6">
                <svg class="w-8 h-8 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <h3 class="font-bold mb-2">Live Portfolio</h3>
                <p class="text-sm text-gray-400">Complex aggregations compute your P/L, returns, and top performers in real time.</p>
            </div>
            <div class="glass rounded-2xl p-6">
                <svg class="w-8 h-8 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h3 class="font-bold mb-2">Export Reports</h3>
                <p class="text-sm text-gray-400">Generate polished PDF portfolio reports with embedded wallet QR codes.</p>
            </div>
            <div class="glass rounded-2xl p-6">
                <svg class="w-8 h-8 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2h-1V7a4 4 0 00-8 0v2H6a2 2 0 00-2 2v6a2 2 0 002 2zm6-10V7a2 2 0 10-4 0v2h4z"/></svg>
                <h3 class="font-bold mb-2">Role-Based Access</h3>
                <p class="text-sm text-gray-400">Admin, Trader, and Viewer roles with fine-grained permissions.</p>
            </div>
        </div>
    </main>
</body>
</html>
