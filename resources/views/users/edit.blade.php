<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('users.index') }}" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                &larr;
            </a>
            <div>
                <h1 class="font-heading font-extrabold text-xl sm:text-2xl text-midnight">
                    Edit User: {{ $user->name }}
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Modify profile information, authorization role, or reset password credentials.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl border border-slate-200 shadow-card p-6">
            <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Full Name <span class="text-coral-red">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required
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
                           value="{{ old('email', $user->email) }}"
                           required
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
                        <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>
                            Customer &mdash; Scoped visibility to own consignments and public search
                        </option>
                        <option value="operator" {{ old('role', $user->role) === 'operator' ? 'selected' : '' }}>
                            Operator &mdash; Global shipment visibility, milestone tracking & exception logging
                        </option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                            Administrator &mdash; Full system control, master data CRUD, audit logs & user management
                        </option>
                    </select>
                    @if ($user->id === Auth::id())
                        <p class="text-[11px] text-amber-600 mt-1 font-medium">
                            Caution: You are editing your currently authenticated account.
                        </p>
                    @endif
                    @error('role')
                        <p class="text-coral-red text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Reset Password (Optional) -->
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Reset Password (Optional)
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Leave blank to keep existing password"
                           class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:ring-royal focus:border-royal @error('password') border-coral-red @enderror">
                    <p class="text-[11px] text-slate-400 mt-1">Only fill this if you want to assign a new password (min. 8 characters).</p>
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
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
