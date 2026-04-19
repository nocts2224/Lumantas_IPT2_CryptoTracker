@component('mail::message')
# Welcome, {{ $user->name }}!

Thanks for joining **Crypto Tracker**. You can now:

- Record your buy & sell transactions
- Track portfolio value in real time
- Export PDF reports (with wallet QR code!)

@component('mail::button', ['url' => url('/dashboard')])
Go to Dashboard
@endcomponent

Happy trading,<br>
The Crypto Tracker Team
@endcomponent
