@extends('layouts.app')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-4" style="background: linear-gradient(135deg, #7c5cff, #22d3ee);">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h1 class="text-3xl font-bold">Create Account</h1>
            <p class="text-sm text-[var(--text-mute)] mt-1">Start tracking your <span class="gradient-text font-semibold">crypto portfolio</span></p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="glass rounded-2xl p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Name</label>
                <input name="name" value="{{ old('name') }}" class="input w-full rounded-lg px-4 py-2.5" required autofocus>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="input w-full rounded-lg px-4 py-2.5" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Wallet Address <span class="normal-case text-[10px]">(optional, for QR code)</span></label>
                <input name="wallet_address" value="{{ old('wallet_address') }}" class="input w-full rounded-lg px-4 py-2.5 mono text-xs">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Password</label>
                <input type="password" name="password" class="input w-full rounded-lg px-4 py-2.5" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" class="input w-full rounded-lg px-4 py-2.5" required>
            </div>
            <button class="btn-primary w-full py-2.5 rounded-xl text-sm">Create Account</button>
            <p class="text-center text-sm text-[var(--text-mute)]">
                Have an account? <a href="{{ route('login') }}" class="text-[#a78bfa] hover:text-white">Sign in</a>
            </p>
        </form>
    </div>
</div>
@endsection
