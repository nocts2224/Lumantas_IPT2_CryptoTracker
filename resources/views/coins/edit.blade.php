@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('coins.index') }}" class="text-sm text-[var(--text-mute)] hover:text-white">← Back</a>
        <h1 class="text-3xl font-bold tracking-tight mt-2">Edit {{ $coin->name }}</h1>
    </div>

    <form method="POST" action="{{ route('coins.update', $coin) }}" enctype="multipart/form-data" class="glass rounded-2xl p-6 space-y-5">
        @csrf @method('PATCH')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Symbol</label>
                <input name="symbol" class="input w-full rounded-lg px-4 py-2.5 mono" value="{{ old('symbol', $coin->symbol) }}" required>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Name</label>
                <input name="name" class="input w-full rounded-lg px-4 py-2.5" value="{{ old('name', $coin->name) }}" required>
            </div>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Current Price (USD)</label>
            <input type="number" step="0.00000001" name="current_price" class="input w-full rounded-lg px-4 py-2.5 mono" value="{{ old('current_price', $coin->current_price) }}" required>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Description</label>
            <textarea name="description" rows="3" class="input w-full rounded-lg px-4 py-2.5">{{ old('description', $coin->description) }}</textarea>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-[var(--text-mute)] mb-2">Logo Image</label>
            @if ($coin->logo_url)
                <div class="flex items-center gap-3 mb-3">
                    <img src="{{ $coin->logo_url }}" class="w-12 h-12 rounded-full border border-white/10">
                    <span class="text-sm text-[var(--text-mute)]">Current logo</span>
                </div>
            @endif
            <input type="file" name="logo" accept="image/*" class="input w-full rounded-lg px-4 py-2.5 text-sm file:bg-white/10 file:border-0 file:text-white file:rounded-md file:px-3 file:py-1 file:mr-3">
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" {{ $coin->is_active ? 'checked' : '' }} class="rounded"> Active
        </label>
        <div class="flex gap-3 pt-3 border-t border-white/5">
            <button class="btn-primary px-6 py-2.5 rounded-xl text-sm">Save Changes</button>
            <a href="{{ route('coins.index') }}" class="btn-ghost px-6 py-2.5 rounded-xl text-sm">Cancel</a>
        </div>
    </form>
</div>
@endsection
