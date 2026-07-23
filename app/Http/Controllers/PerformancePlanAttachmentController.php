<?php

namespace App\Http\Controllers;

use App\Models\PerformancePlanAttachment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PerformancePlanAttachmentController extends Controller
{
    /**
     * Shared download endpoint (CAL-04) — reachable by the plan's own
     * employee, their manager, or HR/Admin, mirroring the same three-way
     * visibility already used to view the plan itself elsewhere.
     */
    public function download(PerformancePlanAttachment $attachment)
    {
        $user = Auth::user();
        $employee = $attachment->plan->employee;

        $authorized = $user->role === 'admin'
            || $employee->user_id === $user->id
            || $employee->manager_id === $user->id;

        abort_unless($authorized, 403);
        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_filename);
    }
}
