<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use App\Notifications\UserAccountCreated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            if ($request->role === 'employee') {
                $query->where('role', 'employee');
            } elseif ($request->role === 'manager') {
                $managerUserIds = Employee::whereNotNull('manager_id')->pluck('manager_id')->unique();
                $query->whereIn('id', $managerUserIds);
            } else {
                $query->where('role', $request->role);
            }
        }

        $users = $query->orderBy('role')->orderBy('name')
                       ->paginate(10)
                       ->withQueryString();

        $managerUserIds = Employee::whereNotNull('manager_id')->pluck('manager_id')->unique();

        $adminCount    = User::where('role', 'admin')->count();
        $managerCount  = User::whereIn('id', $managerUserIds)->count();
        $employeeCount = User::whereIn('role', ['employee', 'manager'])->count();

        return view('admin.users.index', compact(
            'users', 'adminCount', 'managerCount', 'employeeCount'
        ));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role'  => 'required|in:admin,manager,employee',
        ]);

        $temporaryPassword = Str::random(14);

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'role'              => $validated['role'],
            'password'          => Hash::make($temporaryPassword),
            'email_verified_at' => now(),
            'is_manager'        => $validated['role'] === 'manager', // ← auto-set on creation
        ]);

        $user->notify(new UserAccountCreated($temporaryPassword));

        if ($validated['role'] === 'employee' || $validated['role'] === 'manager') {
            return redirect()
                ->route('admin.employees.create', ['user_id' => $user->id])
                ->with('info', 'User account created. Now complete the employee profile.');
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully! A welcome email has been sent.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,manager,employee',
        ]);

        $user->update([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'role'       => $validated['role'],
            'is_manager' => $validated['role'] === 'manager', // ← keep in sync on updates
        ]);

        // Sync is_manager flag on employee record if it exists
        if ($user->employee) {
            $user->employee->update([
                'is_manager' => $validated['role'] === 'manager',
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }
}