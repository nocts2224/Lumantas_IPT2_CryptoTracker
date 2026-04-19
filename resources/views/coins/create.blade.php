@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('coins.index') }}" class="text-sm text-[var(--text-mute)] hover:text-white">← Back to markets</a>
        <h1 class="text-3xl font-bold tracking-tight mt-2">Add Coin</h1>
    </div>

    <form method="POST" action="{{ route('coins.store') }}" enctype="multipart/form-data" class="glass rounded-2xl p-6 space-y-5">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Symbol</label>
                <input name="symbol" class="input w-full rounded-lg px-4 py-2.5 mono" placeholder="BTC" value="{{ old('symbol') }}" required>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Name</label>
                <input name="name" class="input w-full rounded-lg px-4 py-2.5" placeholder="Bitcoin" value="{{ old('name') }}" required>
            </div>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Current Price (USD)</label>
            <input type="number" step="0.00000001" name="current_price" class="input w-full rounded-lg px-4 py-2.5 mono" value="{{ old('current_price', 0) }}" required>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Description</label>
            <textarea name="description" rows="3" class="input w-full rounded-lg px-4 py-2.5">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Logo Image</label>
            <input type="file" name="logo" accept="image/*" class="input w-full rounded-lg px-4 py-2.5 text-sm file:bg-white/10 file:border-0 file:text-white file:rounded-md file:px-3 file:py-1 file:mr-3">
            <p class="text-xs text-[var(--text-mute)] mt-2">PNG, JPG, WEBP, or SVG — max 2MB</p>
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" checked class="rounded"> Active
        </label>
        <div class="flex gap-3 pt-3 border-t border-white/5">
            <button class="btn-primary px-6 py-2.5 rounded-xl text-sm">Create Coin</button>
            <a href="{{ route('coins.index') }}" class="btn-ghost px-6 py-2.5 rounded-xl text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection
