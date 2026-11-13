<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(protected AuditService $auditService) {}

    /**
     * Display a listing of system users with search & role filters.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $query = User::query();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = trim((string) $request->input('role'))) {
            if (in_array($role, User::ROLES, true)) {
                $query->where('role', $role);
            }
        }

        $users = $query->orderBy('name')->paginate(10)->withQueryString();

        $roleCounts = [
            'total' => User::count(),
            'admin' => User::where('role', User::ROLE_ADMIN)->count(),
            'operator' => User::where('role', User::ROLE_OPERATOR)->count(),
            'customer' => User::where('role', User::ROLE_CUSTOMER)->count(),
        ];

        return view('users.index', compact('users', 'roleCounts'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'string', Rule::in(User::ROLES)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        $this->auditService->log(
            'user.created',
            $user,
            null,
            ['name' => $user->name, 'email' => $user->email, 'role' => $user->role],
            $request->user()
        );

        return redirect()->route('users.index')
            ->with('success', "User account {$user->name} ({$user->email}) created successfully.");
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'string', Rule::in(User::ROLES)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        $newValues = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'password_updated' => ! empty($validated['password']),
        ];

        $this->auditService->log(
            'user.updated',
            $user,
            $oldValues,
            $newValues,
            $request->user()
        );

        return redirect()->route('users.index')
            ->with('success', "User account {$user->name} updated successfully.");
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('users.index')
                ->with('error', 'Security restriction: You cannot delete your own administrator account.');
        }

        $this->authorize('delete', $user);

        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];

        $userName = $user->name;
        $user->delete();

        $this->auditService->log(
            'user.deleted',
            $user,
            $oldValues,
            null,
            $request->user()
        );

        return redirect()->route('users.index')
            ->with('success', "User account {$userName} was permanently removed.");
    }
}
