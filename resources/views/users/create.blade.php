<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('users.index') }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                &larr;
            </a>
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                    Create New User Account
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Provision new access credentials with role-based platform permissions.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl border border-slate-200 shadow-card p-6">
            <form method="POST" action="{{ route('users.store') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Full Name <span class="text-coral-red">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           placeholder="e.g. Budi Santoso"
                           class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:ring-royal focus:border-royal @error('name') border-coral-red @enderror">
                    @error('name')
                        <p class="text-coral-red text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Work Email Address <span class="text-coral-red">*</span>
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           placeholder="name@company.com"
                           class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:ring-royal focus:border-royal @error('email') border-coral-red @enderror">
                    @error('email')
                        <p class="text-coral-red text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Role Selection -->
                <div>
                    <label for="role" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Authorization Role <span class="text-coral-red">*</span>
                    </label>
                    <select id="role"
                            name="role"
                            required
                            class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:ring-royal focus:border-royal @error('role') border-coral-red @enderror">
                        <option value="">Select a role level...</option>
                        <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>
                            Customer &mdash; Scoped visibility to own consignments and public search
                        </option>
                        <option value="operator" {{ old('role') === 'operator' ? 'selected' : '' }}>
                            Operator &mdash; Global shipment visibility, milestone tracking & exception logging
                        </option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                            Administrator &mdash; Full system control, master data CRUD, audit logs & user management
                        </option>
                    </select>
                    @error('role')
                        <p class="text-coral-red text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Initial Password <span class="text-coral-red">*</span>
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="Minimum 8 characters"
                           class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:ring-royal focus:border-royal @error('password') border-coral-red @enderror">
                    <p class="text-[11px] text-slate-400 mt-1">Temporary password that the user will use to authenticate.</p>
                    @error('password')
                        <p class="text-coral-red text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('users.index') }}"
                       class="px-4 py-2 border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 uppercase tracking-wider hover:bg-slate-50 transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-5 py-2 bg-royal hover:bg-blue-700 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition shadow-xs">
                        Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
