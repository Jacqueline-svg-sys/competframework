<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Roles an admin can assign when bulk-creating accounts.
     */
    protected array $availableRoles = ['admin', 'manager', 'editor', 'customer'];

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    /**
     * Display the bulk registration view (admin only).
     */
    public function createBulk(): View
    {
        return view('auth.register-bulk', [
            'availableRoles' => $this->availableRoles,
        ]);
    }

    /**
     * Handle bulk registration of up to 5 users at once, each with
     * their own admin-selected role/account type.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function storeBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'users' => ['required', 'array', 'min:1', 'max:5'],
            'users.*.name' => ['required', 'string', 'max:255'],
            'users.*.email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'distinct', 'unique:users,email'],
            'users.*.password' => ['required', 'confirmed', Rules\Password::defaults()],
            'users.*.role' => ['required', 'string', 'in:'.implode(',', $this->availableRoles)],
        ]);

        $createdUsers = [];

        DB::transaction(function () use ($validated, &$createdUsers) {
            foreach ($validated['users'] as $userData) {
                $user = User::create([
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Hash::make($userData['password']),
                    'role' => $userData['role'],
                ]);

                event(new Registered($user));

                $createdUsers[] = $user;
            }
        });

        return redirect()
            ->route('dashboard')
            ->with('status', count($createdUsers).' account(s) created successfully.');
    }
}