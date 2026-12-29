<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                    Notifications & Alerts
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">Real-time status updates and exception notifications for your consignments.</p>
            </div>

            @if (Auth::user()->notifications()->whereNull('read_at')->exists())
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 uppercase tracking-wider bg-white hover:bg-slate-50 transition shadow-xs">
                        Mark All as Read
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-4">
        <div class="bg-white rounded-xl border border-slate-200 shadow-card divide-y divide-slate-100 overflow-hidden">
            @forelse ($notifications as $notification)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 transition {{ $notification->read_at === null ? 'bg-royal-50/20' : 'bg-white' }}">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            @if ($notification->read_at === null)
                                <span class="w-2 h-2 rounded-full bg-royal"></span>
                            @endif
                            <h3 class="text-sm font-bold text-midnight">
                                {{ $notification->title }}
                            </h3>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $notification->message }}</p>
                        <div class="flex items-center gap-3 text-[11px] text-slate-400 pt-0.5">
                            <span class="font-mono">{{ $notification->created_at?->diffForHumans() }}</span>
                            @if ($notification->shipment)
                                <a href="{{ route('shipments.show', $notification->shipment) }}" class="text-royal font-mono font-semibold hover:underline select-none no-copy-resi">
                                    View {{ $notification->shipment->shipment_number }} &rarr;
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="shrink-0">
                        @if ($notification->read_at === null)
                            <form action="{{ route('notifications.read', $notification) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 border border-royal-200 bg-white rounded-lg text-xs font-semibold text-royal hover:bg-royal-50 transition shadow-2xs">
                                    Mark as Read
                                </button>
                            </form>
                        @else
                            <span class="text-[11px] text-slate-400 font-mono">
                                Read {{ $notification->read_at->diffForHumans() }}
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-slate-400">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <div class="font-bold text-slate-700 text-sm">No Notifications</div>
                    <div class="text-xs text-slate-400 mt-1">You have no pending cargo notifications.</div>
                </div>
            @endforelse
        </div>

        @if ($notifications->hasPages())
            <div>
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
