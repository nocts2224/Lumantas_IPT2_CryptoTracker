@component('mail::message')
# Large Transaction Recorded

Hi {{ $transaction->user->name }},

We just recorded a transaction above $10,000 on your account:

- **Type:** {{ strtoupper($transaction->type) }}
- **Coin:** {{ $transaction->coin->name }} ({{ $transaction->coin->symbol }})
- **Quantity:** {{ $transaction->quantity }}
- **Price per unit:** ${{ number_format($transaction->price_per_unit, 2) }}
- **Total:** ${{ number_format($transaction->total, 2) }}
- **Date:** {{ $transaction->transacted_at->format('M d, Y') }}

If this wasn't you, please review your account immediately.

@component('mail::button', ['url' => url('/transactions')])
View Transactions
@endcomponent

Thanks,<br>
Crypto Tracker
@endcomponent
