@extends('layouts.app')

@section('content')
<div class="flex items-end justify-between mb-8 flex-wrap gap-4">
    <div>
        <p class="text-sm text-[var(--text-mute)] mb-1">Browse</p>
        <h1 class="text-3xl md:text-4xl font-bold tracking-tight">Markets</h1>
    </div>
    @role('Admin')
    <a href="{{ route('coins.create') }}" class="btn-primary px-5 py-2.5 rounded-xl text-sm">+ Add Coin</a>
    @endrole
</div>

<div class="glass rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="crypto-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Asset</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($coins as $i => $coin)
                <tr>
                    <td class="text-[var(--text-mute)] mono">{{ $i + 1 + ($coins->currentPage() - 1) * $coins->perPage() }}</td>
                    <td>
                        <a href="{{ route('coins.show', $coin) }}" class="flex items-center gap-3 hover:opacity-80">
                            @if ($coin->logo_url)
                                <img src="{{ $coin->logo_url }}" alt="" class="w-9 h-9 rounded-full object-cover border border-white/10">
                            @else
                                <div class="coin-logo">{{ substr($coin->symbol, 0, 2) }}</div>
                            @endif
                            <div>
                                <div class="font-semibold">{{ $coin->name }}</div>
                                <div class="text-xs text-[var(--text-mute)] mono">{{ $coin->symbol }}</div>
                            </div>
                        </a>
                    </td>
                    <td class="text-right mono font-semibold">${{ number_format($coin->current_price, 2) }}</td>
                    <td class="text-right">
                        <span class="pill {{ $coin->is_active ? 'pill-up' : 'pill-neutral' }}">
                            {{ $coin->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="text-right">
                        <div class="inline-flex gap-2">
                            <a href="{{ route('coins.show', $coin) }}" class="btn-ghost px-3 py-1.5 rounded-lg text-xs">View</a>
                            @role('Admin')
                            <a href="{{ route('coins.edit', $coin) }}" class="btn-ghost px-3 py-1.5 rounded-lg text-xs">Edit</a>
                            <form method="POST" action="{{ route('coins.destroy', $coin) }}" class="inline" onsubmit="return confirm('Delete this coin?')">
                                @csrf @method('DELETE')
                                <button class="btn-danger px-3 py-1.5 rounded-lg text-xs">Delete</button>
                            </form>
                            @endrole
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-white/5">{{ $coins->links() }}</div>
</div>
@endsection
