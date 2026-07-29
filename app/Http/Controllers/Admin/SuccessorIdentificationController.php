<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CriticalRole;
use App\Models\Employee;
use App\Models\Successor;
use App\Models\SuccessorIdentification;
use App\Models\User;
use App\Notifications\SuccessorIdentificationFinalized;
use Illuminate\Http\Request;

class SuccessorIdentificationController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $query = SuccessorIdentification::with(['employee.department.company.subsidiary']);

        if ($search !== '') {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%");
            });
        }

        $identifications = $query->latest()->paginate(10)->withQueryString();

        return view('admin.successor-identification.index', compact('identifications', 'search'));
    }

    public function create()
    {
        $employees = $this->availableEmployees();

        return view('admin.successor-identification.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateIdentification($request, requireEmployee: true);

        $identification = new SuccessorIdentification($validated);
        $identification->status = $this->statusFromAction($request);
        $identification->recalculate();
        $identification->save();

        return redirect()
            ->route('admin.successor-identification.show', $identification)
            ->with('success', $this->saveMessage($identification));
    }

    public function edit(SuccessorIdentification $successor_identification)
    {
        $successor_identification->load('employee');

        return view('admin.successor-identification.edit', [
            'identification' => $successor_identification,
        ]);
    }

    public function update(Request $request, SuccessorIdentification $successor_identification)
    {
        $validated = $this->validateIdentification($request, requireEmployee: false);

        $successor_identification->fill($validated);
        $successor_identification->status = $this->statusFromAction($request, $successor_identification->status);
        $successor_identification->recalculate();
        $successor_identification->save();

        return redirect()
            ->route('admin.successor-identification.show', $successor_identification)
            ->with('success', $this->saveMessage($successor_identification));
    }

    public function show(SuccessorIdentification $successor_identification)
    {
        $successor_identification->load('employee.department.company.subsidiary', 'employee.manager');

        return view('admin.successor-identification.show', [
            'identification' => $successor_identification,
        ]);
    }

    public function destroy(SuccessorIdentification $successor_identification)
    {
        $successor_identification->delete();

        return redirect()
            ->route('admin.successor-identification.index')
            ->with('success', 'Successor identification removed.');
    }

    /**
     * Employees not yet assigned an identification profile, for the create
     * form's picker. Editing an existing profile doesn't need this list
     * since the employee can't be changed after creation.
     */
    private function availableEmployees()
    {
        $assignedIds = SuccessorIdentification::pluck('employee_id');

        return Employee::with(['department.company.subsidiary', 'manager'])
            ->whereNotIn('id', $assignedIds)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
    }

    /**
     * Resolves the status to save from the request's "action" button
     * (finalize/draft, used by the show page's status buttons). When
     * neither is present — e.g. the edit form's plain "Proceed" button,
     * which only updates the score data — falls back to $default so the
     * record's current status isn't silently changed.
     */
    private function statusFromAction(Request $request, string $default = SuccessorIdentification::STATUS_DRAFT): string
    {
        return match ($request->input('action')) {
            'finalize' => SuccessorIdentification::STATUS_FINALIZED,
            'draft' => SuccessorIdentification::STATUS_DRAFT,
            default => $default,
        };
    }

    private function saveMessage(SuccessorIdentification $identification): string
    {
        if (! $identification->isFinalized()) {
            return 'Successor identification saved as draft.';
        }

        $message = 'Successor identification finalized.';
        $pipelineMessage = $this->syncToPipeline($identification);
        $addedToPipeline = Successor::where('employee_id', $identification->employee_id)->exists();

        User::notifyAdmins(
            new SuccessorIdentificationFinalized($identification, addedToPipeline: $addedToPipeline),
            auth()->id()
        );

        return $pipelineMessage ? "{$message} {$pipelineMessage}" : $message;
    }

    /**
     * Only employees classified "Future Leader (Star Performer)" are
     * automatically added to the Succession Pipeline, against whichever
     * Critical Role currently shares their job title. Returns a message
     * describing the outcome, or null if the employee doesn't qualify.
     */
    private function syncToPipeline(SuccessorIdentification $identification): ?string
    {
        if (! $identification->isFutureLeader()) {
            return null;
        }

        $employee = $identification->employee;
        $criticalRole = CriticalRole::where('job_title', $employee->job_title)->first();

        if (! $criticalRole) {
            return "Identified as a Future Leader, but no Critical Role matches their job title (\"{$employee->job_title}\") — add one to include them in the Succession Pipeline.";
        }

        Successor::firstOrCreate(
            ['critical_role_id' => $criticalRole->id, 'employee_id' => $employee->id],
            ['target_job_title' => $employee->job_title, 'target_job_grade' => $employee->job_grade]
        );

        return "Added to the Succession Pipeline for {$criticalRole->job_title}.";
    }

    private function validateIdentification(Request $request, bool $requireEmployee): array
    {
        $rules = [
            'performance_year_1' => 'nullable|integer|min:0|max:100',
            'performance_year_2' => 'nullable|integer|min:0|max:100',
            'performance_year_3' => 'nullable|integer|min:0|max:100',
            'performance_year_4' => 'nullable|integer|min:0|max:100',
        ];

        if ($requireEmployee) {
            $rules['employee_id'] = 'required|exists:employees,id|unique:successor_identifications,employee_id';
        }

        return $request->validate($rules);
    }
}
