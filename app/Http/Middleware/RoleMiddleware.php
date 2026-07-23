<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Admins only pass admin routes, not manager/employee routes
        if ($user->role === 'admin' && $role === 'admin') {
            return $next($request);
        }

        if ($role === 'employee') {
            // Pure employee always passes
            if ($user->role === 'employee') {
                return $next($request);
            }

            // Manager who switched to employee view passes
            if ($user->is_manager && session('view_mode') === 'employee') {
                return $next($request);
            }

            // Manager who hasn't switched goes to manager dashboard
            if ($user->is_manager) {
                return redirect()->route('manager.dashboard');
            }
        }

        if ($role === 'manager') {
            if ($user->is_manager) {
                // If switched to employee mode, redirect to employee dashboard
                if (session('view_mode') === 'employee') {
                    return redirect()->route('employee.dashboard');
                }
                return $next($request);
            }
        }

        // Exact role match
        if ($user->role === $role) {
            return $next($request);
        }

        // Redirect to appropriate dashboard
        return match($user->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'manager'  => redirect()->route('manager.dashboard'),
            'employee' => redirect()->route('employee.dashboard'),
            default    => redirect()->route('login'),
        };
    }
}