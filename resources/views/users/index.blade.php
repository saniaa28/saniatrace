<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight flex items-center gap-2">
                    <svg class="w-6 h-6 text-royal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>User and Access Management</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Manage system users, role-based authorization levels, and platform access credentials.
                </p>
            </div>

            <a href="{{ route('users.create') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-royal hover:bg-blue-700 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Add New User</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Role Summary KPI Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Total Accounts</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-midnight tabular-nums">{{ $roleCounts['total'] }}</span>
                    <span class="text-[11px] text-slate-400 font-medium">All Roles</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-midnight"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-midnight">Administrators</span>
                </div>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-midnight tabular-nums">{{ $roleCounts['admin'] }}</span>
                    <span class="text-[11px] text-slate-400 font-medium">Full Access</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-royal"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-royal">Operators</span>
                </div>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-royal tabular-nums">{{ $roleCounts['operator'] }}</span>
                    <span class="text-[11px] text-slate-400 font-medium">Dispatchers</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-card">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-sage-green"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-sage-green">Customers</span>
                </div>
                <div class="mt-1 flex items-baseline justify-between">
                    <span class="text-2xl font-extrabold font-mono text-sage-green tabular-nums">{{ $roleCounts['customer'] }}</span>
                    <span class="text-[11px] text-slate-400 font-medium">Scoped View</span>
                </div>
            </div>
        </div>

        <!-- Search & Filter Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-card p-4">
            <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                <div class="sm:col-span-6 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search users by name or email address..."
                           class="w-full pl-9 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-royal focus:border-royal">
                </div>

                <div class="sm:col-span-4">
                    <select name="role" class="w-full text-xs border border-slate-300 rounded-lg focus:ring-royal focus:border-royal">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                        <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                        <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit"
                            class="w-full py-2 bg-midnight hover:bg-slate-800 text-white font-semibold text-xs rounded-lg transition text-center shadow-xs">
                        Filter
                    </button>
                    @if (request()->hasAny(['search', 'role']))
                        <a href="{{ route('users.index') }}"
                           class="px-2.5 py-2 text-slate-500 hover:text-slate-800 border border-slate-300 rounded-lg text-xs font-semibold hover:bg-slate-50 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Users Table Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4">User</th>
                            <th class="py-3.5 px-4">Role</th>
                            <th class="py-3.5 px-4">Registered Date</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-sans">
                        @forelse ($users as $user)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center font-bold text-midnight text-xs">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                                <span>{{ $user->name }}</span>
                                                @if ($user->id === Auth::id())
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-mono bg-blue-50 text-royal border border-blue-200">You</span>
                                                @endif
                                            </div>
                                            <div class="text-slate-500 text-[11px] font-mono">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <x-role-badge :role="$user->role" />
                                </td>
                                <td class="py-3.5 px-4 text-slate-500 font-mono text-[11px]">
                                    {{ $user->created_at->format('Y-m-d H:i') }} UTC
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('users.edit', $user) }}"
                                           class="px-2.5 py-1 text-xs font-semibold text-royal hover:bg-blue-50 rounded border border-blue-200 transition">
                                            Edit
                                        </a>

                                        @if ($user->id !== Auth::id())
                                            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Permanently delete user {{ $user->name }} ({{ $user->email }})?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-2.5 py-1 text-xs font-semibold text-coral-red hover:bg-red-50 rounded border border-red-200 transition">
                                                    Delete
                                                </button>
                                            </form>
                                        @else
                                            <span class="px-2.5 py-1 text-xs text-slate-300 font-semibold cursor-not-allowed">
                                                Self
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center text-slate-400">
                                    <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <p class="font-medium text-slate-600">No users match your criteria.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
