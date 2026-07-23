<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PerformancePlan;
use App\Models\PerformancePlanAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PlanAttachmentController extends Controller
{
    public function store(Request $request, PerformancePlan $plan)
    {
        $employee = $this->employeeOrFail();
        abort_if($plan->employee_id !== $employee->id, 403);

        $validated = $request->validate([
            'file' => 'required|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg',
            'description' => 'nullable|string|max:255',
        ]);

        $file = $validated['file'];
        $path = $file->store("performance-plan-attachments/{$plan->id}", 'local');

        $plan->attachments()->create([
            'uploaded_by' => Auth::id(),
            'original_filename' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Attachment added.');
    }

    public function destroy(PerformancePlanAttachment $attachment)
    {
        $employee = $this->employeeOrFail();
        abort_if($attachment->plan->employee_id !== $employee->id, 403);

        Storage::disk('local')->delete($attachment->path);
        $attachment->delete();

        return back()->with('success', 'Attachment removed.');
    }

    protected function employeeOrFail(): Employee
    {
        $employee = Auth::user()->employee()->first();

        abort_if(! $employee, 403, 'No employee profile linked to your account.');

        return $employee;
    }
}
