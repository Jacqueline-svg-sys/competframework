<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Roles an admin can assign to a user.
     * Matches the role:admin / role:manager / role:employee middleware.
     */
    protected array $availableRoles = ['admin', 'manager', 'employee'];

    /**
     * Display a listing of users, filterable by role and search term.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->get('role')) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'adminCount' => User::where('role', 'admin')->count(),
            'managerCount' => User::where('role', 'manager')->count(),
            'employeeCount' => User::where('role', 'employee')->count(),
        ]);
    }

    /**
     * Display the form to create a single user.
     */
    public function create(): View
    {
        return view('admin.users.create', [
            'availableRoles' => $this->availableRoles,
        ]);
    }

    /**
     * Store a newly created user. No password field on the form —
     * a random password is generated and a password-setup link is
     * emailed to the user (per the "set password on first login" note).
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string', Rule::in($this->availableRoles)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Str::random(32), // placeholder; user sets real password via link
            'role' => $validated['role'],
        ]);

        event(new Registered($user));

        Password::sendResetLink(['email' => $user->email]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User created. A password setup link has been sent to '.$user->email.'.');
    }

    /**
     * Display the form to edit an existing user.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'availableRoles' => $this->availableRoles,
        ]);
    }

    /**
     * Update an existing user's details/role.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'string', Rule::in($this->availableRoles)],
            'is_manager' => ['sometimes', 'boolean'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_manager' => $validated['is_manager'] ?? $user->is_manager,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User updated successfully.');
    }

    /**
     * Remove a user.
     */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User access revoked.');
    }

    /**
     * Display the form to bulk-create up to 5 users at once.
     */
    public function createBulk(): View
    {
        return view('admin.users.create-bulk', [
            'availableRoles' => $this->availableRoles,
        ]);
    }

    /**
     * Handle bulk creation of up to 5 users, each with their own
     * admin-selected role. Same password-setup-link flow as store().
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function storeBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'users' => ['required', 'array', 'min:1', 'max:5'],
            'users.*.name' => ['required', 'string', 'max:255'],
            'users.*.email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'distinct', 'unique:users,email'],
            'users.*.role' => ['required', 'string', Rule::in($this->availableRoles)],
        ]);

        $createdUsers = [];

        DB::transaction(function () use ($validated, &$createdUsers) {
            foreach ($validated['users'] as $userData) {
                $user = User::create([
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Str::random(32),
                    'role' => $userData['role'],
                ]);

                event(new Registered($user));

                Password::sendResetLink(['email' => $user->email]);

                $createdUsers[] = $user;
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', count($createdUsers).' account(s) created. Password setup links have been sent.');
    }
}