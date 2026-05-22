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

        // Admins pass everything
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Manager accessing employee routes — only allow if switched to employee mode
        if ($role === 'employee') {
            // A user whose actual role is 'employee' always passes
            if ($user->role === 'employee') {
                return $next($request);
            }

            // A manager who has explicitly switched to employee view passes
            if ($user->is_manager && session('view_mode') === 'employee') {
                return $next($request);
            }

            // Otherwise send them to their manager dashboard
            if ($user->is_manager) {
                return redirect()->route('manager.dashboard');
            }
        }

        // Manager accessing manager routes
        if ($role === 'manager') {
            if ($user->is_manager) {
                // If they've switched to employee mode, redirect back to employee dashboard
                if (session('view_mode') === 'employee') {
                    return redirect()->route('employee.dashboard');
                }
                return $next($request);
            }
        }

        // Normal exact role check
        if ($user->role === $role) {
            return $next($request);
        }

        // Redirect to their own dashboard
        return match($user->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'manager'  => redirect()->route('manager.dashboard'),
            'employee' => redirect()->route('employee.dashboard'),
            default    => redirect()->route('dashboard'),
        };
    }
}