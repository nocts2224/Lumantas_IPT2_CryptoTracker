@extends('layouts.app')

@section('content')
<div class="flex items-end justify-between mb-8 flex-wrap gap-4">
    <div>
        <p class="text-sm text-[var(--text-mute)] mb-1">Administration</p>
        <h1 class="text-3xl md:text-4xl font-bold tracking-tight">User Management</h1>
    </div>
    <form method="GET" class="flex gap-2">
        <input name="search" value="{{ request('search') }}" class="input rounded-lg px-4 py-2 text-sm" placeholder="Search users…">
        <button class="btn-ghost px-4 py-2 rounded-lg text-sm">Search</button>
    </form>
</div>

<div class="glass rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="crypto-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="coin-logo" style="font-size:12px;">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                            <div class="font-semibold">{{ $user->name }}</div>
                        </div>
                    </td>
                    <td class="mono text-sm text-[var(--text-mute)]">{{ $user->email }}</td>
                    <td>
                        @php $currentRole = $user->roles->first()?->name; @endphp
                        <span class="pill {{ $currentRole === 'Admin' ? 'pill-up' : ($currentRole === 'Trader' ? 'pill-neutral' : 'pill-neutral') }}">
                            {{ $currentRole ?? '—' }}
                        </span>
                    </td>
                    <td class="text-sm text-[var(--text-mute)]">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="text-right">
                        <div class="inline-flex gap-2 items-center">
                            <form method="POST" action="{{ route('admin.users.role', $user) }}" class="inline-flex gap-2 items-center">
                                @csrf @method('PATCH')
                                <select name="role" class="input rounded-lg px-2 py-1 text-xs">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->name }}" @selected($currentRole === $role->name)>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                <button class="btn-ghost px-3 py-1 rounded-lg text-xs">Set</button>
                            </form>
                            @if ($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Delete this user?')">
                                @csrf @method('DELETE')
                                <button class="btn-danger px-3 py-1 rounded-lg text-xs">Delete</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-white/5">{{ $users->links() }}</div>
</div>
@endsection
