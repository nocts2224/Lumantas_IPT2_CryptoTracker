<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $transaction->id }}</title>
    <style>
        @page { margin: 40px 36px; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #1a1d29; font-size: 12px; line-height: 1.6; }
        .header {
            border-bottom: 3px solid #7c5cff;
            padding-bottom: 14px;
            margin-bottom: 24px;
        }
        .header-grid { width: 100%; }
        .header-grid td { vertical-align: top; }
        .brand { font-size: 22px; font-weight: bold; margin: 0; }
        .brand-accent { color: #7c5cff; }
        .subtitle { color: #6b7280; font-size: 11px; }
        .meta { text-align: right; color: #6b7280; font-size: 11px; }
        h2 {
            font-size: 12px; text-transform: uppercase; letter-spacing: 1.2px;
            color: #6b7280; margin: 24px 0 10px; border-bottom: 1px solid #e5e7eb; padding-bottom: 6px;
        }
        .pill {
            display: inline-block; padding: 4px 12px; border-radius: 99px;
            font-size: 11px; font-weight: bold; letter-spacing: 0.8px;
        }
        .pill-buy { background: #dcfce7; color: #15803d; }
        .pill-sell { background: #fee2e2; color: #b91c1c; }
        .total-box {
            background: linear-gradient(135deg, #f5f3ff, #ecfeff);
            border: 1px solid #ddd6fe;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .total-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: #6b7280; }
        .total-value { font-size: 30px; font-weight: bold; color: #1a1d29; margin-top: 4px; font-family: 'Courier New', monospace; }
        table.details { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.details td { padding: 8px 0; border-bottom: 1px solid #f3f4f6; font-size: 12px; }
        table.details td.label { color: #6b7280; width: 40%; }
        table.details td.value { font-family: 'Courier New', monospace; text-align: right; }
        .qr-section {
            margin-top: 28px; border: 1px solid #e5e7eb;
            border-radius: 10px; padding: 14px; background: #fafafa;
            text-align: center;
        }
        .qr-section img { width: 100px; }
        .qr-section p { font-size: 10px; color: #6b7280; margin: 6px 0 0; }
        .footer { margin-top: 30px; padding-top: 12px; border-top: 1px solid #e5e7eb; font-size: 9px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>
    <table class="header-grid">
        <tr>
            <td>
                <h1 class="brand">Meridian <span class="brand-accent">Tracker</span></h1>
                <div class="subtitle">Transaction Receipt</div>
            </td>
            <td class="meta">
                <div><strong>Receipt #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</strong></div>
                <div>{{ $transaction->created_at->format('F d, Y · H:i') }}</div>
            </td>
        </tr>
    </table>

    <div style="margin-bottom: 14px;">
        <span class="pill {{ $transaction->type === 'buy' ? 'pill-buy' : 'pill-sell' }}">{{ strtoupper($transaction->type) }}</span>
        <span style="font-size: 18px; font-weight: bold; margin-left: 10px;">{{ $transaction->coin->name }}</span>
        <span style="color: #6b7280; font-family: 'Courier New', monospace; margin-left: 6px;">{{ $transaction->coin->symbol }}</span>
    </div>

    <div class="total-box">
        <div class="total-label">Transaction Total</div>
        <div class="total-value">${{ number_format($transaction->total, 2) }}</div>
    </div>

    <h2>Details</h2>
    <table class="details">
        <tr><td class="label">Account</td><td class="value" style="font-family:inherit;">{{ $transaction->user->name }} · {{ $transaction->user->email }}</td></tr>
        <tr><td class="label">Type</td><td class="value" style="font-family:inherit;">{{ ucfirst($transaction->type) }}</td></tr>
        <tr><td class="label">Quantity</td><td class="value">{{ rtrim(rtrim(number_format($transaction->quantity, 8), '0'), '.') }} {{ $transaction->coin->symbol }}</td></tr>
        <tr><td class="label">Price per unit</td><td class="value">${{ number_format($transaction->price_per_unit, 2) }}</td></tr>
        <tr><td class="label">Total</td><td class="value"><strong>${{ number_format($transaction->total, 2) }}</strong></td></tr>
        <tr><td class="label">Transaction Date</td><td class="value" style="font-family:inherit;">{{ $transaction->transacted_at->format('F d, Y') }}</td></tr>
        @if ($transaction->notes)
        <tr><td class="label">Notes</td><td class="value" style="font-family:inherit;">{{ $transaction->notes }}</td></tr>
        @endif
    </table>

    <div class="qr-section">
        <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR">
        <p>Scan to verify this transaction online</p>
    </div>

    <div class="footer">
        Meridian Tracker · This receipt is automatically generated and confidential
    </div>
</body>
</html>
