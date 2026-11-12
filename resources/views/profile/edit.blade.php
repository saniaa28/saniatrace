<x-app-layout>
    <x-slot name="header">
        <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
            User Account Settings
        </h1>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="p-6 sm:p-8 bg-white border border-slate-200 rounded-xl shadow-card">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-6 sm:p-8 bg-white border border-slate-200 rounded-xl shadow-card">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-6 sm:p-8 bg-white border border-slate-200 rounded-xl shadow-card">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
