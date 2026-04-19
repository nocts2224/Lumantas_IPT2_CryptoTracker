<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Portfolio Report</title>
    <style>
        @page { margin: 40px 36px; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1a1d29;
            font-size: 11px;
            line-height: 1.5;
            margin: 0;
        }
        .header {
            border-bottom: 3px solid #7c5cff;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .header-grid { width: 100%; }
        .header-grid td { vertical-align: top; }
        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #1a1d29;
            margin: 0;
        }
        .brand-accent { color: #7c5cff; }
        .subtitle { color: #6b7280; font-size: 11px; margin-top: 2px; }
        .meta { text-align: right; color: #6b7280; font-size: 10px; }
        .meta strong { color: #1a1d29; }
        h2 {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #6b7280;
            margin: 24px 0 10px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 6px;
        }
        .kpi-grid { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin-bottom: 4px; }
        .kpi {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px 14px;
            width: 25%;
        }
        .kpi-label { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; color: #6b7280; }
        .kpi-value { font-size: 16px; font-weight: bold; margin-top: 4px; color: #1a1d29; }
        .kpi-value.pos { color: #16a34a; }
        .kpi-value.neg { color: #dc2626; }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table.data th {
            background: #f1f5f9;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #475569;
            padding: 9px 10px;
            text-align: left;
            border-bottom: 2px solid #cbd5e1;
        }
        table.data th.right { text-align: right; }
        table.data td {
            padding: 9px 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11px;
        }
        table.data td.right { text-align: right; font-family: 'Courier New', monospace; }
        .symbol-cell strong { display: block; color: #1a1d29; }
        .symbol-cell span { color: #6b7280; font-size: 9px; font-family: 'Courier New', monospace; }
        .pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 99px;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .pill-up { background: #dcfce7; color: #15803d; }
        .pill-down { background: #fee2e2; color: #b91c1c; }
        .qr-section {
            margin-top: 28px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 16px;
            background: #fafafa;
        }
        .qr-grid td { vertical-align: middle; }
        .qr-code { width: 120px; }
        .qr-label { font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; }
        .qr-value {
            font-family: 'Courier New', monospace;
            font-size: 10px;
            background: #f1f5f9;
            padding: 6px 8px;
            border-radius: 4px;
            word-break: break-all;
            margin-top: 4px;
            color: #1a1d29;
        }
        .footer {
            margin-top: 32px;
            padding-top: 12px;
            border-top: 1px solid #e5e7eb;
            font-size: 9px;
            color: #9ca3af;
            text-align: center;
        }
        .perf-table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        .perf-table td { padding: 6px 10px; border-bottom: 1px solid #f3f4f6; font-size: 11px; }
        .perf-table td.right { text-align: right; font-family: 'Courier New', monospace; font-weight: bold; }
        .two-col { width: 100%; }
        .two-col td { vertical-align: top; padding: 0 4px; }
    </style>
</head>
<body>
    <table class="header-grid">
        <tr>
            <td>
                <h1 class="brand">Meridian <span class="brand-accent">Tracker</span></h1>
                <div class="subtitle">Portfolio Report</div>
            </td>
            <td class="meta">
                <div><strong>{{ $user->name }}</strong></div>
                <div>{{ $user->email }}</div>
                <div>Generated {{ now()->format('F d, Y · H:i') }}</div>
            </td>
        </tr>
    </table>

    <h2>Summary</h2>
    <table class="kpi-grid">
        <tr>
            <td class="kpi">
                <div class="kpi-label">Invested</div>
                <div class="kpi-value">${{ number_format($totals['invested'], 2) }}</div>
            </td>
            <td class="kpi">
                <div class="kpi-label">Current Value</div>
                <div class="kpi-value">${{ number_format($totals['current_value'], 2) }}</div>
            </td>
            <td class="kpi">
                <div class="kpi-label">Profit / Loss</div>
                <div class="kpi-value {{ $totals['profit_loss'] >= 0 ? 'pos' : 'neg' }}">
                    {{ $totals['profit_loss'] >= 0 ? '+' : '' }}${{ number_format($totals['profit_loss'], 2) }}
                </div>
            </td>
            <td class="kpi">
                <div class="kpi-label">Return</div>
                <div class="kpi-value {{ $totals['profit_loss_percent'] >= 0 ? 'pos' : 'neg' }}">
                    {{ $totals['profit_loss_percent'] >= 0 ? '+' : '' }}{{ number_format($totals['profit_loss_percent'], 2) }}%
                </div>
            </td>
        </tr>
    </table>

    <h2>Holdings</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Asset</th>
                <th class="right">Quantity</th>
                <th class="right">Avg Cost</th>
                <th class="right">Price</th>
                <th class="right">Value</th>
                <th class="right">P/L</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($portfolio as $p)
            <tr>
                <td class="symbol-cell"><strong>{{ $p->name }}</strong><span>{{ $p->symbol }}</span></td>
                <td class="right">{{ rtrim(rtrim(number_format($p->quantity, 8), '0'), '.') }}</td>
                <td class="right">${{ number_format($p->avg_buy_price, 2) }}</td>
                <td class="right">${{ number_format($p->current_price, 2) }}</td>
                <td class="right"><strong>${{ number_format($p->current_value, 2) }}</strong></td>
                <td class="right">
                    <span class="pill {{ $p->profit_loss_percent >= 0 ? 'pill-up' : 'pill-down' }}">
                        {{ $p->profit_loss_percent >= 0 ? '+' : '' }}{{ number_format($p->profit_loss_percent, 2) }}%
                    </span>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:20px;">No holdings recorded.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="two-col" style="margin-top: 20px;">
        <tr>
            <td style="width: 50%;">
                <h2 style="margin-top:0;">Transaction Activity</h2>
                <table class="perf-table">
                    <tr><td>Total transactions</td><td class="right">{{ $stats->total_tx ?? 0 }}</td></tr>
                    <tr><td>Total bought</td><td class="right" style="color:#16a34a;">${{ number_format($stats->total_bought ?? 0, 2) }}</td></tr>
                    <tr><td>Total sold</td><td class="right" style="color:#dc2626;">${{ number_format($stats->total_sold ?? 0, 2) }}</td></tr>
                </table>
            </td>
            <td style="width: 50%;">
                <h2 style="margin-top:0;">Top Performers</h2>
                <table class="perf-table">
                    @forelse ($topPerformers as $p)
                    <tr>
                        <td>{{ $p->name }} <span style="color:#9ca3af;font-family:'Courier New',monospace;">· {{ $p->symbol }}</span></td>
                        <td class="right" style="color:{{ $p->profit_loss_percent >= 0 ? '#16a34a' : '#dc2626' }};">
                            {{ $p->profit_loss_percent >= 0 ? '+' : '' }}{{ number_format($p->profit_loss_percent, 2) }}%
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="2" style="color:#9ca3af;">—</td></tr>
                    @endforelse
                </table>
            </td>
        </tr>
    </table>

    {{-- QR code section (bonus requirement) --}}
    <div class="qr-section">
        <table class="qr-grid">
            <tr>
                <td style="width: 140px;">
                    <img src="data:image/svg+xml;base64,{{ $qrCode }}" class="qr-code" alt="QR">
                </td>
                <td>
                    <div class="qr-label">Scan for Wallet / Account</div>
                    <div style="font-size: 12px; color:#1a1d29; margin-top: 4px;">
                        This QR encodes the wallet address (or account email) associated with this report.
                        Use any compatible wallet app to scan and verify.
                    </div>
                    <div class="qr-value">{{ $qrContent }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Meridian Tracker · Confidential portfolio snapshot · All values in USD · Prices are illustrative
    </div>
</body>
</html>
