<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('CargoTrace Dashboard') }}
            </h2>
            <x-role-badge :role="Auth::user()->role" />
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ Auth::user()->name }}
                            </h3>
                            <p class="text-sm text-gray-600">
                                {{ Auth::user()->email }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-500">{{ __('Access Role:') }}</span>
                            <x-role-badge :role="Auth::user()->role" />
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                        <div class="p-3 bg-gray-50 rounded-md">
                            <div class="text-xs uppercase text-gray-500 font-semibold">Primary Route</div>
                            <div class="mt-1 font-medium text-gray-900">{{ config('cargotrace.primary_route') }}</div>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-md">
                            <div class="text-xs uppercase text-gray-500 font-semibold">Delay Threshold</div>
                            <div class="mt-1 font-medium text-gray-900">{{ config('cargotrace.delay_threshold_hours') }} hours</div>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-md">
                            <div class="text-xs uppercase text-gray-500 font-semibold">Primary Exception</div>
                            <div class="mt-1 font-medium text-gray-900">{{ config('cargotrace.primary_exception') }}</div>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-md">
                            <div class="text-xs uppercase text-gray-500 font-semibold">Primary KPI</div>
                            <div class="mt-1 font-medium text-gray-900">{{ config('cargotrace.primary_kpi') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
