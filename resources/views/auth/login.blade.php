@extends('layouts.app')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-4" style="background: linear-gradient(135deg, #7c5cff, #22d3ee);">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h1 class="text-3xl font-bold">Welcome back</h1>
            <p class="text-sm text-[var(--text-mute)] mt-1">Sign in to <span class="gradient-text font-semibold">Meridian Tracker</span></p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="glass rounded-2xl p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="input w-full rounded-lg px-4 py-2.5" required autofocus>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Password</label>
                <input type="password" name="password" class="input w-full rounded-lg px-4 py-2.5" required>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="rounded"> Remember me
            </label>
            <button class="btn-primary w-full py-2.5 rounded-xl text-sm">Sign In</button>
            <p class="text-center text-sm text-[var(--text-mute)]">
                Don't have an account? <a href="{{ route('register') }}" class="text-[#a78bfa] hover:text-white">Register</a>
            </p>
        </form>

        <div class="glass-strong rounded-xl p-4 mt-6 text-xs text-[var(--text-mute)]">
            <p class="font-semibold text-white mb-2">Demo accounts</p>
            <p><span class="mono">admin@example.com</span> · <span class="mono">password</span> (Admin)</p>
            <p><span class="mono">trader@example.com</span> · <span class="mono">password</span> (Trader)</p>
            <p><span class="mono">viewer@example.com</span> · <span class="mono">password</span> (Viewer)</p>
        </div>
    </div>
</div>
@endsection
