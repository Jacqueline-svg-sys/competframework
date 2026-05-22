public function handle(Request $request, Closure $next, string ...$guards): Response
{
    $guards = empty($guards) ? [null] : $guards;

    foreach ($guards as $guard) {
        if (Auth::guard($guard)->check()) {
            $user = Auth::guard($guard)->user();
            
            // Role-based redirect
            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            } elseif ($user->role === 'manager') {
                return redirect('/manager/dashboard');
            } elseif ($user->role === 'employee') {
                return redirect('/employee/dashboard');
            }
            
            return redirect(RouteServiceProvider::HOME);
        }
    }

    return $next($request);
}
