<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SwitchViewController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = Auth::user();

        // Only managers can switch views
        if (! $user->is_manager) {
            abort(403, 'Only managers can switch views.');
        }

        $mode = $request->input('mode'); // 'employee' or 'manager'

        if ($mode === 'employee') {
            session(['view_mode' => 'employee']);
            return redirect()->route('employee.dashboard');
        }

        // Switching back to manager
        session()->forget('view_mode');
        return redirect()->route('manager.dashboard');
    }

    
}