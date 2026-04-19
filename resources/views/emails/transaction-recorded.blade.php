@component('mail::message')
# Transaction Confirmed

Hi {{ $transaction->user->name }},

Your **{{ strtoupper($transaction->type) }}** of {{ $transaction->coin->name }} has been recorded.

@component('mail::panel')
**{{ rtrim(rtrim(number_format($transaction->quantity, 8), '0'), '.') }} {{ $transaction->coin->symbol }}**
at ${{ number_format($transaction->price_per_unit, 2) }} per unit

**Total: ${{ number_format($transaction->total, 2) }}**
@endcomponent

- **Date:** {{ $transaction->transacted_at->format('F d, Y') }}
- **Reference:** #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}

@component('mail::button', ['url' => url('/transactions/' . $transaction->id)])
View Transaction
@endcomponent

Thanks,<br>
Meridian Tracker
@endcomponent
