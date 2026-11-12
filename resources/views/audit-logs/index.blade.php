<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                System Audit Logs
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">Immutable audit trail of administrative actions, status overrides, and updates.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-semibold uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="px-5 py-3.5 text-left">Timestamp (UTC)</th>
                            <th class="px-5 py-3.5 text-left">Actor</th>
                            <th class="px-5 py-3.5 text-left">Operation Action</th>
                            <th class="px-5 py-3.5 text-left">Auditable Target</th>
                            <th class="px-5 py-3.5 text-left">State Mutation (Old &rarr; New)</th>
                            <th class="px-5 py-3.5 text-left">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($auditLogs as $log)
                            <tr class="hover:bg-slate-50 transition align-top">
                                <td class="px-5 py-4 whitespace-nowrap font-mono text-[11px] text-slate-500">
                                    {{ $log->created_at?->format('Y-m-d H:i:s') }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-bold text-slate-900">{{ $log->user->name ?? 'System' }}</div>
                                    @if ($log->user)
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $log->user->email }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase bg-royal-50 text-royal border border-royal-100">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-[11px] font-mono text-slate-600">
                                    {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}
                                </td>
                                <td class="px-5 py-4 text-[11px] font-mono text-slate-600 max-w-sm">
                                    @if ($log->old_values)
                                        <div class="text-coral-red truncate" title="{{ json_encode($log->old_values) }}">
                                            - {{ json_encode($log->old_values) }}
                                        </div>
                                    @endif
                                    @if ($log->new_values)
                                        <div class="text-sage-green truncate" title="{{ json_encode($log->new_values) }}">
                                            + {{ json_encode($log->new_values) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-[11px] font-mono text-slate-500">
                                    {{ $log->ip_address ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                                    No audit entries recorded.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($auditLogs->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $auditLogs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
